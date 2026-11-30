import http from "node:http";
import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import { timingSafeEqual } from "node:crypto";

import {
    createPublicClient,
    createWalletClient,
    defineChain,
    getAddress,
    http as viemHttp,
    keccak256,
    stringToHex,
} from "viem";

// ==================================================
// 1. ENVIRONMENT CONFIGURATION
// ==================================================

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const projectDirectory = path.resolve(__dirname, "..");
const envPath = path.join(projectDirectory, ".env");

if (!fs.existsSync(envPath)) {
    throw new Error("File blockchain/.env tidak ditemukan.");
}

process.loadEnvFile(envPath);

const HOST = process.env.HOST || "127.0.0.1";
const PORT = Number(process.env.PORT || 3001);

const RPC_URL = process.env.RPC_URL;
const CHAIN_ID = Number(process.env.CHAIN_ID);

const DEPLOYER_ADDRESS = getAddress(
    process.env.DEPLOYER_ADDRESS || ""
);

const CONTRACT_ADDRESS = getAddress(
    process.env.CONTRACT_ADDRESS || ""
);

const API_TOKEN = process.env.API_TOKEN;

const MAX_BODY_SIZE = 16 * 1024;

if (!["127.0.0.1", "::1", "localhost"].includes(HOST)) {
    throw new Error("API hanya boleh menggunakan alamat loopback.");
}

if (!Number.isInteger(PORT) || PORT < 1 || PORT > 65535) {
    throw new Error("PORT tidak valid.");
}

if (
    !RPC_URL ||
    !Number.isInteger(CHAIN_ID) ||
    CHAIN_ID <= 0
) {
    throw new Error("Konfigurasi RPC_URL atau CHAIN_ID tidak valid.");
}

if (!API_TOKEN || API_TOKEN.length < 32) {
    throw new Error("API_TOKEN minimal harus 32 karakter.");
}

// ==================================================
// 2. LOAD SMART CONTRACT ABI
// ==================================================

const artifactPath = path.join(
    projectDirectory,
    "artifacts",
    "contracts",
    "CertificateRegistry.sol",
    "CertificateRegistry.json"
);

if (!fs.existsSync(artifactPath)) {
    throw new Error("Artifact CertificateRegistry tidak ditemukan.");
}

const artifact = JSON.parse(
    fs.readFileSync(artifactPath, "utf8")
);

const CONTRACT_ABI = artifact.abi;

// ==================================================
// 3. VIEM CLIENT CONFIGURATION
// ==================================================

const chain = defineChain({
    id: CHAIN_ID,
    name: "CertiChain Local Network",

    nativeCurrency: {
        decimals: 18,
        name: "Ether",
        symbol: "ETH",
    },

    rpcUrls: {
        default: {
            http: [RPC_URL],
        },
    },
});

const publicClient = createPublicClient({
    chain,
    transport: viemHttp(RPC_URL, {
        timeout: 15000,
    }),
});

// Menggunakan akun yang sudah di-unlock oleh Hardhat.
// Private key tidak disimpan di file proyek.
const walletClient = createWalletClient({
    account: DEPLOYER_ADDRESS,
    chain,
    transport: viemHttp(RPC_URL),
});

// ==================================================
// 4. API HELPER
// ==================================================

class ApiError extends Error {
    constructor(statusCode, message) {
        super(message);
        this.statusCode = statusCode;
    }
}

function sendJson(response, statusCode, data) {
    response.writeHead(statusCode, {
        "Content-Type": "application/json; charset=utf-8",
        "Cache-Control": "no-store",
        "X-Content-Type-Options": "nosniff",
    });

    response.end(JSON.stringify(data));
}

function authorizeRequest(request) {
    const authorization = request.headers.authorization || "";

    if (!authorization.startsWith("Bearer ")) {
        return false;
    }

    const providedToken = Buffer.from(
        authorization.slice(7)
    );

    const expectedToken = Buffer.from(API_TOKEN);

    if (providedToken.length !== expectedToken.length) {
        return false;
    }

    return timingSafeEqual(
        providedToken,
        expectedToken
    );
}

async function readJsonBody(request) {
    const chunks = [];
    let totalSize = 0;

    for await (const chunk of request) {
        totalSize += chunk.length;

        if (totalSize > MAX_BODY_SIZE) {
            throw new ApiError(
                413,
                "Ukuran request terlalu besar."
            );
        }

        chunks.push(chunk);
    }

    const rawBody = Buffer.concat(chunks).toString("utf8");

    try {
        return JSON.parse(rawBody);
    } catch {
        throw new ApiError(
            400,
            "Format JSON tidak valid."
        );
    }
}

function validateCertificateCode(value) {
    if (
        typeof value !== "string" ||
        !/^CERT-[0-9]{8}-[A-F0-9]{6}$/.test(value)
    ) {
        throw new ApiError(
            400,
            "Kode sertifikat tidak valid."
        );
    }

    return value;
}

function normalizeDocumentHash(value) {
    if (
        typeof value !== "string" ||
        value.trim() === ""
    ) {
        throw new ApiError(
            400,
            "Hash dokumen wajib diisi."
        );
    }

    const normalized = value.startsWith("0x")
        ? value.slice(2)
        : value;

    if (!/^[a-fA-F0-9]{64}$/.test(normalized)) {
        throw new ApiError(
            400,
            "Hash SHA-256 harus terdiri dari 64 karakter hexadecimal."
        );
    }

    return `0x${normalized.toLowerCase()}`;
}

// ID blockchain berasal dari kode sertifikat.
// PHP dan Node.js harus menggunakan rumus yang sama.
function generateCertificateId(certificateCode) {
    return keccak256(
        stringToHex(certificateCode)
    );
}

// ==================================================
// 5. BLOCKCHAIN EVENT RECOVERY
// ==================================================

/**
 * Mengambil event penerbitan berdasarkan ID sertifikat.
 *
 * Digunakan untuk memulihkan transaction hash apabila
 * transaksi sebelumnya berhasil tetapi respons API terputus.
 */
async function findCertificateIssuedEvent(certificateId) {
    const events = await publicClient.getContractEvents({
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        eventName: "CertificateIssued",
        args: {
            certificateId,
        },
        fromBlock: 0n,
        toBlock: "latest",
        strict: true,
    });

    return events.find(
        (event) =>
            event.args.certificateId?.toLowerCase() ===
            certificateId.toLowerCase()
    ) ?? null;
}

/**
 * Mengambil event pencabutan berdasarkan ID sertifikat.
 */
async function findCertificateRevokedEvent(certificateId) {
    const events = await publicClient.getContractEvents({
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        eventName: "CertificateRevoked",
        args: {
            certificateId,
        },
        fromBlock: 0n,
        toBlock: "latest",
        strict: true,
    });

    return events.find(
        (event) =>
            event.args.certificateId?.toLowerCase() ===
            certificateId.toLowerCase()
    ) ?? null;
}

/**
 * Memastikan event memiliki transaction hash dan block number.
 */
function recoverEventTransaction(event, operationName) {
    if (
        !event ||
        typeof event.transactionHash !== "string" ||
        event.blockNumber === null ||
        event.blockNumber === undefined
    ) {
        throw new Error(
            `Riwayat transaksi ${operationName} tidak dapat ditemukan.`
        );
    }

    return {
        transactionHash: event.transactionHash,
        blockNumber: event.blockNumber.toString(),
    };
}

// ==================================================
// 6. BLOCKCHAIN STARTUP VALIDATION
// ==================================================

async function verifyBlockchainConnection() {
    const actualChainId = await publicClient.getChainId();

    if (actualChainId !== CHAIN_ID) {
        throw new Error(
            `Chain ID tidak sesuai. Diharapkan ${CHAIN_ID}, ditemukan ${actualChainId}.`
        );
    }

    const bytecode = await publicClient.getCode({
        address: CONTRACT_ADDRESS,
    });

    if (!bytecode || bytecode === "0x") {
        throw new Error(
            "Smart contract tidak ditemukan pada alamat yang dikonfigurasi."
        );
    }

    const accounts = await walletClient.getAddresses();

    const accountAvailable = accounts.some(
        (account) =>
            account.toLowerCase() === DEPLOYER_ADDRESS.toLowerCase()
    );

    if (!accountAvailable) {
        throw new Error(
            "Akun administrator tidak tersedia pada Hardhat RPC."
        );
    }

    const contractAdmin = await publicClient.readContract({
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        functionName: "admin",
    });

    if (
        contractAdmin.toLowerCase() !==
        DEPLOYER_ADDRESS.toLowerCase()
    ) {
        throw new Error(
            "Akun pengirim bukan administrator smart contract."
        );
    }

    console.log("Blockchain connection verified.");
    console.log("Chain ID:", actualChainId);
    console.log("Contract:", CONTRACT_ADDRESS);
    console.log("Deployer:", DEPLOYER_ADDRESS);
}

// ==================================================
// 7. BLOCKCHAIN TRANSACTION HELPER
// ==================================================

async function executeContractTransaction(
    functionName,
    args
) {
    // Simulasi untuk mendeteksi kemungkinan revert.
    const { request } = await publicClient.simulateContract({
        account: DEPLOYER_ADDRESS,
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        functionName,
        args,
    });

    // Mengirim transaksi melalui akun Hardhat RPC.
    const transactionHash = await walletClient.writeContract(
        request
    );

    // Menunggu transaksi benar-benar masuk blockchain.
    const receipt = await publicClient.waitForTransactionReceipt({
        hash: transactionHash,
        confirmations: 1,
        timeout: 120000,
    });

    if (receipt.status !== "success") {
        throw new ApiError(
            502,
            "Transaksi blockchain gagal."
        );
    }

    return {
        transactionHash,
        blockNumber: receipt.blockNumber.toString(),
    };
}

// ==================================================
// 8. ISSUE CERTIFICATE
// ==================================================

async function issueCertificate(body) {
    const certificateCode = validateCertificateCode(
        body.certificateCode
    );

    const documentHash = normalizeDocumentHash(
        body.documentHash
    );

    const certificateId = generateCertificateId(
        certificateCode
    );

    const exists = await publicClient.readContract({
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        functionName: "certificateExists",
        args: [certificateId],
    });

    // Jika ID sudah terdaftar, periksa data on-chain.
    if (exists) {
        const certificate = await publicClient.readContract({
            address: CONTRACT_ADDRESS,
            abi: CONTRACT_ABI,
            functionName: "getCertificate",
            args: [certificateId],
        });

        const registeredHash = certificate[0].toLowerCase();

        // Jangan pernah menganggap hash berbeda sebagai
        // sertifikat yang sama.
        if (registeredHash !== documentHash.toLowerCase()) {
            throw new ApiError(
                409,
                "Kode sertifikat sudah terdaftar dengan hash dokumen berbeda."
            );
        }

        // Sertifikat yang sudah dicabut tidak boleh diterbitkan ulang.
        if (certificate[3]) {
            throw new ApiError(
                409,
                "Sertifikat sudah dicabut dan tidak dapat diterbitkan ulang."
            );
        }

        // Mengambil transaction hash penerbitan sebelumnya.
        const issuanceEvent = await findCertificateIssuedEvent(
            certificateId
        );

        if (!issuanceEvent) {
            throw new Error(
                "Sertifikat ditemukan, tetapi riwayat transaksi penerbitan tidak dapat dipulihkan."
            );
        }

        const previousTransaction = recoverEventTransaction(
            issuanceEvent,
            "penerbitan"
        );

        return {
            success: true,
            message: "Sertifikat sudah tercatat. Riwayat transaksi berhasil dipulihkan.",
            certificateCode,
            certificateId,
            documentHash,
            transactionHash: previousTransaction.transactionHash,
            blockNumber: previousTransaction.blockNumber,
            blockchainStatus: "confirmed",
            alreadyRegistered: true,
        };
    }

    // Jika belum terdaftar, lakukan penerbitan baru.
    const transaction = await executeContractTransaction(
        "issueCertificate",
        [certificateId, documentHash]
    );

    return {
        success: true,
        message: "Sertifikat berhasil dicatat di blockchain.",
        certificateCode,
        certificateId,
        documentHash,
        transactionHash: transaction.transactionHash,
        blockNumber: transaction.blockNumber,
        blockchainStatus: "confirmed",
        alreadyRegistered: false,
    };
}

// ==================================================
// 9. VERIFY CERTIFICATE
// ==================================================

async function verifyCertificate(body) {
    const certificateCode = validateCertificateCode(
        body.certificateCode
    );

    const documentHash = normalizeDocumentHash(
        body.documentHash
    );

    const certificateId = generateCertificateId(
        certificateCode
    );

    const exists = await publicClient.readContract({
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        functionName: "certificateExists",
        args: [certificateId],
    });

    if (!exists) {
        return {
            success: true,
            found: false,
            valid: false,
            message: "Sertifikat tidak ditemukan di blockchain.",
        };
    }

    const certificate = await publicClient.readContract({
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        functionName: "getCertificate",
        args: [certificateId],
    });

    const isValid = await publicClient.readContract({
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        functionName: "verifyCertificate",
        args: [certificateId, documentHash],
    });

    return {
        success: true,
        found: true,
        valid: isValid,
        revoked: certificate[3],
        issuer: certificate[1],
        issuedAt: certificate[2].toString(),
        certificateId,
        documentHashMatches:
            certificate[0].toLowerCase() === documentHash.toLowerCase(),
    };
}

// ==================================================
// 10. REVOKE CERTIFICATE
// ==================================================

async function revokeCertificate(body) {
    const certificateCode = validateCertificateCode(
        body.certificateCode
    );

    const certificateId = generateCertificateId(
        certificateCode
    );

    const exists = await publicClient.readContract({
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        functionName: "certificateExists",
        args: [certificateId],
    });

    if (!exists) {
        throw new ApiError(
            404,
            "Sertifikat tidak ditemukan di blockchain."
        );
    }

    const certificate = await publicClient.readContract({
        address: CONTRACT_ADDRESS,
        abi: CONTRACT_ABI,
        functionName: "getCertificate",
        args: [certificateId],
    });

    // Jika sudah dicabut, pulihkan transaksi sebelumnya.
    if (certificate[3]) {
        const revocationEvent = await findCertificateRevokedEvent(
            certificateId
        );

        if (!revocationEvent) {
            throw new Error(
                "Status sertifikat sudah dicabut, tetapi riwayat transaksi pencabutan tidak ditemukan."
            );
        }

        const previousTransaction = recoverEventTransaction(
            revocationEvent,
            "pencabutan"
        );

        return {
            success: true,
            message: "Sertifikat sudah dicabut. Riwayat transaksi berhasil dipulihkan.",
            certificateCode,
            certificateId,
            transactionHash: previousTransaction.transactionHash,
            blockNumber: previousTransaction.blockNumber,
            blockchainStatus: "confirmed",
            certificateStatus: "revoked",
            alreadyRevoked: true,
        };
    }

    // Jika belum dicabut, lakukan transaksi baru.
    const transaction = await executeContractTransaction(
        "revokeCertificate",
        [certificateId]
    );

    return {
        success: true,
        message: "Sertifikat berhasil dicabut di blockchain.",
        certificateCode,
        certificateId,
        transactionHash: transaction.transactionHash,
        blockNumber: transaction.blockNumber,
        blockchainStatus: "confirmed",
        certificateStatus: "revoked",
        alreadyRevoked: false,
    };
}

// ==================================================
// 11. HTTP SERVER
// ==================================================


const server = http.createServer(async (request, response) => {
    try {
        const url = new URL(
            request.url || "/",
            `http://${HOST}:${PORT}`
        );

        const pathname = url.pathname;

        // Health endpoint.
        if (
            request.method === "GET" &&
            pathname === "/health"
        ) {
            const blockNumber = await publicClient.getBlockNumber();

            return sendJson(response, 200, {
                success: true,
                service: "CertiChain Blockchain API",
                chainId: CHAIN_ID,
                contractAddress: CONTRACT_ADDRESS,
                blockNumber: blockNumber.toString(),
            });
        }

        // Semua endpoint selain health membutuhkan token.
        if (!authorizeRequest(request)) {
            return sendJson(response, 401, {
                success: false,
                message: "Autentikasi API gagal.",
            });
        }

        // Endpoint transaksi hanya menerima POST.
        if (request.method !== "POST") {
            return sendJson(response, 405, {
                success: false,
                message: "Method tidak diizinkan.",
            });
        }

        // Validasi Content-Type.
        const contentType = request.headers["content-type"] || "";

        if (
            !/^application\/json(?:\s*;|$)/i.test(
                contentType.trim()
            )
        ) {
            return sendJson(response, 415, {
                success: false,
                message: "Content-Type harus application/json.",
            });
        }

        // Baca dan validasi JSON.
        const body = await readJsonBody(request);

        let result;

        if (pathname === "/api/certificates/issue") {
            result = await issueCertificate(body);
        } else if (pathname === "/api/certificates/verify") {
            result = await verifyCertificate(body);
        } else if (pathname === "/api/certificates/revoke") {
            result = await revokeCertificate(body);
        } else {
            return sendJson(response, 404, {
                success: false,
                message: "Endpoint tidak ditemukan.",
            });
        }

        return sendJson(response, 200, result);

    } catch (error) {
        if (error instanceof ApiError) {
            return sendJson(response, error.statusCode, {
                success: false,
                message: error.message,
            });
        }

        console.error("Blockchain API error:", error);

        return sendJson(response, 500, {
            success: false,
            message: "Operasi blockchain gagal. Periksa log server.",
        });
    }
});

// ==================================================
// 12. START SERVER
// ==================================================

async function startServer() {
    await verifyBlockchainConnection();

    server.listen(PORT, HOST, () => {
        console.log("---------------------------------------");
        console.log("CertiChain Blockchain API is running.");
        console.log(`API URL: http://${HOST}:${PORT}`);
        console.log(`RPC URL: ${RPC_URL}`);
        console.log(`Chain ID: ${CHAIN_ID}`);
        console.log("---------------------------------------");
    });
}

startServer().catch((error) => {
    console.error(
        "Failed to start Blockchain API:",
        error.message
    );

    process.exitCode = 1;
});

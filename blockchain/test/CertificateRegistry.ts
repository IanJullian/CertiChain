import assert from "node:assert/strict";
import { describe, it } from "node:test";

import { network } from "hardhat";
import { keccak256, sha256, toBytes, type Hex } from "viem";

// Data sertifikat untuk pengujian.
const CERTIFICATE_ID = keccak256(
  toBytes("CERT-TEST-001")
);

const DOCUMENT_HASH = sha256(
  toBytes("Dokumen sertifikat asli")
);

const MODIFIED_DOCUMENT_HASH = sha256(
  toBytes("Dokumen sertifikat yang dimodifikasi")
);

const ZERO_HASH = `0x${"0".repeat(64)}` as Hex;

describe("CertificateRegistry", async function () {

  const { viem } = await network.create();

  const publicClient = await viem.getPublicClient();

  const wallets = await viem.getWalletClients();

  const adminWallet = wallets[0];
  const userWallet = wallets[1];

  assert.ok(adminWallet, "Wallet administrator tidak ditemukan.");
  assert.ok(userWallet, "Wallet pengguna tidak ditemukan.");

  /**
   * Membuat instance smart contract baru
   * dengan administrator sebagai deployer.
   */
  async function deployRegistry() {
    return viem.deployContract(
      "CertificateRegistry",
      [],
      {
        client: {
          public: publicClient,
          wallet: adminWallet,
        },
      }
    );
  }

  /**
   * Menghubungkan contract dengan wallet pengguna biasa.
   */
  async function connectAsUser(
    address: `0x${string}`
  ) {
    return viem.getContractAt(
      "CertificateRegistry",
      address,
      {
        client: {
          public: publicClient,
          wallet: userWallet,
        },
      }
    );
  }

  // ==========================================
  // TEST 1: PENERBITAN SERTIFIKAT
  // ==========================================

  it("Admin dapat menerbitkan sertifikat baru", async function () {

    const registry = await deployRegistry();

    await viem.assertions.emit(
      registry.write.issueCertificate([
        CERTIFICATE_ID,
        DOCUMENT_HASH,
      ]),
      registry,
      "CertificateIssued"
    );

    const exists = await registry.read.certificateExists([
      CERTIFICATE_ID,
    ]);

    assert.equal(exists, true);

    const certificate = await registry.read.getCertificate([
      CERTIFICATE_ID,
    ]);

    assert.equal(certificate[0], DOCUMENT_HASH);

    assert.equal(
      certificate[1].toLowerCase(),
      adminWallet.account.address.toLowerCase()
    );

    assert.ok(certificate[2] > 0n);

    assert.equal(certificate[3], false);
  });

  // ==========================================
  // TEST 2: PEMBATASAN AKSES ADMIN
  // ==========================================

  it("Pengguna biasa tidak dapat menerbitkan sertifikat", async function () {

    const registry = await deployRegistry();

    const userRegistry = await connectAsUser(registry.address);

    await viem.assertions.revertWithCustomErrorWithArgs(
      userRegistry.write.issueCertificate([
        CERTIFICATE_ID,
        DOCUMENT_HASH,
      ]),
      registry,
      "Unauthorized",
      [userWallet.account.address]
    );
  });

  // ==========================================
  // TEST 3: DUPLIKASI SERTIFIKAT
  // ==========================================

  it("Sistem menolak penerbitan sertifikat dengan ID yang sama", async function () {

    const registry = await deployRegistry();

    await registry.write.issueCertificate([
      CERTIFICATE_ID,
      DOCUMENT_HASH,
    ]);

    await viem.assertions.revertWithCustomErrorWithArgs(
      registry.write.issueCertificate([
        CERTIFICATE_ID,
        DOCUMENT_HASH,
      ]),
      registry,
      "CertificateAlreadyExists",
      [CERTIFICATE_ID]
    );
  });

  // ==========================================
  // TEST 4: VERIFIKASI HASH
  // ==========================================

  it("Sertifikat hanya valid jika hash dokumen cocok", async function () {

    const registry = await deployRegistry();

    await registry.write.issueCertificate([
      CERTIFICATE_ID,
      DOCUMENT_HASH,
    ]);

    const originalResult = await registry.read.verifyCertificate([
      CERTIFICATE_ID,
      DOCUMENT_HASH,
    ]);

    const modifiedResult = await registry.read.verifyCertificate([
      CERTIFICATE_ID,
      MODIFIED_DOCUMENT_HASH,
    ]);

    assert.equal(originalResult, true);

    assert.equal(modifiedResult, false);

    const validResult = await registry.read.isCertificateValid([
      CERTIFICATE_ID,
      DOCUMENT_HASH,
    ]);

    assert.equal(validResult, true);
  });

  // ==========================================
  // TEST 5: PENOLAKAN HASH KOSONG
  // ==========================================

  it("Sistem menolak hash dokumen kosong", async function () {

    const registry = await deployRegistry();

    await viem.assertions.revertWithCustomError(
      registry.write.issueCertificate([
        CERTIFICATE_ID,
        ZERO_HASH,
      ]),
      registry,
      "InvalidDocumentHash"
    );
  });

  // ==========================================
  // TEST 6: PENCABUTAN SERTIFIKAT
  // ==========================================

  it("Admin dapat mencabut sertifikat yang sudah diterbitkan", async function () {

    const registry = await deployRegistry();

    await registry.write.issueCertificate([
      CERTIFICATE_ID,
      DOCUMENT_HASH,
    ]);

    await viem.assertions.emit(
      registry.write.revokeCertificate([
        CERTIFICATE_ID,
      ]),
      registry,
      "CertificateRevoked"
    );

    const certificate = await registry.read.getCertificate([
      CERTIFICATE_ID,
    ]);

    assert.equal(certificate[3], true);

    const result = await registry.read.verifyCertificate([
      CERTIFICATE_ID,
      DOCUMENT_HASH,
    ]);

    assert.equal(result, false);
  });

  // ==========================================
  // TEST 7: PEMBATASAN AKSES PENCABUTAN
  // ==========================================

  it("Pengguna biasa tidak dapat mencabut sertifikat", async function () {

    const registry = await deployRegistry();

    await registry.write.issueCertificate([
      CERTIFICATE_ID,
      DOCUMENT_HASH,
    ]);

    const userRegistry = await connectAsUser(registry.address);

    await viem.assertions.revertWithCustomErrorWithArgs(
      userRegistry.write.revokeCertificate([
        CERTIFICATE_ID,
      ]),
      registry,
      "Unauthorized",
      [userWallet.account.address]
    );
  });

  // ==========================================
  // TEST 8: PENCABUTAN ULANG
  // ==========================================

  it("Sistem menolak pencabutan sertifikat yang sudah dicabut", async function () {

    const registry = await deployRegistry();

    await registry.write.issueCertificate([
      CERTIFICATE_ID,
      DOCUMENT_HASH,
    ]);

    await registry.write.revokeCertificate([
      CERTIFICATE_ID,
    ]);

    await viem.assertions.revertWithCustomErrorWithArgs(
      registry.write.revokeCertificate([
        CERTIFICATE_ID,
      ]),
      registry,
      "CertificateAlreadyRevoked",
      [CERTIFICATE_ID]
    );
  });

});

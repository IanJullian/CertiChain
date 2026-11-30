// SPDX-License-Identifier: MIT
pragma solidity ^0.8.28;

/**
 * @title CertificateRegistry
 * @author CertiChain Development Team
 * @notice Smart contract untuk mencatat dan memverifikasi
 *         keaslian sertifikat digital menggunakan SHA-256.
 */
contract CertificateRegistry {

    // ==========================================
    // STATE VARIABLES
    // ==========================================

    address public admin;

    struct Certificate {
        bytes32 documentHash;
        address issuer;
        uint64 issuedAt;
        bool revoked;
    }

    mapping(bytes32 => Certificate) private certificates;
    mapping(bytes32 => bool) public certificateExists;

    // ==========================================
    // EVENTS
    // ==========================================

    event CertificateIssued(
        bytes32 indexed certificateId,
        bytes32 indexed documentHash,
        address indexed issuer,
        uint256 issuedAt
    );

    event CertificateRevoked(
        bytes32 indexed certificateId,
        address indexed revokedBy,
        uint256 revokedAt
    );

    event AdminTransferred(
        address indexed previousAdmin,
        address indexed newAdmin
    );

    // ==========================================
    // CUSTOM ERRORS
    // ==========================================

    error Unauthorized(address caller);
    error InvalidCertificateId();
    error InvalidDocumentHash();
    error CertificateAlreadyExists(bytes32 certificateId);
    error CertificateNotFound(bytes32 certificateId);
    error CertificateAlreadyRevoked(bytes32 certificateId);
    error InvalidAdminAddress();

    // ==========================================
    // MODIFIERS
    // ==========================================

    modifier onlyAdmin() {
        if (msg.sender != admin) {
            revert Unauthorized(msg.sender);
        }

        _;
    }

    // ==========================================
    // CONSTRUCTOR
    // ==========================================

    constructor() {
        admin = msg.sender;
    }

    // ==========================================
    // ISSUE CERTIFICATE
    // ==========================================

    /**
     * @notice Mencatat sertifikat baru ke blockchain.
     * @param certificateId ID unik sertifikat dalam bentuk bytes32.
     * @param documentHash Hash SHA-256 dokumen PDF.
     */
    function issueCertificate(
        bytes32 certificateId,
        bytes32 documentHash
    ) external onlyAdmin {

        if (certificateId == bytes32(0)) {
            revert InvalidCertificateId();
        }

        if (documentHash == bytes32(0)) {
            revert InvalidDocumentHash();
        }

        if (certificateExists[certificateId]) {
            revert CertificateAlreadyExists(certificateId);
        }

        certificates[certificateId] = Certificate({
            documentHash: documentHash,
            issuer: msg.sender,
            issuedAt: uint64(block.timestamp),
            revoked: false
        });

        certificateExists[certificateId] = true;

        emit CertificateIssued(
            certificateId,
            documentHash,
            msg.sender,
            block.timestamp
        );
    }

    // ==========================================
    // VERIFY CERTIFICATE
    // ==========================================

    /**
     * @notice Membandingkan hash dokumen dengan catatan blockchain.
     */
    function verifyCertificate(
        bytes32 certificateId,
        bytes32 documentHash
    ) public view returns (bool) {

        if (!certificateExists[certificateId]) {
            return false;
        }

        Certificate storage certificate = certificates[certificateId];

        return (
            !certificate.revoked &&
            certificate.documentHash == documentHash
        );
    }

    // ==========================================
    // CHECK CERTIFICATE VALIDITY
    // ==========================================

    /**
     * @notice Memeriksa apakah sertifikat masih berlaku.
     */
    function isCertificateValid(
        bytes32 certificateId,
        bytes32 documentHash
    ) public view returns (bool) {

        return verifyCertificate(certificateId, documentHash);
    }

    // ==========================================
    // GET CERTIFICATE
    // ==========================================

    /**
     * @notice Mengambil informasi sertifikat dari blockchain.
     */
    function getCertificate(
        bytes32 certificateId
    )
        external
        view
        returns (
            bytes32 documentHash,
            address issuer,
            uint64 issuedAt,
            bool revoked
        )
    {
        if (!certificateExists[certificateId]) {
            revert CertificateNotFound(certificateId);
        }

        Certificate storage certificate = certificates[certificateId];

        return (
            certificate.documentHash,
            certificate.issuer,
            certificate.issuedAt,
            certificate.revoked
        );
    }

    // ==========================================
    // REVOKE CERTIFICATE
    // ==========================================

    /**
     * @notice Mencabut sertifikat yang sebelumnya diterbitkan.
     */
    function revokeCertificate(
        bytes32 certificateId
    ) external onlyAdmin {

        if (!certificateExists[certificateId]) {
            revert CertificateNotFound(certificateId);
        }

        Certificate storage certificate = certificates[certificateId];

        if (certificate.revoked) {
            revert CertificateAlreadyRevoked(certificateId);
        }

        certificate.revoked = true;

        emit CertificateRevoked(
            certificateId,
            msg.sender,
            block.timestamp
        );
    }

    // ==========================================
    // TRANSFER ADMIN
    // ==========================================

    /**
     * @notice Memindahkan hak administrator ke alamat baru.
     */
    function transferAdmin(
        address newAdmin
    ) external onlyAdmin {

        if (newAdmin == address(0)) {
            revert InvalidAdminAddress();
        }

        address previousAdmin = admin;

        admin = newAdmin;

        emit AdminTransferred(previousAdmin, newAdmin);
    }
}

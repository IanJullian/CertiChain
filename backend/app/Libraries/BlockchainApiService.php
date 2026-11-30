<?php

namespace App\Libraries;

use Config\Services;
use RuntimeException;
use Throwable;

class BlockchainApiService
{
    private string $baseUrl;
    private string $apiToken;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            (string) env('BLOCKCHAIN_API_URL', 'http://127.0.0.1:3001'),
            '/'
        );

        $this->apiToken = (string) env('BLOCKCHAIN_API_TOKEN', '');
    }

    /**
     * Memvalidasi kode sertifikat.
     */
    private function validateCertificateCode(string $code): string
    {
        $code = trim($code);

        if (! preg_match('/\A[A-Za-z0-9_-]{1,50}\z/', $code)) {
            throw new RuntimeException(
                'Format kode sertifikat tidak valid.'
            );
        }

        return $code;
    }

    /**
     * Menormalisasi hash SHA-256.
     */
    private function normalizeDocumentHash(string $hash): string
    {
        $hash = strtolower(trim($hash));

        if (! preg_match('/\A[a-f0-9]{64}\z/', $hash)) {
            throw new RuntimeException(
                'Format hash dokumen tidak valid.'
            );
        }

        return $hash;
    }

    /**
     * Mendaftarkan sertifikat ke blockchain.
     */
    public function issueCertificate(
        string $certificateCode,
        string $documentHash
    ): array {
        $certificateCode = $this->validateCertificateCode(
            $certificateCode
        );

        $documentHash = $this->normalizeDocumentHash(
            $documentHash
        );

        $result = $this->sendRequest(
            '/api/certificates/issue',
            [
                'certificateCode' => $certificateCode,
                'documentHash' => '0x' . $documentHash,
            ]
        );

        $this->validateConfirmedTransaction($result);

        return $result;
    }

    /**
     * Memverifikasi sertifikat langsung melalui smart contract.
     */
    public function verifyCertificate(
        string $certificateCode,
        string $documentHash
    ): array {
        $certificateCode = $this->validateCertificateCode(
            $certificateCode
        );

        $documentHash = $this->normalizeDocumentHash(
            $documentHash
        );

        return $this->sendRequest(
            '/api/certificates/verify',
            [
                'certificateCode' => $certificateCode,
                'documentHash' => '0x' . $documentHash,
            ]
        );
    }

    /**
     * Mencabut sertifikat melalui smart contract.
     */
    public function revokeCertificate(
        string $certificateCode
    ): array {
        $certificateCode = $this->validateCertificateCode(
            $certificateCode
        );

        $result = $this->sendRequest(
            '/api/certificates/revoke',
            [
                'certificateCode' => $certificateCode,
            ]
        );

        $this->validateConfirmedTransaction($result);

        return $result;
    }

    /**
     * Mengirim HTTP POST ke Blockchain API.
     */
    private function sendRequest(
        string $endpoint,
        array $payload
    ): array {
        if ($this->apiToken === '') {
            throw new RuntimeException(
                'Token Blockchain API belum dikonfigurasi.'
            );
        }

        try {
            $client = Services::curlrequest([
                'timeout' => 130,
                'http_errors' => false,
            ]);

            $response = $client->post(
                $this->baseUrl . $endpoint,
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $this->apiToken,
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ],
                    'body' => json_encode(
                        $payload,
                        JSON_THROW_ON_ERROR
                    ),
                    'http_errors' => false,
                    'timeout' => 130,
                ]
            );

        } catch (Throwable $exception) {
            log_message(
                'error',
                'Koneksi ke Blockchain API gagal: {message}',
                [
                    'message' => $exception->getMessage(),
                ]
            );

            throw new RuntimeException(
                'Gagal menghubungi Blockchain API. Pastikan layanan API aktif dan dapat diakses.'
            );
        }

        $statusCode = $response->getStatusCode();

        try {
            $result = json_decode(
                $response->getBody(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

        } catch (Throwable $exception) {
            log_message(
                'error',
                'Respons Blockchain API tidak valid: {message}',
                [
                    'message' => $exception->getMessage(),
                ]
            );

            throw new RuntimeException(
                'Blockchain API mengembalikan respons yang tidak valid.'
            );
        }

        if (! is_array($result)) {
            throw new RuntimeException(
                'Format respons Blockchain API tidak valid.'
            );
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new RuntimeException(
                $result['message']
                ?? 'Blockchain API menolak permintaan.'
            );
        }

        if (($result['success'] ?? false) !== true) {
            throw new RuntimeException(
                $result['message']
                ?? 'Operasi blockchain gagal.'
            );
        }

        return $result;
    }

    /**
     * Memastikan transaksi benar-benar terkonfirmasi.
     */
    private function validateConfirmedTransaction(
        array $result
    ): void {
        $transactionHash = $result['transactionHash'] ?? '';

        if (
            ($result['blockchainStatus'] ?? '') !== 'confirmed'
            || ! is_string($transactionHash)
            || ! preg_match('/\A0x[a-fA-F0-9]{64}\z/', $transactionHash)
        ) {
            throw new RuntimeException(
                'Transaksi blockchain belum terkonfirmasi.'
            );
        }
    }
}

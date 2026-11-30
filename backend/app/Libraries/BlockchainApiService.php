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
     * Mendaftarkan sertifikat ke blockchain.
     */
    public function issueCertificate(
        string $certificateCode,
        string $documentHash
    ): array {
        $documentHash = strtolower(trim($documentHash));

        if (! preg_match('/^[a-f0-9]{64}$/', $documentHash)) {
            throw new RuntimeException(
                'Format hash dokumen tidak valid.'
            );
        }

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
     * Mencabut sertifikat melalui smart contract.
     */
    public function revokeCertificate(
        string $certificateCode
    ): array {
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

        // Membuat HTTP client CodeIgniter.
        // Argumen kedua tidak perlu diisi.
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

        // Memeriksa HTTP response.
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

        // Memeriksa HTTP status.
        if ($statusCode < 200 || $statusCode >= 300) {
            $message = $result['message']
                ?? 'Blockchain API menolak permintaan.';

            throw new RuntimeException($message);
        }

        // Memastikan API menyatakan operasi berhasil.
        if (($result['success'] ?? false) !== true) {
            throw new RuntimeException(
                $result['message']
                ?? 'Transaksi blockchain gagal.'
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
            || ! preg_match('/^0x[a-fA-F0-9]{64}$/', $transactionHash)
        ) {
            throw new RuntimeException(
                'Transaksi blockchain belum terkonfirmasi.'
            );
        }
    }
}

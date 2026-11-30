<?php

namespace App\Controllers;

use App\Libraries\BlockchainApiService;
use App\Models\CertificateModel;
use Throwable;

class PublicVerificationController extends BaseController
{
    /**
     * Menampilkan halaman verifikasi sertifikat publik.
     */
    public function index()
    {
        return view('verification/index', [
            'result' => null,
            'errors' => [],
            'certificateCode' => '',
        ]);
    }

    /**
     * Memverifikasi dokumen PDF menggunakan SHA-256
     * dan membandingkannya dengan catatan blockchain.
     */
    public function verify()
    {
        $certificateCode = strtoupper(
            trim((string) $this->request->getPost('certificate_code'))
        );

        // ==========================================
        // 1. VALIDASI KODE SERTIFIKAT
        // ==========================================

        $dataRules = [
            'certificate_code' => [
                'rules' => 'required|regex_match[/^CERT-[0-9]{8}-[A-F0-9]{6}$/]',
                'errors' => [
                    'required' => 'Kode sertifikat wajib diisi.',
                    'regex_match' => 'Format kode sertifikat tidak valid.',
                ],
            ],
        ];

        if (! $this->validateData(
            ['certificate_code' => $certificateCode],
            $dataRules
        )) {
            return view('verification/index', [
                'result' => null,
                'errors' => $this->validator->getErrors(),
                'certificateCode' => $certificateCode,
            ]);
        }

        // ==========================================
        // 2. VALIDASI FILE PDF
        // ==========================================

        $fileRules = [
            'certificate_file' => [
                'rules' => 'uploaded[certificate_file]|max_size[certificate_file,5120]|ext_in[certificate_file,pdf]|mime_in[certificate_file,application/pdf]',
                'errors' => [
                    'uploaded' => 'Dokumen sertifikat wajib diunggah.',
                    'max_size' => 'Ukuran PDF maksimal 5 MB.',
                    'ext_in' => 'File harus menggunakan format PDF.',
                    'mime_in' => 'Dokumen yang diunggah bukan PDF yang valid.',
                ],
            ],
        ];

        if (! $this->validateData([], $fileRules)) {
            return view('verification/index', [
                'result' => null,
                'errors' => $this->validator->getErrors(),
                'certificateCode' => $certificateCode,
            ]);
        }

        $file = $this->request->getFile('certificate_file');

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return view('verification/index', [
                'result' => null,
                'errors' => [
                    'certificate_file' => 'File gagal dibaca. Silakan unggah kembali.',
                ],
                'certificateCode' => $certificateCode,
            ]);
        }

        // Pemeriksaan MIME dan ekstensi berdasarkan isi file.
        if (
            $file->getMimeType() !== 'application/pdf'
            || strtolower((string) $file->guessExtension()) !== 'pdf'
        ) {
            return view('verification/index', [
                'result' => null,
                'errors' => [
                    'certificate_file' => 'File yang diunggah bukan PDF yang valid.',
                ],
                'certificateCode' => $certificateCode,
            ]);
        }

        // Memeriksa signature awal PDF.
        $signature = file_get_contents(
            $file->getTempName(),
            false,
            null,
            0,
            5
        );

        if ($signature !== '%PDF-') {
            return view('verification/index', [
                'result' => null,
                'errors' => [
                    'certificate_file' => 'Struktur dokumen PDF tidak valid.',
                ],
                'certificateCode' => $certificateCode,
            ]);
        }

        // ==========================================
        // 3. MENGHITUNG HASH SHA-256
        // ==========================================

        // File hanya dibaca dari temporary upload.
        // Tidak dipindahkan atau disimpan ke direktori aplikasi.
        $documentHash = hash_file(
            'sha256',
            $file->getTempName()
        );

        if ($documentHash === false) {
            return view('verification/index', [
                'result' => null,
                'errors' => [
                    'certificate_file' => 'Gagal menghasilkan hash SHA-256 dokumen.',
                ],
                'certificateCode' => $certificateCode,
            ]);
        }

        // ==========================================
        // 4. MEMERIKSA DATA DI MYSQL
        // ==========================================

        $certificateModel = new CertificateModel();

        $certificate = $certificateModel
            ->where('certificate_code', $certificateCode)
            ->first();

        if (! $certificate) {
            return view('verification/index', [
                'result' => [
                    'status' => 'not_found',
                    'message' => 'Kode sertifikat tidak ditemukan dalam sistem CertiChain.',
                    'documentHash' => $documentHash,
                ],
                'errors' => [],
                'certificateCode' => $certificateCode,
            ]);
        }

        // ==========================================
        // 5. VERIFIKASI LANGSUNG KE BLOCKCHAIN
        // ==========================================

        try {
            $blockchainService = new BlockchainApiService();

            $blockchainResult = $blockchainService->verifyCertificate(
                $certificateCode,
                $documentHash
            );

        } catch (Throwable $exception) {
            log_message(
                'error',
                'Verifikasi blockchain gagal untuk {code}: {message}',
                [
                    'code' => $certificateCode,
                    'message' => $exception->getMessage(),
                ]
            );

            return view('verification/index', [
                'result' => [
                    'status' => 'service_error',
                    'message' => 'Layanan blockchain sedang tidak dapat dihubungi. Silakan coba kembali nanti.',
                    'documentHash' => $documentHash,
                ],
                'errors' => [],
                'certificateCode' => $certificateCode,
            ]);
        }

        // ==========================================
        // 6. MENENTUKAN STATUS VERIFIKASI
        // ==========================================

        $found = ($blockchainResult['found'] ?? false) === true;

        $hashMatches = (
            ($blockchainResult['documentHashMatches'] ?? false) === true
        );

        $isRevoked = (
            ($blockchainResult['revoked'] ?? false) === true
        );

        $isValid = (
            ($blockchainResult['valid'] ?? false) === true
        );

        $status = 'invalid';

        $message = 'Status sertifikat tidak dapat dipastikan. Silakan hubungi penerbit.';

        if (! $found) {
            $status = 'not_on_chain';

            $message = 'Kode sertifikat terdaftar di sistem, tetapi tidak ditemukan pada blockchain.';

        } elseif (! $hashMatches) {
            $status = 'document_mismatch';

            $message = 'Dokumen tidak cocok dengan hash sertifikat yang tercatat di blockchain. Dokumen mungkin telah diubah.';

        } elseif ($isRevoked) {
            $status = 'revoked';

            $message = 'Sertifikat ditemukan di blockchain, tetapi sudah dicabut. Hash dokumen cocok dengan catatan blockchain.';

        } elseif ($isValid) {
            $status = 'valid';

            $message = 'Sertifikat asli dan masih berlaku. Hash dokumen cocok dengan catatan blockchain.';
        }

        // ==========================================
        // 7. MENYIAPKAN HASIL VERIFIKASI
        // ==========================================

        $result = [
            'status' => $status,
            'message' => $message,
            'certificateCode' => $certificateCode,
            'documentHash' => $documentHash,
            'documentHashMatches' => $hashMatches,
            'foundOnBlockchain' => $found,
            'revokedOnBlockchain' => $isRevoked,
        ];

        // Metadata sertifikat hanya ditampilkan jika
        // hash dokumen cocok dengan catatan blockchain.
        if ($found && $hashMatches) {
            $result['certificate'] = [
                'certificate_code' => $certificate['certificate_code'],
                'recipient_name' => $certificate['recipient_name'],
                'certificate_title' => $certificate['certificate_title'],
                'issue_date' => $certificate['issue_date'],
            ];
        }

        return view('verification/index', [
            'result' => $result,
            'errors' => [],
            'certificateCode' => $certificateCode,
        ]);
    }
}

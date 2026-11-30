<?php

namespace App\Controllers;

use App\Libraries\BlockchainApiService;
use App\Models\CertificateModel;
use Throwable;

class CertificateController extends BaseController
{
    /**
     * Menampilkan seluruh daftar sertifikat.
     */
    public function index()
    {
        $certificateModel = new CertificateModel();

        $certificates = $certificateModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('certificates/index', [
            'certificates' => $certificates,
        ]);
    }

    /**
     * Menampilkan formulir penerbitan sertifikat.
     */
    public function create()
    {
        return view('certificates/create');
    }

    /**
     * Menyimpan sertifikat ke MySQL dan mendaftarkannya
     * ke blockchain.
     */
    public function store()
    {
        // Validasi data sertifikat.
        $dataRules = [
            'recipient_name' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'Nama penerima wajib diisi.',
                    'min_length' => 'Nama penerima minimal 3 karakter.',
                    'max_length' => 'Nama penerima maksimal 150 karakter.',
                ],
            ],
            'certificate_title' => [
                'rules' => 'required|min_length[3]|max_length[200]',
                'errors' => [
                    'required' => 'Judul sertifikat wajib diisi.',
                    'min_length' => 'Judul sertifikat minimal 3 karakter.',
                    'max_length' => 'Judul sertifikat maksimal 200 karakter.',
                ],
            ],
            'issue_date' => [
                'rules' => 'required|valid_date[Y-m-d]',
                'errors' => [
                    'required' => 'Tanggal penerbitan wajib diisi.',
                    'valid_date' => 'Tanggal penerbitan tidak valid.',
                ],
            ],
        ];

        if (! $this->validateData($this->request->getPost(), $dataRules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Validasi file PDF.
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
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('certificate_file');

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'File gagal diunggah. Silakan coba kembali.');
        }

        // Pemeriksaan MIME dan ekstensi berdasarkan isi file.
        if (
            $file->getMimeType() !== 'application/pdf'
            || strtolower((string) $file->guessExtension()) !== 'pdf'
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'File yang diunggah bukan dokumen PDF yang valid.');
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
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Struktur dokumen PDF tidak valid.');
        }

        // Direktori penyimpanan privat.
        $uploadDirectory = WRITEPATH
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'certificates';

        if (
            ! is_dir($uploadDirectory)
            && ! mkdir($uploadDirectory, 0750, true)
            && ! is_dir($uploadDirectory)
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Direktori penyimpanan gagal dibuat.');
        }

        // Nama file dibuat secara acak.
        $fileName = bin2hex(random_bytes(16)) . '.pdf';

        $filePath = $uploadDirectory
            . DIRECTORY_SEPARATOR
            . $fileName;

        try {
            $file->move($uploadDirectory, $fileName, false);
        } catch (Throwable $exception) {
            log_message('error', 'Upload sertifikat gagal: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Dokumen gagal disimpan ke server.');
        }

        // Menghasilkan hash SHA-256.
        $fileHash = hash_file('sha256', $filePath);

        if ($fileHash === false) {
            @unlink($filePath);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menghasilkan hash SHA-256.');
        }

        $certificateModel = new CertificateModel();

        // Membuat kode sertifikat unik.
        do {
            $certificateCode = 'CERT-'
                . date('Ymd')
                . '-'
                . strtoupper(bin2hex(random_bytes(3)));

            $existingCertificate = $certificateModel
                ->where('certificate_code', $certificateCode)
                ->first();
        } while ($existingCertificate !== null);

        // Menyimpan data awal ke MySQL.
        $certificateData = [
            'certificate_code' => $certificateCode,
            'recipient_name' => trim(
                (string) $this->request->getPost('recipient_name')
            ),
            'certificate_title' => trim(
                (string) $this->request->getPost('certificate_title')
            ),
            'issue_date' => $this->request->getPost('issue_date'),
            'file_path' => $fileName,
            'file_hash' => $fileHash,
            'transaction_hash' => null,
            'revocation_transaction_hash' => null,
            'blockchain_status' => 'pending',
            'blockchain_error' => null,
            'certificate_status' => 'active',
            'issued_by' => session()->get('user_id'),
        ];

        try {
            $result = $certificateModel->insert($certificateData);

            if ($result === false) {
                @unlink($filePath);

                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Data sertifikat gagal disimpan.');
            }

            $certificateId = (int) $certificateModel->getInsertID();

        } catch (Throwable $exception) {
            @unlink($filePath);

            log_message('error', 'Penyimpanan sertifikat gagal: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan sertifikat.');
        }

        if ($certificateId <= 0) {
            log_message(
                'critical',
                'Sertifikat {code} tersimpan, tetapi ID database tidak dapat diperoleh.',
                ['code' => $certificateCode]
            );

            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Data sertifikat tersimpan, tetapi proses lanjutan memerlukan pemeriksaan administrator.');
        }

        // Mengirim hash SHA-256 ke blockchain.
        try {
            $blockchainService = new BlockchainApiService();

            $blockchainResult = $blockchainService->issueCertificate(
                $certificateCode,
                $fileHash
            );

        } catch (Throwable $exception) {
            $errorMessage = substr($exception->getMessage(), 0, 5000);

            $certificateModel->update($certificateId, [
                'blockchain_status' => 'failed',
                'blockchain_error' => $errorMessage,
            ]);

            log_message('error', 'Penerbitan blockchain gagal untuk {code}: {message}', [
                'code' => $certificateCode,
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat tersimpan di aplikasi, tetapi pencatatan blockchain belum berhasil dikonfirmasi. Silakan lakukan sinkronisasi ulang.');
        }

        // Memperbarui data setelah transaksi dikonfirmasi.
        $databaseUpdated = $certificateModel->update($certificateId, [
            'transaction_hash' => $blockchainResult['transactionHash'],
            'blockchain_status' => 'confirmed',
            'blockchain_error' => null,
        ]);

        if ($databaseUpdated === false) {
            log_message(
                'critical',
                'Transaksi blockchain {hash} untuk {code} telah dikonfirmasi, tetapi database gagal diperbarui.',
                [
                    'hash' => $blockchainResult['transactionHash'],
                    'code' => $certificateCode,
                ]
            );

            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Transaksi sertifikat sudah dikonfirmasi di blockchain, tetapi pembaruan database gagal. Diperlukan pemeriksaan administrator.');
        }

        return redirect()
            ->to('/admin/certificates')
            ->with('success', 'Sertifikat berhasil diterbitkan dan tercatat di blockchain.');
    }

    /**
     * Sinkronisasi ulang sertifikat pending atau failed ke blockchain.
     */
    public function sync(int $id)
    {
        $certificateModel = new CertificateModel();

        $certificate = $certificateModel->find($id);

        if (! $certificate) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat tidak ditemukan.');
        }

        if ($certificate['certificate_status'] === 'revoked') {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat yang sudah dicabut tidak dapat disinkronkan.');
        }

        if ($certificate['blockchain_status'] === 'confirmed') {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat sudah tercatat di blockchain.');
        }

        if (! in_array($certificate['blockchain_status'], ['pending', 'failed'], true)) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Status blockchain sertifikat tidak dapat diproses.');
        }

        // Pastikan nama file sesuai pola penyimpanan aplikasi.
        $fileName = (string) $certificate['file_path'];

        if (! preg_match('/\A[a-f0-9]{32}\.pdf\z/i', $fileName)) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Nama file sertifikat tidak valid.');
        }

        $filePath = WRITEPATH
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'certificates'
            . DIRECTORY_SEPARATOR
            . $fileName;

        if (! is_file($filePath)) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'File PDF sertifikat tidak ditemukan.');
        }

        // Memastikan file belum berubah sejak hash dibuat.
        $actualHash = hash_file('sha256', $filePath);
        $storedHash = strtolower((string) $certificate['file_hash']);

        if (
            $actualHash === false
            || ! preg_match('/\A[a-f0-9]{64}\z/', $storedHash)
            || ! hash_equals($storedHash, strtolower($actualHash))
        ) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Hash PDF tidak cocok. Sinkronisasi dibatalkan untuk menjaga integritas dokumen.');
        }

        // Mengirim ulang hash dokumen ke blockchain.
        try {
            $blockchainService = new BlockchainApiService();

            $blockchainResult = $blockchainService->issueCertificate(
                $certificate['certificate_code'],
                $storedHash
            );

        } catch (Throwable $exception) {
            $certificateModel->update($id, [
                'blockchain_status' => 'failed',
                'blockchain_error' => substr($exception->getMessage(), 0, 5000),
            ]);

            log_message('error', 'Sinkronisasi blockchain gagal untuk {code}: {message}', [
                'code' => $certificate['certificate_code'],
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sinkronisasi belum berhasil dikonfirmasi. Periksa layanan blockchain dan riwayat transaksi sebelum mencoba kembali.');
        }

        $databaseUpdated = $certificateModel->update($id, [
            'transaction_hash' => $blockchainResult['transactionHash'],
            'blockchain_status' => 'confirmed',
            'blockchain_error' => null,
        ]);

        if ($databaseUpdated === false) {
            log_message(
                'critical',
                'Sinkronisasi {code} telah dikonfirmasi blockchain, tetapi database gagal diperbarui.',
                ['code' => $certificate['certificate_code']]
            );

            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Transaksi sinkronisasi telah dikonfirmasi blockchain, tetapi database gagal diperbarui. Diperlukan pemeriksaan administrator.');
        }

        return redirect()
            ->to('/admin/certificates')
            ->with('success', 'Sertifikat berhasil disinkronkan dan tercatat di blockchain.');
    }

    /**
     * Menampilkan detail sertifikat.
     */
    public function show(int $id)
    {
        $certificateModel = new CertificateModel();

        $certificate = $certificateModel->find($id);

        if (! $certificate) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat tidak ditemukan.');
        }

        return view('certificates/show', [
            'certificate' => $certificate,
        ]);
    }

    /**
     * Menampilkan formulir perubahan metadata sertifikat.
     */
    public function edit(int $id)
    {
        $certificateModel = new CertificateModel();

        $certificate = $certificateModel->find($id);

        if (! $certificate) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat tidak ditemukan.');
        }

        if ($certificate['blockchain_status'] === 'confirmed') {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat yang sudah tercatat di blockchain tidak dapat diubah.');
        }

        if ($certificate['certificate_status'] === 'revoked') {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat yang sudah dicabut tidak dapat diubah.');
        }

        return view('certificates/edit', [
            'certificate' => $certificate,
        ]);
    }

    /**
     * Memperbarui metadata sertifikat.
     * File dan hash asli tidak dapat diubah melalui fungsi ini.
     */
    public function update(int $id)
    {
        $certificateModel = new CertificateModel();

        $certificate = $certificateModel->find($id);

        if (! $certificate) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat tidak ditemukan.');
        }

        if (
            $certificate['blockchain_status'] === 'confirmed'
            || $certificate['certificate_status'] === 'revoked'
        ) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat ini tidak dapat diubah.');
        }

        $rules = [
            'recipient_name' => 'required|min_length[3]|max_length[150]',
            'certificate_title' => 'required|min_length[3]|max_length[200]',
            'issue_date' => 'required|valid_date[Y-m-d]',
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $certificateModel->update($id, [
            'recipient_name' => trim(
                (string) $this->request->getPost('recipient_name')
            ),
            'certificate_title' => trim(
                (string) $this->request->getPost('certificate_title')
            ),
            'issue_date' => $this->request->getPost('issue_date'),
        ]);

        return redirect()
            ->to('/admin/certificates')
            ->with('success', 'Informasi sertifikat berhasil diperbarui.');
    }

    /**
     * Mencabut sertifikat melalui smart contract.
     */
    public function revoke(int $id)
    {
        $certificateModel = new CertificateModel();

        $certificate = $certificateModel->find($id);

        if (! $certificate) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat tidak ditemukan.');
        }

        if ($certificate['certificate_status'] === 'revoked') {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat sudah dicabut sebelumnya.');
        }

        if ($certificate['blockchain_status'] !== 'confirmed') {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat belum terkonfirmasi di blockchain. Sinkronkan sertifikat terlebih dahulu sebelum mencabutnya.');
        }

        // Meminta smart contract mencabut sertifikat.
        try {
            $blockchainService = new BlockchainApiService();

            $blockchainResult = $blockchainService->revokeCertificate(
                $certificate['certificate_code']
            );

        } catch (Throwable $exception) {
            $certificateModel->update($id, [
                'blockchain_error' => substr($exception->getMessage(), 0, 5000),
            ]);

            log_message('error', 'Pencabutan blockchain belum terkonfirmasi untuk {code}: {message}', [
                'code' => $certificate['certificate_code'],
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Pencabutan belum dapat dikonfirmasi oleh blockchain. Status sertifikat di aplikasi tidak diubah. Periksa status jaringan sebelum mencoba kembali.');
        }

        // Memperbarui MySQL hanya setelah transaksi pencabutan dikonfirmasi.
        $databaseUpdated = $certificateModel->update($id, [
            'certificate_status' => 'revoked',
            'revocation_transaction_hash' => $blockchainResult['transactionHash'],
            'blockchain_error' => null,
        ]);

        if ($databaseUpdated === false) {
            log_message(
                'critical',
                'Pencabutan {code} sudah dikonfirmasi blockchain, tetapi database gagal diperbarui.',
                ['code' => $certificate['certificate_code']]
            );

            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Pencabutan sudah dikonfirmasi blockchain, tetapi database gagal diperbarui. Jangan ulangi pencabutan sebelum dilakukan pemeriksaan administrator.');
        }

        return redirect()
            ->to('/admin/certificates')
            ->with('success', 'Sertifikat berhasil dicabut dan transaksi pencabutan tercatat di blockchain.');
    }

    /**
     * Download PDF melalui pemeriksaan akses administrator.
     */
    public function download(int $id)
    {
        $certificateModel = new CertificateModel();

        $certificate = $certificateModel->find($id);

        if (! $certificate) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat tidak ditemukan.');
        }

        $fileName = $certificate['file_path'];

        // Hanya izinkan nama file acak dengan pola yang dibuat aplikasi.
        if (! preg_match('/\A[a-f0-9]{32}\.pdf\z/i', $fileName)) {
            return $this->response->setStatusCode(404);
        }

        $filePath = WRITEPATH
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'certificates'
            . DIRECTORY_SEPARATOR
            . $fileName;

        if (! is_file($filePath)) {
            return $this->response->setStatusCode(404);
        }

        return $this->response
            ->download($filePath, null)
            ->setFileName(
                'Sertifikat-' . $certificate['certificate_code'] . '.pdf'
            );
    }
}

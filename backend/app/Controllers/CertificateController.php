<?php

namespace App\Controllers;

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
     * Menyimpan sertifikat baru dan menghasilkan hash SHA-256.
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
            $file->getMimeType() !== 'application/pdf' ||
            strtolower((string) $file->guessExtension()) !== 'pdf'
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
            ! is_dir($uploadDirectory) &&
            ! mkdir($uploadDirectory, 0750, true) &&
            ! is_dir($uploadDirectory)
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Direktori penyimpanan gagal dibuat.');
        }

        // Nama file dibuat secara acak, bukan menggunakan nama asli.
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

        // Menghasilkan hash SHA-256 dari file yang sudah disimpan.
        $fileHash = hash_file('sha256', $filePath);

        if ($fileHash === false) {
            @unlink($filePath);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menghasilkan hash SHA-256.');
        }

        $certificateModel = new CertificateModel();

        // Membuat kode sertifikat unik secara otomatis.
        do {
            $certificateCode = 'CERT-'
                . date('Ymd')
                . '-'
                . strtoupper(bin2hex(random_bytes(3)));

            $existingCertificate = $certificateModel
                ->where('certificate_code', $certificateCode)
                ->first();

        } while ($existingCertificate !== null);

        // Menyimpan data sertifikat ke database.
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
            'blockchain_status' => 'pending',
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

        return redirect()
            ->to('/admin/certificates')
            ->with('success', 'Sertifikat berhasil diterbitkan. Hash SHA-256 berhasil dibuat.');
    }

    /**
     * Menampilkan detail sertifikat.
     */
    public function show($id)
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
    public function edit($id)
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
    public function update($id)
    {
        $certificateModel = new CertificateModel();

        $certificate = $certificateModel->find($id);

        if (! $certificate) {
            return redirect()
                ->to('/admin/certificates')
                ->with('error', 'Sertifikat tidak ditemukan.');
        }

        if (
            $certificate['blockchain_status'] === 'confirmed' ||
            $certificate['certificate_status'] === 'revoked'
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
     * Mencabut sertifikat.
     *
     * Saat ini perubahan status masih dilakukan di MySQL.
     * Pencabutan on-chain akan ditambahkan setelah smart contract tersedia.
     */
    public function revoke($id)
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

        $certificateModel->update($id, [
            'certificate_status' => 'revoked',
        ]);

        return redirect()
            ->to('/admin/certificates')
            ->with('success', 'Status sertifikat berhasil dicabut di aplikasi. Pencatatan pencabutan ke blockchain belum tersedia.');
    }

    /**
     * Download PDF melalui pemeriksaan akses administrator.
     */
    public function download($id)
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
            ->setFileName('Sertifikat-' . $certificate['certificate_code'] . '.pdf');
    }
}

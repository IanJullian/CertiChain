# CertiChain

**CertiChain** adalah aplikasi web untuk menerbitkan, menyimpan, memverifikasi, dan mencabut sertifikat digital dengan bantuan teknologi blockchain. Aplikasi menyimpan metadata sertifikat pada MySQL, menghitung hash SHA-256 dari berkas PDF, lalu mencatat hash tersebut melalui smart contract agar integritas dokumen dapat diverifikasi.

> **Status proyek:** implementasi dan pengujian dilakukan pada lingkungan pengembangan lokal. README ini mendokumentasikan fitur dan hasil pengujian yang telah dilakukan; proyek ini belum merupakan layanan produksi yang telah diaudit atau disertifikasi oleh pihak independen.

## Fitur Utama

- Registrasi, login, dan logout pengguna.
- Pembagian hak akses **Admin** dan **User**.
- Penerbitan sertifikat dengan unggahan dokumen PDF.
- Validasi ekstensi, MIME type, signature PDF, dan ukuran file (maksimal 5 MB).
- Pembuatan hash dokumen menggunakan SHA-256.
- Pencatatan hash sertifikat ke smart contract pada blockchain.
- Sinkronisasi ulang untuk sertifikat yang gagal dicatat ketika Blockchain API tidak tersedia.
- Verifikasi sertifikat publik menggunakan kode sertifikat dan berkas PDF pembanding.
- Pencabutan sertifikat melalui transaksi blockchain.
- Penyimpanan berkas sertifikat pada direktori privat aplikasi dan pengunduhan melalui endpoint yang dilindungi hak akses Admin.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend web | CodeIgniter 4.7.6, PHP |
| Database | MySQL / MySQLi |
| Blockchain development network | Hardhat 3 |
| Smart contract | Solidity |
| Blockchain client | Viem |
| Blockchain API | Node.js, HTTP API bawaan Node |
| Hash dokumen | SHA-256 |

Versi yang digunakan saat pengembangan antara lain PHP 8.4.26, Node.js 24.21.0, Hardhat 3.23.0, Viem 2.58.8, dan Solidity 0.8.39. Versi lokal dapat berbeda; sesuaikan dengan konfigurasi proyek.

## Arsitektur Singkat

```mermaid
flowchart LR
    U[Admin / User] --> WEB[CodeIgniter 4]
    WEB --> DB[(MySQL)]
    WEB --> FILES[(Penyimpanan PDF privat)]
    WEB -->|HTTP + bearer token| API[Blockchain API - Node.js]
    API -->|Viem / JSON-RPC| CHAIN[Hardhat Network]
    CHAIN --> CONTRACT[CertificateRegistry.sol]
    PUBLIC[Pengunjung publik] -->|Kode sertifikat + PDF| VERIFY[Halaman verifikasi publik]
    VERIFY --> WEB
```

Alur penerbitan secara ringkas:

1. Admin mengisi data sertifikat dan mengunggah PDF.
2. Backend memvalidasi berkas, menyimpan PDF di direktori privat, dan menghitung SHA-256.
3. Backend menyimpan metadata sertifikat dengan status awal `pending`.
4. Backend mengirim kode sertifikat dan hash dokumen ke Blockchain API.
5. API memvalidasi autentikasi, format input, dan melakukan transaksi pada smart contract.
6. Backend memperbarui status menjadi `confirmed` atau `failed` berdasarkan hasil pencatatan.

Pada verifikasi publik, pengguna memasukkan kode sertifikat dan mengunggah PDF pembanding. Backend menghitung hash dokumen tersebut dan membandingkannya dengan hash di database serta blockchain. Sertifikat yang dicabut atau dokumen dengan hash berbeda tidak dinyatakan valid.

## Struktur Direktori

```text
CertiChain/
├── backend/                 # Aplikasi CodeIgniter 4
│   ├── app/
│   ├── public/
│   ├── writable/            # File unggahan dan data runtime
│   ├── .env                 # Konfigurasi lokal (jangan di-commit)
│   └── spark
├── blockchain/              # Smart contract dan Blockchain API
│   ├── contracts/
│   ├── ignition/
│   ├── src/server.js        # HTTP API blockchain
│   ├── test/
│   ├── .env                 # Konfigurasi lokal (jangan di-commit)
│   └── package.json
└── README.md
```

## Menjalankan di Lingkungan Lokal

### Prasyarat

- PHP dan ekstensi yang dibutuhkan CodeIgniter 4 (termasuk `intl`, `mbstring`, dan `mysqli`).
- Composer.
- MySQL dan phpMyAdmin (opsional, untuk pengelolaan database).
- Node.js dan npm.
- Git.

### 1. Ambil source code

```powershell
git clone https://github.com/IanJullian/CertiChain.git
cd CertiChain
```

### 2. Siapkan backend dan database

Masuk ke folder backend:

```powershell
cd backend
composer install
Copy-Item env .env
```

Buat database MySQL bernama `db_certichain`, kemudian sesuaikan konfigurasi lokal pada `backend/.env`. Contoh parameter database (sesuaikan username dan password MySQL milikmu):

```ini
database.default.hostname = localhost
database.default.database = db_certichain
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Pastikan `app.baseURL` mengarah ke alamat lokal aplikasi dan `CI_ENVIRONMENT` diatur ke `development` hanya untuk pengembangan lokal. Jalankan migrasi:

```powershell
php spark migrate
```

Jalankan server backend:

```powershell
php spark serve
```

Secara default, backend tersedia di `http://localhost:8080`.

### 3. Siapkan blockchain lokal

Buka terminal PowerShell baru dari root proyek:

```powershell
cd blockchain
npm.cmd install
Copy-Item .env.example .env
```

Isi `blockchain/.env` sesuai jaringan lokal. Variabel yang diperlukan meliputi:

```ini
HOST=127.0.0.1
PORT=3001
RPC_URL=http://127.0.0.1:8545
CHAIN_ID=31337
CONTRACT_ADDRESS=<alamat-kontrak-yang-sudah-di-deploy>
DEPLOYER_ADDRESS=<alamat-akun-deployer-lokal>
API_TOKEN=<token-acak-minimal-32-karakter>
```

Jangan gunakan placeholder di atas sebagai nilai literal. Buat token acak yang kuat dan gunakan token yang sama pada konfigurasi backend. Jangan membagikan token atau memasukkan file `.env` ke Git.

Jalankan jaringan Hardhat lokal di terminal pertama (dari folder `blockchain`):

```powershell
npx.cmd hardhat node --network hardhatMainnet
```

Biarkan terminal ini tetap berjalan. Pada terminal kedua, deploy smart contract:

```powershell
npx.cmd hardhat ignition deploy ignition/modules/CertificateRegistry.ts --network localhost --deployment-id certichain-local
```

Salin alamat kontrak hasil deployment ke `CONTRACT_ADDRESS` di `blockchain/.env`. Jika jaringan Hardhat dihentikan dan dijalankan ulang, state blockchain lokal dapat kembali kosong; deploy ulang kontrak dan perbarui alamat bila diperlukan.

### 4. Jalankan Blockchain API

Dari folder `blockchain`, jalankan pada terminal ketiga:

```powershell
node src/server.js
```

Blockchain API berjalan pada `http://127.0.0.1:3001`. Endpoint `/health` dapat digunakan untuk memeriksa koneksi lokal.

### 5. Hubungkan backend ke Blockchain API

Isi konfigurasi berikut di `backend/.env` dan samakan tokennya dengan `API_TOKEN` pada `blockchain/.env`:

```ini
BLOCKCHAIN_API_URL=http://127.0.0.1:3001
BLOCKCHAIN_API_TOKEN=<token-yang-sama-dengan-API_TOKEN>
```

Jalankan kembali backend bila konfigurasi `.env` diubah. Untuk penggunaan lokal, jalankan tiga proses berikut secara bersamaan: Hardhat Node, Blockchain API, dan CodeIgniter.

### 6. Akses aplikasi

- Login: `http://localhost:8080/login`
- Registrasi: `http://localhost:8080/register`
- Verifikasi publik: `http://localhost:8080/verify`
- Dashboard User: `http://localhost:8080/dashboard`
- Dashboard Admin: `http://localhost:8080/admin/dashboard`

Pendaftaran publik menghasilkan akun dengan role `user`. Akun Admin harus diprovisikan secara terkontrol oleh pengelola aplikasi; jangan menambahkan fitur yang menerima `role=admin` dari formulir registrasi.

## Pengujian

Pengujian dilakukan secara manual pada lingkungan lokal menggunakan browser, PowerShell/HTTP request, phpMyAdmin, serta pemeriksaan kode. Hasil di bawah adalah hasil pengujian yang dilaporkan selama pengembangan, bukan hasil penetration test independen.

### Ringkasan hasil

- **37 skenario bernomor (TC-SEC-01 sampai TC-SEC-37)** telah dijalankan.
- Skenario yang awalnya menemukan masalah diuji ulang setelah perbaikan.
- Pemeriksaan tambahan CSRF tanpa token menghasilkan HTTP `403`.
- Pengujian unit/integrasi Hardhat sebelumnya menghasilkan **13 passing tests** (gabungan pengujian Solidity dan Node.js).

### Daftar skenario keamanan

| ID | Area | Skenario | Hasil akhir |
|---|---|---|---|
| TC-SEC-01 | Access control | Pengguna tanpa login membuka dashboard User | PASS — diarahkan ke login |
| TC-SEC-02 | Access control | Pengguna tanpa login membuka dashboard Admin | PASS — diarahkan ke login |
| TC-SEC-03 | Access control | User membuka dashboard Admin | PASS — akses ditolak |
| TC-SEC-04 | Access control | Admin membuka dashboard Admin | PASS — akses diberikan |
| TC-SEC-05 | File upload | Mengunggah file TXT sebagai sertifikat | PASS — ditolak |
| TC-SEC-06 | File upload | Mengunggah file teks yang hanya diberi ekstensi `.pdf` | PASS — ditolak |
| TC-SEC-07 | File upload | Mengunggah PDF berukuran 6 MB (batas 5 MB) | PASS — ditolak |
| TC-SEC-08 | Blockchain resilience | Blockchain API dimatikan saat penerbitan sertifikat | PASS — aplikasi tetap berjalan; status blockchain `failed` dan transaction hash kosong |
| TC-SEC-09 | Blockchain resilience | Sinkronisasi ulang setelah Blockchain API aktif kembali | PASS — status berubah menjadi `confirmed` dan transaction hash terisi |
| TC-SEC-10 | API authentication | Request penerbitan tanpa bearer token | PASS — HTTP `401` |
| TC-SEC-11 | API authentication | Request dengan token yang salah | PASS — HTTP `401` |
| TC-SEC-12 | HTTP method | Mengakses endpoint penerbitan dengan GET dan token valid | PASS — HTTP `405` |
| TC-SEC-13 | Input validation | Mengirim kode sertifikat `INVALID-CODE` | PASS setelah perbaikan — HTTP `400` |
| TC-SEC-14 | Input validation | Memverifikasi sertifikat dengan kode dan hash valid | PASS — `found`, `valid`, dan kecocokan hash bernilai `true` |
| TC-SEC-15 | Hash validation | Mengirim hash yang bukan hexadecimal | PASS — HTTP `400` |
| TC-SEC-16 | Hash validation | Mengirim hash hanya 32 karakter | PASS — HTTP `400` |
| TC-SEC-17 | Hash validation | Memverifikasi hash dengan prefix `0x` | PASS — verifikasi berhasil |
| TC-SEC-18 | Hash validation | Memverifikasi hash dengan huruf kapital | PASS — verifikasi berhasil |
| TC-SEC-19 | Hash validation | Mengirim hash kosong | PASS setelah perbaikan — HTTP `400` dengan pesan hash wajib diisi |
| TC-SEC-20 | Hash validation | Mengirim hash yang hanya berisi spasi | PASS — HTTP `400` |
| TC-SEC-21 | Hash validation | Mengirim hash valid dengan spasi di awal dan akhir | PASS — HTTP `400` |
| TC-SEC-22 | Hash validation | Mengirim hash dalam bentuk angka, bukan string | PASS — HTTP `400` |
| TC-SEC-23 | Hash validation | Mengirim nilai hash `null` pada endpoint verifikasi | PASS — HTTP `400` |
| TC-SEC-24 | Session | User membuka dashboard setelah logout | PASS — diarahkan ke login |
| TC-SEC-25 | Session | Admin membuka dashboard Admin setelah logout | PASS — diarahkan ke login |
| TC-SEC-26 | SQL injection check | Payload SQL injection pada kolom password | PASS — login ditolak |
| TC-SEC-27 | SQL injection check | Payload pada kolom email dengan penyesuaian format email | PASS pada percobaan manual — login ditolak |
| TC-SEC-28 | XSS | Payload `<script>` pada nama saat registrasi, lalu dilihat di dashboard | PASS pada tampilan yang diuji — payload tampil sebagai teks dan tidak memunculkan alert |
| TC-SEC-29 | Access control | User membuka formulir penerbitan sertifikat Admin | PASS — akses ditolak |
| TC-SEC-30 | Access control | User membuka daftar sertifikat Admin | PASS — akses ditolak |
| TC-SEC-31 | Access control | User membuka route download Admin dengan ID `999999` | PASS pada route yang diuji — akses ditolak |
| TC-SEC-32 | Privilege escalation | Memeriksa role akun hasil registrasi di database | PASS — role `user` |
| TC-SEC-33 | Privilege escalation | Menambahkan hidden input `role=admin` pada formulir registrasi | PASS — role akun tetap `user` |
| TC-SEC-34 | API input handling | Mengirim body JSON yang rusak | PASS — HTTP `400` |
| TC-SEC-35 | API content type | Mengirim request tanpa header Content-Type | PASS setelah perbaikan — HTTP `415` |
| TC-SEC-36 | API content type | Mengirim request dengan `Content-Type: text/plain` | PASS — HTTP `415` |
| TC-SEC-37 | API content type | Mengirim `application/json; charset=utf-8` ke endpoint verifikasi | PASS — HTTP `200`, sertifikat dan hash cocok |

### Temuan dan perbaikan selama pengujian

| Temuan awal | Perbaikan | Verifikasi ulang |
|---|---|---|
| Validator kode sertifikat menerima pola terlalu umum sehingga `INVALID-CODE` sempat tercatat | Validasi diperketat ke pola `CERT-YYYYMMDD-XXXXXX` dengan suffix hexadecimal | Kode tidak valid ditolak dengan HTTP `400`; kode valid tetap dapat diverifikasi |
| Hash kosong awalnya menghasilkan pesan validasi format hexadecimal | `normalizeDocumentHash()` memeriksa tipe string dan nilai kosong/spasi sebelum validasi hexadecimal | Hash kosong dan hash berisi spasi ditolak dengan pesan yang sesuai |
| Blockchain API menerima request tanpa Content-Type JSON | Server memeriksa header `Content-Type` sebelum membaca body | Request tanpa header dan `text/plain` ditolak dengan HTTP `415`; JSON dengan charset tetap diterima |

**Catatan tentang data uji blockchain:** beberapa request uji yang awalnya diterima sempat menghasilkan transaksi pada jaringan Hardhat lokal. Catatan tersebut kemudian dicabut melalui transaksi revoke. Karena blockchain bersifat append-only, transaksi penerbitan dan pencabutannya tetap berada dalam riwayat lokal; status akhir sertifikat uji tersebut adalah `revoked`, bukan dihapus dari chain.

### Batasan cakupan pengujian

- Pengujian dilakukan pada jaringan Hardhat lokal dan lingkungan pengembangan, bukan jaringan blockchain publik.
- TC-SEC-27 merupakan percobaan manual melalui formulir email; pengujian tersebut belum setara dengan pengujian SQL injection menyeluruh melalui request yang dibuat langsung.
- TC-SEC-31 menggunakan ID yang tidak ada (`999999`). Pengujian ini menunjukkan route dilindungi, tetapi pengujian tambahan memakai ID dokumen nyata akan memberikan bukti otorisasi download yang lebih kuat.
- TC-SEC-28 memeriksa hasil render nama pada dashboard yang diuji. Pengujian XSS pada seluruh halaman dan seluruh konteks output belum dilakukan.
- Pemeriksaan signature `%PDF-` hanya memeriksa signature awal file dan tidak menjamin seluruh struktur PDF aman atau bebas malware.
- Pengujian manual tidak menggantikan code review menyeluruh, automated security scan, penetration test independen, atau audit smart contract profesional.

## Kontrol Keamanan yang Diimplementasikan

- Filter autentikasi dan Admin diterapkan pada route yang dilindungi.
- Role pengguna dibaca dari database; formulir registrasi tidak menentukan role.
- Session diregenerasi saat login dan dihancurkan saat logout.
- CSRF protection diaktifkan secara global untuk request yang relevan.
- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- File PDF disimpan di `WRITEPATH/uploads/certificates`, menggunakan nama acak, dan diunduh melalui controller.
- Backend berkomunikasi dengan Blockchain API menggunakan bearer token.
- Blockchain API dibatasi ke loopback (`127.0.0.1`) pada konfigurasi pengembangan lokal.
- API memvalidasi metode HTTP, Content-Type, JSON, kode sertifikat, dan hash SHA-256.
- Status pencatatan dan pencabutan sertifikat disimpan pada database serta dicatat melalui transaksi blockchain.

## Catatan Keamanan untuk Pengembangan dan Deployment

1. Jangan commit atau membagikan file `.env`, API token, private key, kredensial database, atau secret lainnya.
2. Gunakan secret acak yang kuat dan berbeda untuk setiap lingkungan.
3. Jangan gunakan private key atau akun bawaan Hardhat pada jaringan publik/produksi.
4. Untuk deployment, gunakan HTTPS, konfigurasi cookie/session yang aman, pembatasan percobaan login, logging dan monitoring, backup, serta pengelolaan secret yang sesuai.
5. Pastikan Blockchain API tidak diekspos ke jaringan publik tanpa autentikasi, pembatasan akses jaringan, rate limiting, dan pengamanan tambahan.
6. Set `CI_ENVIRONMENT=production` pada deployment dan pastikan halaman error tidak menampilkan detail konfigurasi atau environment.
7. Lakukan audit keamanan dan audit smart contract independen sebelum menggunakan aplikasi untuk sertifikat yang bernilai resmi.

## Status

CertiChain telah memiliki alur penerbitan, verifikasi, pencabutan, dan sinkronisasi ulang sertifikat pada lingkungan lokal. README ini mencatat 37 skenario pengujian keamanan manual yang telah dijalankan, termasuk skenario yang sempat menemukan masalah dan dinyatakan lulus setelah perbaikan serta pengujian ulang. Hasil tersebut tidak boleh ditafsirkan sebagai jaminan bahwa aplikasi bebas dari seluruh kerentanan.

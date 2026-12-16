---
title: Al-Safar Travel Haji & Umroh
emoji: 🕋
colorFrom: blue
colorTo: indigo
sdk: docker
app_port: 7860
---

# Web Travel Haji & Umroh (Al-Safar)

Aplikasi web sistem informasi, pendaftaran, pengelolaan dokumen, dan verifikasi pembayaran travel **Haji & Umroh** berbasis **Laravel 11** untuk tugas proyek akhir mata kuliah. Mencakup halaman publik, area mandiri jamaah (`/akun/*`), serta dasbor operasional dan CRUD 12 entitas admin (`/admin/*`).

> **PERINGATAN PENTING DATABASE:**
> Database `db_haji_umroh` adalah database eksisting berisi 13 tabel dan data awal proyek.
> **DILARANG KERAS** menjalankan `php artisan migrate:fresh`, `php artisan migrate:refresh`, `php artisan migrate:reset`, `php artisan db:wipe`, atau `DROP TABLE`. Seluruh migration di repositori ini bersifat **additive** (hanya menambah tabel/kolom pendukung tanpa menghapus skema atau data lama).

---

## Ringkasan Fitur Utama

1. **Halaman Publik (`/`, `/paket`, `/paket/{kode_paket}`, `/jadwal`, `/privasi`)**
   - Landing page responsif dengan katalog paket, bento fitur dengan mini-UI berbasis data nyata dari database, jadwal keberangkatan mendatang, kalkulator simulasi cicilan (`Quad` / `Triple` / `Double`, tenor 3 s.d. 12 bulan), tabel perbandingan, akordeon FAQ, dan halaman Kebijakan Privasi.
2. **Area Jamaah (`/register`, `/login`, `/akun/*`)**
   - Registrasi akun jamaah atomik (`users` + `jamaah` dengan kode otomatis `JMH0001` dst.).
   - Pendaftaran paket online dengan penguncian kuota (`lockForUpdate`) dan perhitungan biaya kamar (`Quad +0`, `Triple +Rp 2.000.000`, `Double +Rp 4.000.000`).
   - Unggah dokumen (`KTP`, `Paspor`, `KK`, `Buku Nikah`, `Foto`) & konfirmasi pembayaran ke penyimpanan privat (`storage/app/private`) yang dilindungi Policy.
   - Pemantauan status verifikasi dokumen, riwayat cicilan/pelunasan, perlengkapan jamaah, dan pembaruan profil.
3. **Dasbor & CRUD Admin (`/admin/*`)**
   - Statistik operasional real-time, grafik pemasukan bulanan & distribusi status pendaftaran (Chart.js lazy-loaded), serta antrean verifikasi dokumen dan konfirmasi transfer.
   - Persetujuan/penolakan konfirmasi transfer otomatis menerbitkan pembayaran `Sah` bernomor kuitansi unik (`KWT-YYYY-NNN`), menghitung ulang status pendaftaran (`DP` / `Cicilan` / `Lunas`), dan membuat data perlengkapan otomatis.
   - **CRUD lengkap 12 entitas**: Paket (+ gambar), Hotel (+ foto), Jadwal Keberangkatan, Jamaah (+ masking NIK/paspor di tabel), Dokumen Jamaah, Pendaftaran, Pembayaran (tanpa hapus fisik, hanya pembatalan sesuai aturan bisnis), Perlengkapan, Maskapai, Muthawwif, Cabang, serta Staff & Agen.
   - Cetak kuitansi pembayaran, laporan pembayaran per periode + ekspor CSV, dan audit otomatis Log Perubahan Harga Paket (`PaketObserver`).

---

## Struktur Direktori Penting

```text
app/
├── Http/Controllers/
│   ├── Admin/          # Dasbor, konfirmasi bayar, laporan, kuitansi, log harga, & 12 CRUD controller
│   ├── Jamaah/         # Dasbor jamaah, daftar paket, dokumen, pembayaran, profil, berkas privat
│   └── Public/         # Beranda, katalog & detail paket, jadwal mendatang, privasi
├── Models/             # 15 model Eloquent ($fillable eksplisit, relasi lengkap)
├── Observers/          # PaketObserver (pencatatan log_perubahan_paket otomatis)
├── Policies/           # Otorisasi pendaftaran, dokumen, pembayaran, konfirmasi, & jamaah
├── Services/           # BiayaKamar, KodeGenerator, PendaftaranService, PembayaranService, DokumenService
└── Support/helpers.php # Helper rupiah(), wa_link(), mask_tengah(), like_pattern()
config/
├── biaya.php           # Tambahan biaya kamar Quad / Triple / Double
└── brand.php           # Nama brand, rekening, WhatsApp, email dari .env
database/
├── migrations/         # 8 migration additive (tanpa mengubah data lama)
├── seeders/            # AdminSeeder, StaffOnlineSeeder, DemoJamaahSeeder, JadwalDemoSeeder
└── sql/db_haji_umroh.sql
docs/                   # PRD, ARCHITECTURE, DATABASE, DESIGN, CONTENT, TASKS, QA_CHECKLIST, QA_REPORT
lang/id/site.php        # Kamus tunggal seluruh teks antarmuka Bahasa Indonesia
```

---

## Prasyarat

- PHP >= 8.2 (XAMPP atau Homebrew; kompatibel penuh hingga PHP 8.5)
- Composer 2.x
- MySQL / MariaDB 10.4+ (XAMPP)
- Node.js >= 18 & npm

---

## Cara Menjalankan dari Nol (Lokal)

1. **Instal dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

2. **Siapkan berkas environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan di `.env` terisi:
   - `DB_DATABASE=db_haji_umroh`
   - `SESSION_DRIVER=file`
   - `CACHE_STORE=file`
   - `APP_LOCALE=id`

3. **Import database awal (WAJIB dilakukan sebelum migrate)**
   Buat database `db_haji_umroh` dengan collation `utf8mb4_unicode_ci` melalui phpMyAdmin / MySQL CLI, kemudian import `database/sql/db_haji_umroh.sql`:
   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_haji_umroh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root db_haji_umroh < database/sql/db_haji_umroh.sql
   ```

4. **Jalankan migration additive, seeder akun demo, dan symlink storage**
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan db:seed --class=JadwalDemoSeeder
   php artisan storage:link
   ```

5. **Build aset frontend & jalankan server aplikasi**
   ```bash
   npm run build
   php artisan serve
   ```
   Untuk mode pengembangan aktif (hot reload Vite): jalankan `npm run dev` dan `php artisan serve` di dua terminal terpisah.

---

## Akun Demo (Hasil Seeder)

| Peran | Email | Kata Sandi | Terhubung ke Data |
|---|---|---|---|
| **Admin** | `admin@alsafar.test` | `password` | `staff_agen.id_staff = 4` (Hendra Wijaya) |
| **Jamaah** | `jamaah@alsafar.test` | `password` | `jamaah.id_jamaah = JMH0001` (Ahmad Hidayat) |

---

## Konfigurasi Brand, Kontak, Rekening, & Kebijakan Refund

Seluruh identitas brand dan kontak dikelola melalui `.env` (dibaca oleh `config/brand.php`):
```dotenv
BRAND_NAME="Al-Safar"
BRAND_WA_NUMBER=
BRAND_EMAIL=
REKENING_BANK=
REKENING_NOMOR=
REKENING_ATAS_NAMA=
```
- Bila `BRAND_WA_NUMBER` atau `REKENING_*` belum diisi, antarmuka otomatis menampilkan teks pemberitahuan ramah tanpa memunculkan nomor/rekening karangan.
- Untuk menampilkan jawaban FAQ **Kebijakan Pembatalan**, isi nilai `'a'` pada pertanyaan `"Bagaimana kebijakan pembatalan?"` di `lang/id/site.php`.

---

## Pengujian Otomatis & Uji Integritas Database

`phpunit.xml` dikonfigurasi menggunakan database terpisah `db_haji_umroh_testing` dengan `DatabaseTransactions` (dan penjaga di `tests/TestCase.php` menolak eksekusi bila mengarah ke `db_haji_umroh`).

1. **Siapkan database uji satu kali** (bila belum ada):
   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_haji_umroh_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root db_haji_umroh_testing < database/sql/db_haji_umroh.sql
   DB_DATABASE=db_haji_umroh_testing php artisan migrate
   ```
2. **Jalankan seluruh test suite**:
   ```bash
   php artisan test
   ```

---

## Skenario Demo Presentasi (8 Langkah)

Gunakan urutan berikut saat presentasi kelas:
1. **Jelajah Publik**: Buka beranda `/` -> tunjukkan simulasi cicilan -> buka katalog `/paket` -> klik detail paket `/paket/UMR-REG-09`.
2. **Registrasi & Daftar Paket**: Daftar akun jamaah baru di `/register` -> pilih jadwal keberangkatan mendatang dengan kamar `Quad` -> tunjukkan kuota berkurang 1.
3. **Unggah Dokumen**: Di `/akun/dokumen`, unggah berkas KTP (JPG/PNG) dan Paspor (PDF) -> status otomatis `Menunggu Cek`.
4. **Konfirmasi DP**: Di `/akun/pembayaran`, kirim konfirmasi pembayaran DP beserta bukti transfer -> status `Menunggu`.
5. **Verifikasi Admin**: Masuk sebagai `admin@alsafar.test` -> di `/admin/dokumen` ubah status dokumen menjadi `Valid` -> di `/admin/konfirmasi` klik **Setujui** pada DP -> status pendaftaran jamaah berubah menjadi `Cicilan` dan data perlengkapan terbuat otomatis.
6. **Pelunasan & Cetak Kuitansi**: Kirim & setujui konfirmasi sisa pelunasan -> status pendaftaran menjadi `Lunas` -> buka **Kuitansi** dan tunjukkan tampilan siap cetak (`Ctrl+P` / `Cmd+P`).
7. **Audit Log Harga Paket**: Di `/admin/paket`, ubah harga salah satu paket -> buka `/admin/log-paket` untuk melihat rekaman harga lama & baru, sembari menunjukkan `total_biaya` pendaftaran jamaah sebelumnya tetap aman (snapshot).
8. **Dasbor & Upload Gambar CRUD**: Tunjukkan grafik pemasukan di `/admin`, laporan pembayaran + ekspor CSV di `/admin/laporan/pembayaran`, serta unggah gambar pada salah satu paket atau hotel.

---

## Daftar TODO Pemilik & Kelompok Sebelum Pengumpulan Akhir

- [ ] Pastikan nama brand final di `.env` (`BRAND_NAME`), saat ini memakai placeholder `Al-Safar`.
- [ ] Isi rekening bank resmi (`REKENING_BANK`, `REKENING_NOMOR`, `REKENING_ATAS_NAMA`) di `.env`.
- [ ] Isi nomor WhatsApp (`BRAND_WA_NUMBER`) dan email resmi (`BRAND_EMAIL`) di `.env`.
- [ ] Isi kebijakan pembatalan/refund pada `lang/id/site.php` bila sudah ditetapkan.
- [ ] Lengkapi daftar anggota kelompok di bawah ini dan submit nama kelompok, anggota, serta tema ke **Google Spreadsheet di Waskita LMS**.

## Identitas Kelompok

- **Nama Kelompok / Tema**: Travel Haji & Umroh (`Al-Safar`)
- **Anggota Kelompok (3-5 orang)**:
  1. `[TODO: Nama Anggota 1 - NIM]` (Peran A: Lead & Backend Inti)
  2. `[TODO: Nama Anggota 2 - NIM]` (Peran B: Frontend Publik)
  3. `[TODO: Nama Anggota 3 - NIM]` (Peran C: Area Jamaah)
  4. `[TODO: Nama Anggota 4 - NIM]` (Peran D: Admin Dasbor)
  5. `[TODO: Nama Anggota 5 - NIM]` (Peran E: Admin CRUD & QA)

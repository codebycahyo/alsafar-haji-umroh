# QA_REPORT.md - Laporan Audit Kualitas & Serah Terima

**Tanggal Audit:** 16 Desember 2026
**Aplikasi:** Web Travel Haji & Umroh (`Al-Safar`, Laravel 11.57.2, PHP 8.5 / kompatibel PHP >= 8.2, MariaDB 10.4)
**Cakupan:** Fase 0 s.d. Fase 8 (`docs/QA_CHECKLIST.md`)

---

## 1. Ringkasan Eksekutif

- **Automated Test Suite (`php artisan test`)**: **51 test lolos (476 assertions)** pada database uji terisolasi `db_haji_umroh_testing` dengan `DatabaseTransactions` (tanpa satu pun `migrate:fresh`, `migrate:refresh`, atau `db:wipe`).
- **Build Produksi (`npm run build`)**: Lolos bersih; menghasilkan bundel CSS, JS utama, dan chunk `admin-charts` ter-minify (Chart.js dimuat lazy hanya pada dasbor admin).
- **Integritas Database `db_haji_umroh`**: Seluruh data awal 13 tabel utuh 100%; query integritas kuota (**R4**) dan pelunasan (**R5**) menghasilkan **0 baris** pelanggaran baik pada database utama maupun setelah simulasi penuh skenario demo 8 langkah.
- **Audit N+1 Query**: Diuji otomatis pada **22 rute halaman daftar** (publik, jamaah, dan admin) dengan `Model::preventLazyLoading(true)` aktif; **0 pelanggaran lazy loading** ditemukan.
- **Audit Browser & WCAG 2.2 AA**: Diuji pada `375px`, `768px`, `1024px`, `1280px`, dan simulasi zoom 200% (`640x450`); 0 console error, 0 HTTP error, 0 horizontal page overflow, dan seluruh token warna memenuhi rasio kontras >= 4,5:1.

---

## 2. Konten dan Kejujuran

| Pemeriksaan | Status | Bukti / Catatan |
|---|---|---|
| Proposisi nilai jelas di awal halaman | Lolos | Hero menampilkan penawaran paket Umroh & Haji beserta alur pendaftaran online. |
| Nama brand dari `config('brand.name')` | Lolos | Seluruh Blade membaca `config('brand.name')` (`BRAND_NAME` di `.env`), teruji di `BerandaPublikTest`. |
| Bebas klaim terlarang (`terpercaya`, `ribu jamaah`, `PPIU`, `PIHK`, `testimoni`, `rating`) | Lolos | Audit `grep` pada `app/`, `resources/views/`, `lang/` menghasilkan 0 kecocokan klaim palsu. |
| Bebas rekening/WA/email karangan | Lolos | Memakai konfigurasi `config/brand.php` dengan fallback placeholder ramah bila belum diisi di `.env`. |
| Semua teks UI dari `lang/id/site.php` | Lolos | Teks UI, label form, status, pesan sukses/gagal, serta paginasi (`lang/id/pagination.php`, `lang/id.json`) terpusat. |
| Data paket/jadwal/hotel/maskapai/muthawwif nyata dari DB | Lolos | Diambil langsung dari `db_haji_umroh` (termasuk kartu mini-UI di hero & bento). |
| Kebijakan pembatalan disembunyikan sebelum diisi pemilik | Lolos | Item FAQ pembatalan bernilai `'a' => null` di `lang/id/site.php` dan difilter otomatis oleh `BerandaController`. |
| Disclaimer proyek akademik tampil | Lolos | Tampil di footer publik (`layouts/public.blade.php`) dan halaman `/privasi`. |

---

## 3. Integritas Database (`db_haji_umroh`)

- **Migration Additive**: 8 berkas migration di `database/migrations/2026_12_15_000001_*` s.d. `000008_*` hanya menambah tabel (`users`, `sessions`, `cache`, `konfirmasi_pembayaran`) dan kolom opsional (`gambar`, `foto`, `'Website'` pada enum `sumber_lead`) dengan tipe FK & collation `utf8mb4_unicode_ci` identik dengan tabel induk.
- **Verifikasi Jumlah Baris `db_haji_umroh`**:
  - Tabel asli utuh: `cabang` (3), `maskapai` (3), `muthawwif` (3), `hotel` (4), `paket` (5), `jamaah` (14), `dokumen_jamaah` (10), `pendaftaran` (10), `pembayaran` (12), `perlengkapan_jamaah` (7).
  - Tambahan seeder additive sesuai keputusan proyek: `staff_agen` = 6 (5 asli + 1 `"Pendaftaran Online"`), `jadwal_keberangkatan` = 8 (5 asli + 3 jadwal Umrah 2027 dari `JadwalDemoSeeder`), `users` = 2 (`admin@alsafar.test` & `jamaah@alsafar.test`).
- **Query Integritas `docs/DATABASE.md` Bagian 8**:
  - **R4** (selisih `kuota_total - COUNT(pendaftaran aktif) <> kuota_tersedia`): **0 baris**.
  - **R5** (pendaftaran `Lunas` dengan `SUM(pembayaran Sah) < total_biaya`): **0 baris**.
- **Audit Perintah Destruktif**: `0` kemunculan `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`, atau `RefreshDatabase` aktif di kode, skrip, maupun test; `tests/TestCase.php` melempar `RuntimeException` bila `DB_DATABASE` mengarah ke `db_haji_umroh`.

---

## 4. Pengujian Fungsi (Publik, Jamaah, Admin)

- **Area Publik (`/`, `/paket`, `/paket/{kode_paket}`, `/jadwal`, `/privasi`)**:
  - Navigasi desktop & drawer mobile berfungsi; `scroll-margin-top: 6rem` mencegah navbar menutupi heading anchor.
  - Filter jenis paket, pencarian kata kunci (dengan wildcard `LIKE` di-escape lewat `like_pattern()`), detail paket berbasis `kode_paket`, jadwal khusus keberangkatan mendatang (`tgl_berangkat >= hari ini`), label `"Penuh"` saat `kuota_tersedia = 0`, kalkulator simulasi cicilan Alpine (`Quad`/`Triple`/`Double`, tenor 3-12 bulan), dan akordeon FAQ keyboard-accessible berjalan sesuai spesifikasi.
- **Area Jamaah (`/register`, `/login`, `/akun/*`)**:
  - Registrasi membuat `jamaah` (`JMH` + 4 digit) + `users` secara atomik dalam `DB::transaction`.
  - Pendaftaran paket menghitung biaya kamar (`Quad +0`, `Triple +Rp 2.000.000`, `Double +Rp 4.000.000`), mengurangi `kuota_tersedia` dengan `lockForUpdate()`, serta menolak jadwal penuh, jadwal lewat, dan pendaftaran ganda non-`Batal`.
  - Unggah dokumen (`KTP`, `Paspor`, `KK`, `Buku Nikah`, `Foto`) dan konfirmasi pembayaran menyimpan berkas ke disk privat `local` dengan `hashName()`, menolak ekstensi ganda & MIME palsu (inspeksi magic-byte `finfo`), dan disajikan lewat rute ber-Policy (`/akun/berkas/{jenis}/{id}`).
- **Dasbor & CRUD Admin (`/admin/*`)**:
  - Middleware `EnsureRole` menolak jamaah dengan HTTP `403`.
  - Dasbor menampilkan 4 kartu metrik akurat (`Rp 254.000.000` dari 11 pembayaran `Sah`), grafik pemasukan bulanan & donat status pendaftaran, antrean verifikasi, dan pendaftaran terbaru.
  - **CRUD 12 Entitas** (`Paket`, `Hotel`, `Jadwal`, `Jamaah`, `Dokumen`, `Pendaftaran`, `Pembayaran`, `Perlengkapan`, `Maskapai`, `Muthawwif`, `Cabang`, `Staff & Agen`): mendukung pencarian, filter, paginasi Bahasa Indonesia, tambah, ubah, modal konfirmasi hapus, tangkapan FK `SQLSTATE[23000]` menjadi pesan ramah, pembatalan/pengaktifan pendaftaran via `PendaftaranService`, pencatatan & pembatalan pembayaran tanpa hapus fisik (aturan **R14**), cetak kuitansi & laporan pembayaran (+ ekspor CSV), serta Log Harga Paket otomatis lewat `PaketObserver` (aturan **R6** & **R8**).

---

## 5. Keamanan dan Privasi

- **Rahasia & `.env`**: `.env` tercantum di `.gitignore`; tidak ada password/API key produksi di kode sumber.
- **Perlindungan Berkas Sensitif**: Dokumen jamaah, bukti transfer, dan foto profil jamaah disimpan di `storage/app/private` (disk `local`), tidak dapat diakses lewat `/storage/...`, dan dilindungi oleh `DokumenPolicy`, `PembayaranPolicy`, `KonfirmasiPolicy`, serta `JamaahPolicy`.
- **XSS & Mass Assignment**: `0` penggunaan `{!! !!}` di seluruh `resources/views/`; seluruh 15 model menggunakan `$fillable` eksplisit (tanpa `$guarded = []`); kolom `role` tidak ada di `User::$fillable`.
- **Privasi Data Pribadi**: NIK dan nomor paspor tidak pernah dimuat di halaman publik, di-mask di tabel daftar jamaah admin (`3174********0001`, `C1****34`), dan hanya tampil utuh pada halaman detail jamaah khusus admin (`/admin/jamaah/{jamaah}`).
- **Rate Limiting**: Aktif pada login (`LoginRequest` RateLimiter), registrasi (`throttle:10,1`), unggah dokumen (`throttle:15,1`), konfirmasi pembayaran (`throttle:15,1`), serta pembaruan profil & sandi (`throttle:15,1` / `throttle:10,1`).

---

## 6. Responsif, Aksesibilitas (WCAG 2.2 AA), Desain, & Performa

### Hasil Pengukuran Kontras Warna (WCAG 2.2 AA >= 4,5:1)
| Pasangan Token | Warna Teks | Warna Latar | Rasio Kontras | Status |
|---|---|---|---|---|
| Teks utama di permukaan kartu | `--ink` (`#151518`) | `--surface` (`#FFFFFF`) | **18,22 : 1** | Lolos AAA |
| Teks utama di latar halaman | `--ink` (`#151518`) | `--bg` (`#F4F4F6`) | **16,59 : 1** | Lolos AAA |
| Teks sekunder di permukaan kartu | `--muted` (`#6B6B76`) | `--surface` (`#FFFFFF`) | **5,26 : 1** | Lolos AA |
| Teks sekunder di latar halaman | `--muted` (`#6B6B76`) | `--bg` (`#F4F4F6`) | **4,79 : 1** | Lolos AA |
| Teks putih di tombol/banner biru | `#FFFFFF` | `--blue-600` (`#2563EB`) | **5,17 : 1** | Lolos AA |
| Chip status hijau (`Sah`/`Lunas`/`Valid`) | `--ok` (`#15803D`) | `--ok-bg` (`#E8F7EE`) | **4,53 : 1** | Lolos AA |
| Chip status kuning (`Menunggu`/`Cicilan`) | `--warn` (`#B45309`) | `--warn-bg` (`#FEF3E2`) | **4,58 : 1** | Lolos AA |
| Chip status merah (`Batal`/`Ditolak`) | `--bad` (`#B91C1C`) | `--bad-bg` (`#FDECEC`) | **5,66 : 1** | Lolos AA |

### Aksesibilitas & Responsif
- **Skip Link & Urutan Fokus**: Tautan `"Langsung ke isi utama"` hadir sebagai elemen fokus pertama (`Tab`) di layout publik (termasuk `/login` dan `/register`), jamaah, dan admin dengan `:focus-visible` `3px solid #2F6BFF`.
- **Struktur Heading & ARIA**: Tepat satu `<h1>` per halaman tanpa lompatan level heading; field bermasalah menyematkan `aria-invalid="true"` dan `aria-describedby` ke pesan galat; chip status selalu memiliki label teks eksplisit; `@media (prefers-reduced-motion: reduce)` menonaktifkan animasi.
- **Viewport & Target Sentuh**: Diuji pada `375x812`, `768x1024`, `1024x768`, `1280x900`, dan `640x450` (setara zoom 200%) tanpa horizontal page overflow; tabel lebar menggulir di dalam kontainer `overflow-x-auto`; tombol aksi utama, navigasi sidebar admin, dan kontrol drawer memenuhi tinggi target sentuh `>= 44px`.
- **Kesesuaian Desain & Performa**: `0` kode warna hex mentah di Blade, `0` em-dash (`—`), `0` foto wajah/stok/tempat suci realistis, gambar di bawah fold memakai `loading="lazy"`, dan seluruh 22 rute halaman daftar bebas N+1 (`<= 16` query tetap per halaman).

---

## 7. Catatan Kecil & Daftar TODO Pemilik / Kelompok Sebelum Pengumpulan

### Catatan Teknis Minor (Non-Blocker)
1. Aksi **Batalkan** pembayaran di tabel `/admin/pembayaran` menggunakan dialog konfirmasi bawaan browser (`confirm(...)`), sedangkan penghapusan data CRUD menggunakan komponen modal UI Alpine (`<x-modal>`).
2. Pengukuran metrik numerik Lighthouse (LCP/CLS) disarankan dijalankan sekali melalui Chrome DevTools lokal saat presentasi karena Worker sandbox browser otomatis menonaktifkan API `PerformanceObserver`.

### Daftar TODO Pemilik & Kelompok (Wajib Dilengkapi Sebelum Hari-H)
- [ ] **Nama Brand Final**: Saat ini menggunakan placeholder kerja `Al-Safar` (`BRAND_NAME="Al-Safar"` di `.env`). Ganti di `.env` bila kelompok menetapkan nama brand akhir.
- [ ] **Rekening Resmi Travel**: Isi `REKENING_BANK`, `REKENING_NOMOR`, dan `REKENING_ATAS_NAMA` di `.env` agar tampil di halaman pembayaran jamaah & kuitansi.
- [ ] **Nomor WhatsApp & Email Resmi**: Isi `BRAND_WA_NUMBER` (format `628...`) dan `BRAND_EMAIL` di `.env` agar tombol konsultasi WhatsApp aktif.
- [ ] **Kebijakan Pembatalan / Refund**: Isi jawaban item FAQ `"Bagaimana kebijakan pembatalan?"` pada `lang/id/site.php` (ubah `'a' => null` menjadi teks kebijakan resmi) bila ingin ditampilkan di beranda.
- [ ] **Tinjauan Halaman Privasi**: Pastikan teks `/privasi` (`lang/id/site.php` bagian `privasi`) telah disetujui seluruh anggota kelompok.
- [ ] **Identitas Kelompok & Waskita LMS**: Lengkapi daftar Nama & NIM anggota kelompok (3-5 orang) di `README.md` dan submit nama kelompok, anggota, serta tema ke **Google Spreadsheet di Waskita LMS**.

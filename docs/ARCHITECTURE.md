# ARCHITECTURE.md

## Stack (default, boleh diganti jika tim lebih menguasai stack lain tetapi tetap Laravel)
- **Laravel 11**, PHP 8.2, MySQL/MariaDB 10.4 (XAMPP)
- **Blade** + **Laravel Breeze (Blade)** untuk autentikasi
- **Tailwind CSS** + **Alpine.js** (menu mobile, FAQ, simulasi cicilan, modal, preview upload)
- **Chart.js** (hanya dasbor admin, di-import lewat Vite)
- Ikon: SVG inline gaya Lucide di `resources/views/components/icons/`
- Kuitansi dan laporan: halaman Blade dengan **print CSS** (tanpa paket PDF tambahan)
- Hosting (opsional): lokal XAMPP untuk presentasi; bila perlu hosting PHP 8.2 + MySQL

## Struktur folder
```
/
├─ CLAUDE.md
├─ docs/                       # PRD, ARCHITECTURE, DATABASE, DESIGN, CONTENT, TASKS, QA_CHECKLIST, PROMPTS
├─ app/
│  ├─ Models/                  # lihat DATABASE.md bagian 6
│  ├─ Observers/PaketObserver.php
│  ├─ Policies/                # PendaftaranPolicy, DokumenPolicy, PembayaranPolicy, KonfirmasiPolicy
│  ├─ Services/
│  │  ├─ BiayaKamar.php        # baca config/biaya.php
│  │  ├─ KodeGenerator.php     # id_jamaah, no_pendaftaran, no_kuitansi
│  │  ├─ PendaftaranService.php  # buat, batalkan, aktifkan, kuota (R1,R4,R7)
│  │  ├─ PembayaranService.php   # setujui konfirmasi, batalkan, hitung status (R5,R9)
│  │  └─ DokumenService.php      # unggah, verifikasi (R8)
│  └─ Http/
│     ├─ Controllers/
│     │  ├─ Public/            # Beranda, Paket, Jadwal, Privasi
│     │  ├─ Jamaah/            # Dashboard, Pendaftaran, Dokumen, Pembayaran, Profil, Berkas
│     │  └─ Admin/             # Dashboard + satu resource controller per entitas
│     ├─ Middleware/EnsureRole.php
│     └─ Requests/             # FormRequest per form
├─ config/
│  ├─ brand.php                # name, wa_number, email, rekening (placeholder)
│  └─ biaya.php                # surcharge tipe kamar
├─ database/
│  ├─ sql/db_haji_umroh.sql    # salinan dump, untuk import ulang
│  ├─ migrations/              # HANYA additive
│  └─ seeders/
├─ lang/id/site.php            # SEMUA teks UI (dari CONTENT.md)
├─ resources/
│  ├─ css/app.css              # token desain (DESIGN.md)
│  ├─ js/app.js                # Alpine + Chart.js
│  └─ views/
│     ├─ layouts/              # public.blade.php, jamaah.blade.php, admin.blade.php
│     ├─ components/           # x-card, x-button, x-badge-status, x-modal, x-form-input, x-upload-preview, icons/*
│     ├─ public/               # beranda (partials per section), paket, jadwal, privasi
│     ├─ jamaah/
│     └─ admin/
├─ routes/web.php
├─ tests/Feature/              # Kuota, StatusPembayaran, Otorisasi, Upload, Observer
├─ .env.example
└─ README.md
```

## Routing

| Grup | Prefix / middleware | Route |
|---|---|---|
| Publik | tanpa auth | `/`, `/paket`, `/paket/{paket:kode_paket}`, `/jadwal`, `/privasi` |
| Auth | Breeze | `/login`, `/register`, `/logout` |
| Jamaah | `auth`, `role:jamaah`, prefix `/akun` | `/akun` (dashboard), `/akun/daftar/{jadwal}` (GET form, POST simpan), `/akun/pendaftaran/{pendaftaran}`, `/akun/dokumen` (+ POST unggah), `/akun/pembayaran` (+ POST konfirmasi), `/akun/profil`, `/akun/berkas/{jenis}/{id}` (unduh berkas milik sendiri) |
| Admin | `auth`, `role:admin`, prefix `/admin`, name `admin.` | `dashboard`, `resource` untuk: `paket`, `hotel`, `jadwal`, `jamaah`, `dokumen`, `pendaftaran`, `pembayaran`, `perlengkapan`, `maskapai`, `muthawwif`, `cabang`, `staff`; plus `konfirmasi` (index, show, setujui, tolak), `log-paket` (index), `laporan/pembayaran`, `pembayaran/{id}/kuitansi`, `berkas/{jenis}/{id}` |

Route model binding untuk key string: `Jamaah` dan `Pendaftaran` memakai PK string; `Paket` memakai `kode_paket`.

## Otorisasi
- `EnsureRole` memeriksa `auth()->user()->role`.
- Policy memastikan jamaah hanya mengakses pendaftaran, dokumen, pembayaran, dan berkas miliknya (`user.id_jamaah`).
- Pengguna jamaah yang membuka `/admin/*` mendapat 403; tamu diarahkan ke login.

## Alur registrasi jamaah
`RegisteredUserController` (dimodifikasi): validasi → `DB::transaction` { buat `jamaah` (id via `KodeGenerator`), buat `users` role `jamaah` dengan `id_jamaah` } → login.
Field wajib mengikuti kolom NOT NULL tabel `jamaah`: nama_lengkap, nik (16 digit, unik di aplikasi), jenis_kelamin, tgl_lahir, no_hp; plus email dan password.

## Aturan data
- `lang/id/site.php` adalah satu-satunya sumber teks (lihat `CONTENT.md`). Akses `__('site.hero.title')`.
- Aturan bisnis hanya di `app/Services` (lihat `DATABASE.md` bagian 5).
- Semua tombol WhatsApp memakai helper `wa_link($pesan)` yang membaca `config('brand.wa_number')`.

## Environment variables (`.env.example`)
```
APP_NAME="Al-Safar"
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_haji_umroh
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
BRAND_NAME="Al-Safar"
BRAND_WA_NUMBER=62XXXXXXXXXX
BRAND_EMAIL=
REKENING_BANK=
REKENING_NOMOR=
REKENING_ATAS_NAMA=
```
`SESSION_DRIVER=file` dan `CACHE_STORE=file` menghindari pembuatan tabel tambahan di database yang sudah ada.

## SEO dan metadata (halaman publik)
`<title>` dan meta description unik per halaman, satu H1, OG title/description, favicon, `lang="id"`, alt text informatif, `robots.txt`.

## Keamanan dan privasi
- CSRF aktif (default), validasi lewat FormRequest, `$fillable` eksplisit.
- Berkas sensitif di disk private; nama berkas diacak; MIME dan ukuran divalidasi.
- Password di-hash (default Breeze); rate limit pada login dan form unggah (`throttle`).
- Data minimal: NIK dan nomor paspor tidak pernah tampil di halaman publik; di dasbor ditampilkan sebagian (mask) pada tabel daftar, penuh hanya pada halaman detail admin.
- Halaman `/privasi` menjelaskan data yang dikumpulkan.
- Tidak ada query mentah dengan input pengguna; gunakan binding.

## Testing
Feature test minimal: (1) kuota berkurang dan bertambah, (2) pendaftaran ditolak jika kuota 0 atau jadwal lewat, (3) status otomatis Menunggu DP/Cicilan/Lunas, (4) setujui konfirmasi membuat pembayaran + kuitansi, (5) jamaah tidak bisa membuka data jamaah lain, (6) observer mencatat log harga, (7) unggah menolak MIME/ukuran tidak valid. Gunakan database uji terpisah, **bukan** `db_haji_umroh`.

## Performa
Eager loading, paginasi 10-15 baris, indeks bawaan FK sudah cukup; gambar paket/hotel dibatasi 2 MB dan `loading="lazy"`.

## Dokumentasi yang harus ada di README
Prasyarat, cara import SQL, menjalankan migrate/seed, akun demo, `storage:link`, cara menjalankan lokal, ganti nama brand/WA/rekening, struktur folder, daftar fitur, anggota kelompok, peringatan "jangan `migrate:fresh`".

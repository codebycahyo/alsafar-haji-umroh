# CLAUDE.md — Aturan Kerja Agent

> Baca file ini PERTAMA di setiap sesi. Lalu baca `docs/PRD.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/DESIGN.md`, `docs/CONTENT.md`, dan `docs/TASKS.md`.

## Proyek
Web final project mata kuliah (Laravel): sistem informasi dan pendaftaran **travel Haji & Umroh**. Terdiri dari dua bagian:
1. **Tampilan user**: landing page publik + area jamaah (daftar paket, unggah dokumen, pembayaran, perlengkapan).
2. **Dasbor admin**: statistik, CRUD seluruh data, verifikasi dokumen, pembayaran, laporan.

Database **sudah jadi**: `db_haji_umroh` (file `database/sql/db_haji_umroh.sql`). Bahasa situs: **Bahasa Indonesia**.

## Aturan yang tidak boleh dilanggar
1. **DATABASE SUDAH ADA.** Dilarang menjalankan `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`, atau `DROP TABLE`. Perintah itu menghapus data dan tabel hasil import.
2. **Migration hanya additive** (tambah tabel/kolom baru lewat `Schema::table`/`Schema::create`). Jangan membuat ulang, mengganti nama, atau menghapus tabel/kolom lama. Daftar migration yang diizinkan ada di `docs/DATABASE.md`.
3. **Jangan mengubah atau menghapus data contoh** yang sudah ada. Data baru untuk demo ditambahkan lewat seeder terpisah atau lewat dasbor admin.
4. **Nama brand = "Al-Safar"** (placeholder kerja). Simpan di satu tempat (`config/brand.php` → `name`). Jangan hardcode di Blade/komponen.
5. **Jangan mengarang klaim**: tidak ada nomor izin PPIU/PIHK, logo Kemenag/instansi, testimoni, jumlah jamaah berangkat, "terpercaya sejak", rating, penghargaan, atau perbandingan dengan travel lain yang tidak bisa diverifikasi.
6. **Data paket, jadwal, hotel, maskapai, muthawwif selalu dari database.** Jangan menyalin data ke Blade atau array statis.
7. **Nomor WhatsApp, email, rekening tujuan = placeholder** di `config/brand.php` / `.env`. Jangan hardcode dan jangan mengarang nomor rekening.
8. **Tidak ada secret** (password DB, key) di repo. Gunakan `.env` + `.env.example`. Pastikan `.env` ter-ignore.
9. **Teks UI hanya dari `docs/CONTENT.md`**, dipindahkan ke `lang/id/site.php`. Jangan menyebar teks ke banyak file.
10. **Logika bisnis hanya di `app/Services`** (kuota, status otomatis, nomor otomatis, biaya kamar). Controller tipis, Blade tidak berisi logika bisnis. Proses multi-tabel wajib `DB::transaction`.
11. **Berkas sensitif (dokumen jamaah, bukti bayar, foto jamaah) disimpan di disk private** dan diakses lewat route yang terotorisasi. Hanya gambar paket/hotel yang boleh di disk `public`.
12. **Otorisasi wajib**: middleware role (`admin` / `jamaah`) + Policy. Jamaah hanya boleh melihat/mengubah data miliknya.
13. **Jangan menambah fitur di luar MVP** (lihat `docs/PRD.md` bagian "Di luar scope").

## Stack
Laravel 11 (PHP 8.2) + Blade + Laravel Breeze (auth) + Tailwind CSS + Alpine.js + Chart.js (dasbor admin) + MySQL/MariaDB (XAMPP). Tanpa React/Vue/Livewire. Ikon: SVG inline gaya Lucide. Font: Plus Jakarta Sans (Google Fonts, `display=swap`).

## Perintah
```bash
composer install
cp .env.example .env && php artisan key:generate
# import database/sql/db_haji_umroh.sql ke MySQL (phpMyAdmin) SEBELUM migrate
php artisan migrate            # hanya migration additive
php artisan db:seed            # AdminSeeder, StaffOnlineSeeder (tidak mengubah data lama)
php artisan storage:link
npm install
npm run dev                    # lokal
npm run build                  # produksi
php artisan test
```

## Gaya kode
- Resource controller per entitas, `FormRequest` untuk validasi, route dikelompokkan `public` / `jamaah` / `admin`.
- Model Eloquent: `$timestamps = false` untuk tabel lama; set `$table`, `$primaryKey`; `Jamaah` & `Pendaftaran` memakai `$incrementing = false`, `$keyType = 'string'`.
- Eager loading (`with()`) di semua halaman daftar; tidak ada N+1.
- Komponen Blade kecil dan reusable (`x-card`, `x-button`, `x-badge-status`, `x-modal`, `x-form-input`, `x-upload-preview`).
- Aksesibilitas bukan opsional: label terlihat, focus ring, kontras AA, navigasi keyboard.
- Tidak ada paket Composer/npm baru tanpa alasan; sebutkan alasannya saat commit.
- Komentar singkat Bahasa Indonesia pada logika penting (kuota, status otomatis, observer).

## Cara bekerja
- Kerjakan **satu fase dari `docs/TASKS.md` per sesi**, centang setelah selesai.
- Sebelum menandai selesai: `php artisan test` dan `npm run build` lolos; cek tampilan 375px / 768px / 1280px.
- Jika ada keputusan ambigu atau butuh data pemilik (nama brand, rekening, kebijakan refund, aturan poin) → **tanya / tinggalkan `TODO`**, jangan menebak.
- Setelah perubahan besar, perbarui bagian "Status" di `docs/TASKS.md`.
- Commit git setelah tiap fase. Satu anggota kelompok = satu branch.

## Pertanyaan terbuka (tanyakan ke tim, jangan asumsikan)
- Nama brand final (default kerja: "Al-Safar").
- Aturan biaya tipe kamar: pola data contoh Quad +0, Triple +Rp2.000.000, Double +Rp4.000.000. Benar?
- Pendaftaran online: boleh menambah nilai `Website` pada enum `sumber_lead` dan satu staff "Pendaftaran Online"? (default: ya, additive)
- Aturan perolehan/klaim poin loyalitas (default: hanya ditampilkan, admin bisa mengubah manual).
- Teks kebijakan pembatalan dan pengembalian dana.
- Rekening tujuan, nomor WhatsApp, email resmi.
- Tiga jadwal contoh (Okt, Nov, Des 2026) sudah lewat per 15 Des 2026. Tambah jadwal mendatang lewat dasbor admin/seeder tambahan untuk demo?
- Nama kelompok, anggota, dan pembagian tugas.

## Arah desain (WAJIB baca `docs/DESIGN.md`)
Gaya: **SaaS-modern bersih** seperti referensi landing page "Apptics": navbar pill melayang, hero gradient pastel dengan kartu UI mengambang, bento grid berisi mini-UI, aksen biru, tombol pill gelap, kartu radius besar.
- Mockup/mini-UI memakai **data nyata dari database**, bukan angka karangan.
- Dilarang: foto wajah manusia, stok foto, gambar realistis Masjidil Haram/Ka'bah hasil AI, klaim palsu, em dash di teks UI.
- Gaya tidak boleh mengorbankan kontras AA, focus state, keyboard, performa, dan kejujuran konten.

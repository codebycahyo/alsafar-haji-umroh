# TASKS.md — Rencana Kerja Bertahap

> Kerjakan berurutan. Satu fase = satu sesi/commit. Centang `[x]` setelah selesai, `php artisan test` dan `npm run build` lolos.

**Status saat ini:** Seluruh Fase 0 s.d. Fase 8 selesai (16 Des 2026). Tinggal pengisian identitas kelompok & submit ke Google Spreadsheet (Waskita LMS) oleh tim.

## Pembagian peran kelompok (3-5 orang, sesuaikan)
| Peran | Fokus | Fase utama |
|---|---|---|
| A. Lead & Backend inti | Setup, migration, model, service, otorisasi, test | 0, 1, 2 |
| B. Frontend publik | Design system, landing page, paket, jadwal, simulasi | 3, 4 |
| C. Area jamaah | Register, daftar paket, dokumen, pembayaran | 5 |
| D. Admin dasbor | Layout admin, statistik, grafik, laporan | 6 |
| E. Admin CRUD | CRUD 12 entitas + upload, QA, dokumentasi | 7, 8 |

Aturan tim: satu branch per orang (`fitur/nama-fitur`), merge ke `main` lewat pull request, jangan commit `.env`.

## Fase 0 — Setup
- [x] Buat project Laravel 11, pasang Breeze (Blade), Tailwind, Alpine
- [x] Salin `db_haji_umroh.sql` ke `database/sql/`, import ke MySQL (phpMyAdmin)
- [x] Atur `.env` + `.env.example` (lihat `ARCHITECTURE.md`), `SESSION_DRIVER=file`
- [x] Pastikan `.env` ter-ignore; `php artisan storage:link`
- [x] Buat `config/brand.php`, `config/biaya.php`, `lang/id/site.php` (kerangka)
- [x] Token warna/font di `resources/css/app.css` + `tailwind.config.js` (`DESIGN.md`)
- [x] Tulis README awal (termasuk peringatan "jangan `migrate:fresh`")

## Fase 1 — Database dan model
- [x] Migration additive 1-8 (`DATABASE.md` bagian 4), cek tipe FK dan collation
- [x] Jalankan `php artisan migrate` dan pastikan data lama utuh (jalankan query uji bagian 8)
- [x] Model Eloquent untuk 13 tabel lama + `KonfirmasiPembayaran` + `User`, relasi lengkap
- [x] Seeder: `AdminSeeder`, `StaffOnlineSeeder`, `DemoJamaahSeeder` (+ `JadwalDemoSeeder`)
- [x] Middleware `EnsureRole` + Policy dasar

## Fase 2 — Service dan aturan bisnis
- [x] `KodeGenerator` (id_jamaah, no_pendaftaran, no_kuitansi)
- [x] `BiayaKamar` + `PendaftaranService` (R1, R4, R7, R13)
- [x] `PembayaranService` (R5, R6, R9, R14)
- [x] `DokumenService` (R8)
- [x] `PaketObserver` (R12)
- [x] Feature test: kuota, status otomatis, konfirmasi→pembayaran, observer, otorisasi, upload

## Fase 3 — Design system dan landing page
- [x] Rencana desain singkat + bandingkan dengan gambar referensi (`DESIGN.md` bagian 12)
- [x] Layout `public`, komponen dasar (`x-button`, `x-card`, `x-badge-status`, ikon)
- [x] Navbar pill + Hero (gradient, kartu mengambang dari data DB, garis vertikal)
- [x] Layanan (bento 3) dan Keunggulan (bento 6 sel / 7 kartu sesuai referensi & CONTENT.md)
- [x] Paket pilihan dan Jadwal terdekat (query DB, hanya jadwal mendatang)
- [x] Langkah daftar (4 kartu bernomor)
- [x] Simulasi cicilan (Alpine.js)
- [x] Banner harga, tabel perbandingan, FAQ, CTA penutup, footer wordmark raksasa
- [x] Semua teks dari `lang/id/site.php`

## Fase 4 — Halaman publik pendukung
- [x] `/paket` (filter jenis + pencarian + paginasi) dan `/paket/{kode}`
- [x] `/jadwal`
- [x] `/privasi` (draf, TODO tim)
- [x] Tombol WhatsApp dengan pesan terisi (`wa_link`)
- [x] Meta/OG/favicon, halaman 403/404 bergaya sama

## Fase 5 — Area jamaah
- [x] Register (buat `users` + `jamaah` dalam transaksi) dan login
- [x] Dashboard jamaah (stepper status, sisa tagihan)
- [x] Form daftar paket (pilih kamar, total otomatis, validasi kuota/jadwal)
- [x] Unggah dokumen (5 jenis, status, unggah ulang) ke disk private
- [x] Pembayaran: riwayat + form konfirmasi + unggah bukti
- [x] Status perlengkapan, profil + foto
- [x] Route unduh berkas ber-Policy

## Fase 6 — Dasbor admin: kerangka
- [x] Layout admin (sidebar, topbar), komponen tabel/modal/paginasi/empty state
- [x] Dashboard: 4 statistik, grafik pemasukan per bulan, donat status, tabel terbaru, antrean verifikasi
- [x] Halaman Konfirmasi Pembayaran (lihat bukti, Setujui/Tolak)
- [x] Laporan pembayaran per periode + cetak
- [x] Kuitansi cetak (print CSS)
- [x] Log Harga Paket (read-only)

## Fase 7 — CRUD admin
Setiap CRUD: index (cari + filter + paginasi), create, edit, hapus dengan modal, FormRequest, pesan sukses, penanganan error FK.
- [x] Paket (+ upload gambar)
- [x] Hotel (+ upload foto)
- [x] Jadwal Keberangkatan
- [x] Jamaah (+ foto, NIK/paspor di-mask di tabel)
- [x] Dokumen Jamaah (lihat berkas, Valid/Ditolak + catatan)
- [x] Pendaftaran (ubah status via service, batalkan/aktifkan kembali)
- [x] Pembayaran (catat manual, batalkan, bukti)
- [x] Perlengkapan
- [x] Maskapai, Muthawwif, Cabang, Staff & Agen

## Fase 8 — Kualitas dan serah terima
- [x] Responsif 375 / 768 / 1280, tanpa horizontal overflow
- [x] Aksesibilitas: keyboard, focus, kontras, heading order, zoom 200%
- [x] Audit N+1 (Debugbar/log query) di semua halaman daftar
- [x] Audit klaim palsu: cari "terpercaya", "ribu jamaah", nomor izin, testimoni, rating
- [x] Jalankan query integritas (`DATABASE.md` bagian 8) setelah skenario demo
- [x] Isi `docs/QA_REPORT.md` dari `QA_CHECKLIST.md`
- [x] README lengkap + akun demo + daftar TODO pemilik
- [x] Siapkan skenario presentasi (di `README.md` & `QA_REPORT.md`; submit nama kelompok/anggota/tema ke Google Spreadsheet Waskita LMS dilakukan oleh kelompok)

## Backlog (JANGAN dikerjakan di MVP)
Payment gateway, notifikasi email/WhatsApp otomatis, sistem poin loyalitas penuh, ekspor Excel/PDF kompleks, multi-bahasa, review/rating, blog, API publik.

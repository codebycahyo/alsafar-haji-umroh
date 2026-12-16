# PROMPTS.md — Prompt Siap Tempel per Fase

Tempel satu prompt per sesi. Agent otomatis membaca `CLAUDE.md`; prompt ini memastikan ia membaca dokumen yang tepat. Lampirkan juga gambar referensi desain saat menjalankan Prompt 3.

## Prompt 0 — Orientasi (jalankan sekali di awal)
```
Baca CLAUDE.md, lalu docs/PRD.md, docs/ARCHITECTURE.md, docs/DATABASE.md, docs/DESIGN.md, docs/CONTENT.md, dan docs/TASKS.md.
Jangan menulis kode dulu. Ringkas pemahamanmu dalam 10 poin, sebutkan asumsi dan hal yang perlu saya putuskan
(nama brand, aturan biaya kamar, sumber lead pendaftaran online, rekening, kebijakan refund, jadwal demo).
Ingatkan juga larangan menjalankan migrate:fresh pada database yang sudah ada.
```

## Prompt 1 — Fase 0 dan 1 (setup + database + model)
```
Kerjakan Fase 0 dan Fase 1 di docs/TASKS.md. Database db_haji_umroh sudah di-import; JANGAN membuat ulang tabel lama
dan JANGAN menjalankan migrate:fresh. Buat hanya migration additive sesuai docs/DATABASE.md bagian 4 (perhatikan tipe FK
int(11) bertanda dan varchar(10)/varchar(20), serta collation). Buat model + relasi untuk semua tabel (timestamps=false
untuk tabel lama; Jamaah dan Pendaftaran PK string non-incrementing), seeder, middleware EnsureRole.
Setelah selesai: jalankan migrate, jalankan query uji integritas, centang task, ringkas hasilnya.
```

## Prompt 2 — Fase 2 (service, aturan bisnis, test)
```
Kerjakan Fase 2. Implementasikan aturan R1-R14 di docs/DATABASE.md bagian 5 sebagai Service (KodeGenerator, BiayaKamar,
PendaftaranService, PembayaranService, DokumenService) dan PaketObserver. Gunakan DB::transaction dan lockForUpdate untuk
kuota dan nomor otomatis. Tulis Feature test untuk kuota, status otomatis, konfirmasi→pembayaran, observer log harga,
otorisasi jamaah, dan validasi upload. Test memakai database uji terpisah, bukan db_haji_umroh.
```

## Prompt 3 — Fase 3 (rencana desain + landing page)
```
Baca docs/DESIGN.md dengan teliti dan lihat gambar referensi yang saya lampirkan. JANGAN coding dulu. Tulis rencana desain:
token warna/font, wireframe ASCII hero dan dua bento grid, dan daftar apa yang sama / sengaja berbeda dari gambar referensi
(tema Haji & Umroh, data nyata di mini-UI). Tunggu persetujuan saya.

Setelah disetujui, bangun layout public, komponen dasar (x-button, x-card, x-badge-status, ikon), lalu section berurutan:
navbar pill, hero (gradient pastel + kartu mengambang dari data DB + garis vertikal biru), layanan, keunggulan, paket,
jadwal (hanya keberangkatan mendatang), langkah, simulasi cicilan, banner harga, perbandingan, FAQ, CTA, footer wordmark
raksasa. Teks dari lang/id/site.php (sumber: docs/CONTENT.md). Tanpa klaim palsu, tanpa foto wajah/stok foto.
Cek 375/768/1280 dan screenshot setelah tiap section.
```

## Prompt 4 — Fase 4 (halaman publik pendukung)
```
Kerjakan Fase 4: /paket (filter jenis + pencarian + paginasi), /paket/{kode_paket}, /jadwal, /privasi (draf dengan TODO tim),
helper wa_link dan tombol WhatsApp, meta/OG/favicon, halaman 403/404 bergaya sama. Ikuti docs/CONTENT.md.
```

## Prompt 5 — Fase 5 (area jamaah)
```
Kerjakan Fase 5: register (users + jamaah dalam satu transaksi), login, dashboard jamaah, form daftar paket (biaya kamar
otomatis, validasi R7), unggah dokumen ke disk private, riwayat pembayaran + form konfirmasi + unggah bukti, status
perlengkapan, profil. Berkas disajikan lewat route ber-Policy. Uji dengan mengganti ID di URL untuk memastikan jamaah
tidak bisa membuka data jamaah lain.
```

## Prompt 6 — Fase 6 (dasbor admin: kerangka)
```
Kerjakan Fase 6: layout admin (sidebar + topbar sesuai DESIGN.md bagian 7), komponen tabel/modal/paginasi/empty state,
dashboard dengan 4 statistik, grafik Chart.js (pemasukan per bulan, donat status), tabel pendaftaran terbaru, antrean
dokumen menunggu. Lalu halaman Konfirmasi Pembayaran (Setujui/Tolak via PembayaranService), laporan pembayaran per periode,
kuitansi cetak (print CSS), dan Log Harga Paket read-only.
```

## Prompt 7 — Fase 7 (CRUD admin)
```
Kerjakan Fase 7 untuk entitas: [sebutkan 2-3 entitas per sesi, mis. Paket, Hotel, Jadwal]. Setiap CRUD: index dengan cari +
filter + paginasi + eager loading, create/edit dengan FormRequest, upload (jika ada kolom berkas), hapus lewat modal,
pesan sukses sesuai CONTENT.md, dan penanganan error FK (pesan ramah). Pendaftaran dan Pembayaran HARUS lewat Service,
bukan update langsung.
```

## Prompt Gaya — audit kesesuaian dengan referensi
```
Bandingkan halaman landing dengan gambar referensi dan docs/DESIGN.md bagian 3. Daftar elemen khas yang belum ada atau
kurang mirip (navbar pill, label pill, heading berbadge ikon, hero gradient + kartu mengambang, bento ber-mini-UI,
langkah bernomor pudar, banner biru, tabel perbandingan, FAQ dua kolom, footer wordmark raksasa), serta pelanggaran aturan
(hex hardcode, kontras, foto wajah, klaim palsu). Perbaiki satu per satu tanpa mengubah copy, lalu tunjukkan before/after singkat.
```

## Prompt 8 — Fase 8 (audit kualitas)
```
Audit proyek terhadap docs/QA_CHECKLIST.md. Cek: integritas database (query R4 dan R5), otorisasi lintas jamaah, berkas
private tidak bisa diakses lewat URL langsung, kontras semua pasangan warna (khususnya teks putih di tombol/banner biru),
focus state, keyboard, heading order, horizontal overflow di 375px, N+1 di halaman daftar, meta/OG. Cari juga klaim terlarang:
grep "terpercaya", "ribu jamaah", "izin", "PPIU", "PIHK", "testimoni". Perbaiki yang blocking dan important; daftar yang polish.
Tulis hasil ke docs/QA_REPORT.md.
```

## Prompt 9 — Serah terima
```
Buat README.md lengkap (prasyarat, import SQL, migrate + seed, akun demo, storage:link, menjalankan lokal, ganti nama brand/
WA/rekening, struktur folder, daftar fitur, anggota kelompok, peringatan jangan migrate:fresh), siapkan skenario demo
presentasi dari docs/QA_CHECKLIST.md, dan daftar TODO pemilik. Pastikan tidak ada secret di repo (git grep) dan .env ter-ignore.
```

## Prompt perbaikan (template)
```
Masalah: [deskripsi + screenshot/viewport/halaman].
Perilaku yang diharapkan: [..].
Batasan: jangan ubah copy di lang/id/site.php, jangan ubah tabel lama, jangan tambah dependensi, jangan sentuh fitur lain.
Perbaiki, jalankan test dan build, dan jelaskan perubahannya dalam 3 poin.
```

## Prompt pembagian tim (jalankan di sesi tiap anggota)
```
Saya mengerjakan peran [A/B/C/D/E] di docs/TASKS.md pada branch [nama-branch]. Baca CLAUDE.md dan hanya kerjakan task
pada fase milik peran saya. Jangan mengubah file yang menjadi tanggung jawab peran lain kecuali untuk kontrak bersama
(service, config, lang). Jika perlu mengubah kontrak bersama, tulis alasannya dan beri tahu saya sebelum melanjutkan.
```

## Tips vibe coding
- Satu prompt = satu fase. Commit git setelah tiap fase supaya mudah rollback.
- Backup database (export phpMyAdmin) sebelum menjalankan migration baru dan sebelum demo.
- Kalau agent mulai mengarang (testimoni, izin, rekening, nama brand), hentikan dan ingatkan: "Baca aturan 1-13 di CLAUDE.md."
- Kalau agent mengusulkan `migrate:fresh`, tolak dan minta migration additive.
- Selalu cek hasil di HP sungguhan, bukan hanya devtools.
- Perbarui `Status` di TASKS.md supaya sesi baru tahu posisi terakhir.

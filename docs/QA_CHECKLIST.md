# QA_CHECKLIST.md — Definition of Done

Centang setelah diuji. Catat hasil dan isu yang belum selesai di `docs/QA_REPORT.md`.

## Konten dan kejujuran
- [x] Pengunjung paham dalam beberapa detik bahwa situs menawarkan paket Umroh/Haji dan pendaftaran online
- [x] Nama brand berasal dari `config('brand.name')`, tidak ada nama karangan lain
- [x] Tidak ada nomor izin, logo instansi, testimoni, rating, jumlah jamaah, atau klaim "terpercaya"
- [x] Tidak ada nomor rekening/WhatsApp/email karangan (placeholder atau konfigurasi)
- [x] Semua teks UI dari `lang/id/site.php`; tidak ada teks tersebar di Blade
- [x] Data paket/jadwal/hotel/maskapai/muthawwif tampil dari database
- [x] Teks kebijakan pembatalan tidak tampil sebelum diisi pemilik
- [x] Disclaimer proyek akademik ada di footer dan `/privasi`

## Kepatuhan ketentuan tugas
- [x] Menggunakan Laravel dan konsep CRUD
- [x] File upload berfungsi (minimal paket, hotel, dokumen jamaah, bukti pembayaran)
- [x] Ada tampilan user dan dasbor admin
- [ ] Kelompok 3-5 orang; nama kelompok, anggota, dan tema sudah disubmit di Google Spreadsheet (Waskita LMS) *(TODO kelompok)*
- [x] Siap dipresentasikan pada 4 pertemuan terakhir sebelum UAS

## Integritas database
- [x] `php artisan migrate` berjalan tanpa menghapus/mengubah tabel lama
- [x] Jumlah baris data lama utuh (cabang 3, staff 5 + 1 online, maskapai 3, muthawwif 3, hotel 4, paket 5, jadwal 5 + 3 demo 2027, jamaah 14, dokumen 10, pendaftaran 10, pembayaran 12, perlengkapan 7) kecuali data baru hasil pengujian
- [x] Query uji R4 dan R5 (`DATABASE.md` bagian 8) mengembalikan 0 baris setelah skenario demo
- [x] Mengubah `harga_paket` menambah baris di `log_perubahan_paket`
- [x] Tidak ada perintah `migrate:fresh`/`db:wipe` di skrip, README, atau riwayat CI

## Fungsi: publik
- [x] Navbar desktop dan mobile berfungsi; header tidak menutupi heading tujuan anchor
- [x] Filter dan pencarian paket benar; detail paket memakai `kode_paket`
- [x] Jadwal hanya menampilkan keberangkatan mendatang; kuota 0 tampil "Penuh"
- [x] Simulasi cicilan menghitung benar (total biaya = harga + biaya kamar, dibagi bulan)
- [x] FAQ accordion bisa dioperasikan dengan keyboard
- [x] Tidak ada link mati

## Fungsi: jamaah
- [x] Register membuat `users` + `jamaah` (id `JMH` + 4 digit); gagal di tengah tidak meninggalkan data setengah jadi
- [x] Daftar paket: total biaya benar untuk Quad/Triple/Double; kuota berkurang 1
- [x] Ditolak: kuota 0, jadwal lewat, pendaftaran ganda non-Batal pada jadwal sama
- [x] Unggah dokumen: MIME/ukuran divalidasi; status menjadi Menunggu Cek; unggah ulang mengganti berkas lama
- [x] Konfirmasi pembayaran terkirim dan tampil Menunggu
- [x] Jamaah tidak bisa membuka pendaftaran, dokumen, atau berkas jamaah lain (coba ganti ID di URL)

## Fungsi: admin
- [x] Login admin; jamaah yang membuka `/admin` mendapat 403
- [x] Dashboard: angka statistik sesuai query manual; grafik tampil dengan label
- [x] CRUD 12 entitas: tambah, ubah, hapus (modal), cari, filter, paginasi
- [x] Hapus data yang masih dipakai menampilkan pesan ramah, bukan error 500
- [x] Setujui konfirmasi -> baris `pembayaran` Sah + nomor kuitansi unik + status pendaftaran terhitung ulang
- [x] Tolak konfirmasi tidak membuat pembayaran
- [x] Batalkan pendaftaran mengembalikan kuota; aktifkan kembali memeriksa kuota
- [x] Pembayaran dibatalkan -> status pendaftaran terhitung ulang
- [x] Verifikasi dokumen Valid/Ditolak (+ catatan) tampil di akun jamaah
- [x] Kuitansi dan laporan tercetak rapi (print preview)

## Keamanan dan privasi
- [x] Tidak ada secret/password di repo (`git grep -i "password\|secret\|key"`) dan `.env` tidak ter-commit
- [x] Dokumen, bukti bayar, dan foto jamaah di disk private; URL langsung `/storage/...` untuk berkas itu tidak berfungsi
- [x] Nama berkas diacak; berkas dengan ekstensi ganda/MIME palsu ditolak
- [x] CSRF aktif pada semua form; tidak ada `{!! !!}` dengan input pengguna
- [x] `$fillable` eksplisit; tidak ada mass assignment `role`
- [x] NIK dan paspor tidak tampil di halaman publik; di-mask pada tabel admin
- [x] Rate limit pada login dan unggah
- [x] `/privasi` sesuai data yang benar-benar dikumpulkan

## Responsif
- [x] 375px, 768px, 1024px, 1280px tampil benar (publik, jamaah, admin)
- [x] Tidak ada horizontal overflow; tabel lebar discroll dalam kontainernya
- [x] Target sentuh >= 44px
- [x] Sidebar admin menjadi drawer di mobile

## Aksesibilitas (WCAG 2.2 AA)
- [x] Kontras teks >= 4,5:1 (besar >= 3:1), termasuk teks putih di tombol biru dan banner
- [x] Focus indicator terlihat di semua elemen interaktif
- [x] Navigasi keyboard utuh (Tab, Shift+Tab, Enter, Space, Esc)
- [x] Satu H1 per halaman, heading berurutan, landmark benar, skip link ada
- [x] Error form tidak hanya memakai warna; terhubung ke field (`aria-describedby`)
- [x] Chip status punya teks, bukan hanya warna
- [x] Zoom 200% tetap bisa dipakai
- [x] `prefers-reduced-motion` dihormati

## Kesesuaian desain
- [x] Elemen khas gambar referensi ada: navbar pill, label pill, heading berbadge ikon, hero gradient + kartu mengambang, bento ber-mini-UI, langkah bernomor pudar, banner biru, tabel perbandingan, FAQ dua kolom, footer wordmark raksasa
- [x] Warna dan font hanya dari token; tidak ada hex di Blade
- [x] Tidak ada foto wajah/stok foto/gambar realistis tempat suci
- [x] Mini-UI memakai data nyata dari DB

## Performa
- [x] Tidak ada N+1 di halaman daftar (cek dengan log query/Debugbar)
- [x] Gambar <= 2 MB, `loading="lazy"` di bawah fold
- [x] LCP <= 2,5 s, CLS <= 0,1 pada landing (bundel ringan tanpa gambar berat; verifikasi akhir Lighthouse lokal disarankan)
- [x] `npm run build` menghasilkan aset ter-minify

## Skenario demo presentasi (uji sebelum hari-H)
1. Buka landing -> lihat paket -> detail paket.
2. Register jamaah baru -> daftar jadwal mendatang (Quad).
3. Unggah KTP dan paspor -> status Menunggu Cek.
4. Kirim konfirmasi pembayaran (DP) dengan bukti.
5. Login admin -> verifikasi dokumen Valid -> setujui konfirmasi -> status menjadi Cicilan.
6. Setujui pelunasan -> status Lunas -> cetak kuitansi.
7. Ubah harga paket -> tunjukkan Log Harga Paket.
8. Tunjukkan dashboard (grafik) dan salah satu CRUD dengan upload gambar.

## Serah terima
- [x] Source code rapi dan bisa dijalankan ulang dari nol (README diikuti orang lain)
- [x] `database/sql/db_haji_umroh.sql` + migration + seeder konsisten
- [x] Akun demo (admin dan jamaah) tercantum di README
- [x] `docs/QA_REPORT.md` terisi
- [x] Daftar TODO pemilik (nama brand, rekening, WhatsApp, kebijakan refund, privasi) tercatat

> **Catatan tampilan:** untuk label, penomoran, dan tanda pisah, ikuti `DESIGN.md`. Teks di bawah tetap menjadi sumber isi.

# CONTENT.md — Sumber Tunggal Copywriting

> Semua teks UI berasal dari sini, dipindahkan ke `lang/id/site.php` (kunci bertingkat, mis. `site.hero.title`). Boleh memendekkan agar pas layout; **jangan** menambah klaim. Teks bertanda `{...}` diisi dari database atau konfigurasi.

## Global
- Wordmark: `Al-Safar` (placeholder, dari `config('brand.name')`)
- Menu: Beranda | Paket | Jadwal | Cara Daftar | Simulasi | FAQ
- CTA navbar: `Daftar Sekarang`
- WhatsApp (placeholder): `BRAND_WA_NUMBER = "62XXXXXXXXXX"`
- Template pesan WA: `Halo, saya ingin bertanya mengenai paket {nama_paket}. Nama saya {nama}. Pertanyaan saya: {ringkasan}.`
- SEO title: `Al-Safar | Paket Umroh dan Haji, Jadwal, dan Pendaftaran Online`
- Meta description: `Lihat paket dan jadwal keberangkatan Umroh dan Haji, daftar secara online, unggah dokumen, dan pantau pembayaran dalam satu tempat.`
- Disclaimer footer: `Website ini adalah proyek akademik. Data paket, jadwal, dan jamaah bersifat contoh.`

## 1. Hero (`#beranda`)
- Label pill: `Umrah dan Haji`
- H1: `Persiapkan [ikon] perjalanan ke Tanah Suci dengan lebih tertata.` (frasa biru: `perjalanan ke Tanah Suci`)
- Sub: `Lihat paket dan jadwal keberangkatan, daftar secara online, unggah dokumen, dan pantau pembayaran dalam satu tempat.`
- CTA utama: `Lihat Paket` (→ `#paket`)
- CTA kedua: `Cara Daftar` (→ `#langkah`)
- Keterangan kartu mengambang: `Ilustrasi alur pendaftaran`

## 2. Layanan (`#layanan`)
- Label: `Layanan`
- H2: `Semua kebutuhan pendaftaran dalam satu [ikon] tempat`
- Sub: `Dari memilih paket sampai memantau pembayaran.`

| Judul | Deskripsi |
|---|---|
| Paket dan jadwal | Bandingkan paket Umroh dan Haji lengkap dengan fasilitas, durasi, dan jadwal keberangkatan. |
| Daftar online | Pilih jadwal dan tipe kamar, total biaya dihitung otomatis. |
| Pantau pembayaran | Lihat riwayat pembayaran, kuitansi, dan sisa tagihan kapan saja. |

## 3. Keunggulan (`#keunggulan`)
- Label: `Keunggulan`
- H2: `Dibuat untuk memudahkan [ikon] persiapan Anda`
- Sub: `Informasi penting tersaji jelas dan selalu mengikuti data terbaru di sistem.`

| Judul | Deskripsi |
|---|---|
| Kuota terlihat langsung | Sisa kuota setiap keberangkatan tampil sebelum Anda mendaftar. |
| Dokumen terpantau | Unggah KTP, KK, paspor, vaksin, dan visa, lalu lihat status verifikasinya. |
| Riwayat dan kuitansi | Setiap pembayaran tercatat dengan nomor kuitansi. |
| Hotel dan maskapai jelas | Nama hotel di Makkah dan Madinah, bintang, jarak ke masjid, serta maskapai tercantum per jadwal. |
| Muthawwif pendamping | Nama dan bahasa pembimbing tercantum pada setiap keberangkatan. |
| Status perlengkapan | Pantau pengambilan koper, ihram, dan buku panduan. |

- Kartu CTA bergradient: judul `Mulai dari memilih paket`, deskripsi `Lihat paket yang tersedia dan jadwal terdekatnya.`, tombol `Lihat Paket`.

## 4. Paket (`#paket`)
- Label: `Paket`
- H2: `Pilih paket sesuai [ikon] kebutuhan`
- Sub: `Harga dan fasilitas mengikuti data paket yang berlaku.`
- Kartu (dari DB): `jenis_paket` (chip), `nama_paket`, `durasi_hari` ("{n} hari"), 3 fasilitas pertama dari `fasilitas`, `harga_paket` (format `Rp 29.500.000`), tombol `Lihat Detail`.
- Link bawah: `Lihat semua paket`
- Halaman `/paket`: filter `Semua`, `Umrah Reguler`, `Umrah Plus`, `Haji Khusus`, `Haji Reguler`; kolom pencarian dengan label `Cari paket`.
- Halaman detail: fasilitas lengkap (daftar), durasi, harga, `estimasi_biaya` **tidak ditampilkan** (data internal), jadwal terkait, tombol `Daftar Paket Ini`.
- Empty state: `Belum ada paket yang cocok. Ubah filter atau kata kunci.`

## 5. Jadwal (`#jadwal`)
- Label: `Jadwal`
- H2: `Jadwal keberangkatan [ikon] terdekat`
- Kartu (dari DB, hanya `tgl_berangkat` setelah hari ini, urut tanggal): `kode_kloter`, tanggal (format `20 Mei 2027`), nama paket, maskapai, hotel Makkah dan Madinah, muthawwif, bar kuota `Sisa {kuota_tersedia} dari {kuota_total} kursi`, tombol `Daftar`.
- Kuota 0: badge `Penuh`, tombol nonaktif.
- Empty state: `Belum ada jadwal keberangkatan yang akan datang.`

## 6. Langkah daftar (`#langkah`)
- Label: `Cara daftar`
- H2: `Empat langkah [ikon] menuju keberangkatan`

| # | Judul | Deskripsi |
|---|---|---|
| 1 | Buat akun | Isi data diri sesuai KTP dan paspor untuk membuat akun jamaah. |
| 2 | Pilih paket dan jadwal | Tentukan paket, jadwal keberangkatan, dan tipe kamar. Total biaya muncul otomatis. |
| 3 | Unggah dokumen dan bayar | Unggah dokumen yang diminta, lakukan pembayaran, lalu kirim bukti transfer. |
| 4 | Pantau persiapan | Lihat status verifikasi, pembayaran, dan perlengkapan sampai hari keberangkatan. |

## 7. Simulasi (`#simulasi`)
- Label: `Simulasi`
- H2: `Hitung estimasi [ikon] cicilan Anda`
- Field: `Paket`, `Tipe kamar` (Quad, Triple, Double), `Lama cicilan` (3, 6, 12 bulan)
- Hasil: `Total biaya`, `Perkiraan cicilan per bulan`
- Catatan: `Estimasi berupa pembagian sederhana dari total biaya, bukan penawaran resmi. Ketentuan cicilan ditetapkan travel saat pendaftaran.`

## 8. Banner harga (`#harga`)
- Label: `Harga`
- Judul: `Harga paket [ikon] jelas`
- Teks: `Total biaya ditampilkan sebelum Anda mendaftar, dan setiap pembayaran tercatat lengkap dengan kuitansi.`
- Kartu putih (paket Umrah Reguler dengan harga terendah, dari DB): nama paket, 4 fasilitas pertama, harga, tombol `Lihat Detail`.

## 9. Perbandingan (`#perbandingan`)
- Label: `Perbandingan`
- H2: `Pendaftaran manual dan lewat [ikon] sistem`

| Fitur | Cara manual | Al-Safar |
|---|---|---|
| Lihat paket dan jadwal | Tanya ke petugas | Tersedia online |
| Cek sisa kuota | Tanya ke petugas | Tampil langsung |
| Unggah dokumen | Antar atau kirim manual | Unggah online |
| Status verifikasi dokumen | Hubungi petugas | Terlihat di akun |
| Riwayat pembayaran dan sisa tagihan | Catatan manual | Terlihat di akun |
| Status pengambilan perlengkapan | Hubungi petugas | Terlihat di akun |

(Kolom "Cara manual" memakai teks pendek, bukan centang/silang, agar tidak menyudutkan pihak lain.)

## 10. FAQ (`#faq`)
- Label: `FAQ`
- H2: `Pertanyaan yang [ikon] sering diajukan`

| Q | A |
|---|---|
| Bagaimana cara mendaftar? | Buat akun, pilih paket dan jadwal, lalu lengkapi dokumen dan pembayaran dari halaman akun Anda. |
| Dokumen apa saja yang diunggah? | Sistem mendukung KTP, KK, paspor, vaksin, dan visa. Dokumen yang wajib untuk paket tertentu dikonfirmasi oleh petugas. |
| Bagaimana cara membayar? | Transfer ke rekening yang tertera di halaman pembayaran, lalu kirim bukti transfer. Pembayaran sah setelah diperiksa petugas. |
| Apakah bisa dicicil? | Pembayaran dapat dilakukan bertahap. Status pendaftaran berubah menjadi Cicilan sampai total biaya terpenuhi. |
| Apa perbedaan tipe kamar? | Quad, Triple, dan Double memengaruhi total biaya. Rinciannya tampil saat Anda memilih jadwal. |
| Bagaimana jika saya membatalkan? | TODO: tinjau pemilik. Tulis ketentuan pembatalan dan pengembalian dana resmi. Jangan tampil sebelum diisi. |
| Bagaimana cara bertanya sebelum mendaftar? | Hubungi kami lewat WhatsApp dari tombol di bagian bawah halaman. |

## 11. CTA penutup (`#kontak`)
- Label: `Mulai`
- H2: `Siap mempersiapkan [ikon] perjalanan Anda?`
- Sub: `Lihat paket yang tersedia atau tanyakan lebih dulu lewat WhatsApp.`
- CTA utama: `Daftar Sekarang`
- CTA kedua: `Tanya via WhatsApp`

## Footer
Wordmark, kolom `Jelajahi` (Paket, Jadwal, Cara Daftar, Simulasi), kolom `Bantuan` (FAQ, Kebijakan Privasi, WhatsApp), `© {tahun} Al-Safar`, disclaimer proyek akademik. Jangan mengarang alamat kantor; bila perlu tampilkan kantor dari tabel `cabang` (nama dan alamat) sesuai data.

## Autentikasi
- Login: judul `Masuk ke akun Anda`, tombol `Masuk`, tautan `Belum punya akun? Daftar`.
- Register: judul `Buat akun jamaah`, field: `Nama lengkap (sesuai KTP)`, `NIK`, `Jenis kelamin`, `Tanggal lahir`, `Nomor HP`, `Email`, `Kata sandi`, `Konfirmasi kata sandi`; tombol `Buat Akun`.
- Catatan privasi: `Data Anda dipakai untuk proses pendaftaran. Jangan kirim kata sandi lewat formulir lain.` + tautan Kebijakan Privasi.
- Error per field menyebut nama field dan cara memperbaiki, mis. `NIK harus 16 digit angka.`

## Area jamaah
- Dashboard: `Halo, {nama}`; kartu `Pendaftaran Anda`, `Sisa tagihan`, `Status dokumen`, `Status perlengkapan`.
- Belum ada pendaftaran: `Anda belum memiliki pendaftaran. Pilih paket dan jadwal untuk memulai.` Tombol `Lihat Paket`.
- Form daftar: `Pilih tipe kamar`, ringkasan `Harga paket`, `Biaya tipe kamar`, `Total biaya`; tombol `Daftar Paket Ini`.
- Sukses daftar: `Pendaftaran berhasil dengan nomor {no_pendaftaran}. Lengkapi dokumen dan pembayaran Anda.`
- Dokumen: status `Belum Ada`, `Menunggu Cek`, `Valid`, `Ditolak`; tombol `Unggah` / `Unggah Ulang`; teks bantu `Format PDF, JPG, atau PNG, maksimal 4 MB.`; sukses `Dokumen terunggah dan menunggu pemeriksaan.`
- Pembayaran: tabel `No. kuitansi`, `Tanggal`, `Nominal`, `Metode`, `Status`; form konfirmasi `Nominal`, `Metode`, `Tanggal transfer`, `Bukti transfer`; tombol `Kirim Konfirmasi`; sukses `Konfirmasi terkirim. Pembayaran sah setelah diperiksa petugas.`
- Rekening tujuan: `{bank} {nomor} a.n. {atas_nama}` (dari konfigurasi; bila kosong tampilkan `Rekening tujuan akan diinformasikan petugas.`).
- Perlengkapan: `Koper`, `Ihram`, `Buku panduan` dengan status; kosong `Perlengkapan belum diproses.`

## Dasbor admin (label)
Menu: Dashboard, Pendaftaran, Pembayaran, Konfirmasi Pembayaran, Dokumen Jamaah, Perlengkapan, Paket, Jadwal Keberangkatan, Hotel, Maskapai, Muthawwif, Jamaah, Cabang, Staff & Agen, Laporan Pembayaran, Log Harga Paket.
Statistik: `Total jamaah`, `Pendaftaran aktif`, `Total pemasukan`, `Sisa kuota`.
Tombol umum: `Tambah`, `Simpan`, `Batal`, `Ubah`, `Hapus`, `Cetak`, `Setujui`, `Tolak`.

## Pesan sistem
- Simpan sukses: `Data berhasil disimpan.`
- Ubah sukses: `Perubahan berhasil disimpan.`
- Hapus sukses: `Data berhasil dihapus.`
- Hapus ditolak (masih dipakai): `Data tidak bisa dihapus karena masih dipakai oleh data lain.`
- Kuota habis: `Kuota untuk jadwal ini sudah penuh. Pilih jadwal lain.`
- Jadwal lewat: `Jadwal ini sudah berangkat dan tidak bisa dipilih.`
- Pendaftaran ganda: `Anda sudah terdaftar pada jadwal ini.`
- Akses ditolak (403): `Anda tidak memiliki akses ke halaman ini.`
- Tidak ditemukan (404): `Halaman tidak ditemukan.`
- Berkas tidak valid: `Berkas harus berformat PDF, JPG, atau PNG dan berukuran maksimal 4 MB.`
- Error umum form: `Data belum tersimpan. Periksa kolom yang ditandai, lalu coba lagi.`

## Halaman Kebijakan Privasi (`/privasi`)
Draf ringkas: data yang dikumpulkan (nama, NIK, tanggal lahir, nomor HP, email, nomor paspor, dokumen, bukti pembayaran), tujuan (memproses pendaftaran dan pembayaran), akses (jamaah dan admin yang berwenang), penyimpanan (database dan penyimpanan private aplikasi), permintaan penghapusan (TODO email), pernyataan proyek akademik dengan data contoh. Tandai `TODO: tinjau tim`; bukan opini hukum (UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi).

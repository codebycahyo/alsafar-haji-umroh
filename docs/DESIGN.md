# DESIGN.md — Arah Visual: SaaS-Modern Bersih (Referensi "Apptics")

> Jika ada konflik dengan `CONTENT.md` soal tampilan, `DESIGN.md` yang menang.

## 1. Arah
Referensi: landing page "Apptics" (gambar terlampir di proyek). Ciri khasnya: navbar pill melayang, hero gradient pastel dengan kartu UI mengambang, heading besar rapat dengan satu frasa berwarna biru disertai badge ikon, bento grid berisi mini-UI, kartu abu terang berradius besar, tombol pill gelap, banner biru solid, tabel perbandingan dengan kolom biru, FAQ dua kolom, footer dengan wordmark raksasa pudar.

Diterjemahkan ke tema Haji & Umroh: tenang, bersih, tepercaya, tidak ramai. Mini-UI di dalam kartu memakai **data nyata dari database** (paket, jadwal, kuota, status dokumen, pembayaran). Tujuan bisnis tetap: pengunjung paham, percaya, lalu mendaftar.

## 2. Token

### Warna
| Token | Hex | Peran |
|---|---|---|
| `--bg` | `#F4F4F6` | Latar halaman |
| `--surface` | `#FFFFFF` | Kartu utama, navbar |
| `--surface-2` | `#F7F7F9` | Kartu bento abu terang |
| `--border` | `#EAEAF0` | Border 1px kartu dan input |
| `--ink` | `#151518` | Heading, tombol pill gelap |
| `--muted` | `#6B6B76` | Teks sekunder (kontras 4,7:1 di atas `--bg`) |
| `--blue-600` | `#2563EB` | Tombol/tautan biru, latar teks putih (kontras 5,2:1) |
| `--blue-500` | `#2F6BFF` | Aksen grafis, garis vertikal hero, awal gradient |
| `--blue-400` | `#5B8DFF` | Akhir gradient, ilustrasi |
| `--blue-50` | `#EEF3FF` | Latar chip/tint biru |
| `--lavender` | `#E9E4FF` | Gradient hero |
| `--sky` | `#DCE9FF` | Gradient hero |
| `--blush` | `#FBE3F1` | Gradient hero (opasitas rendah) |

Status (dipakai di chip, lihat bagian 6):
`--ok` teks `#15803D` / latar `#E8F7EE`, `--warn` teks `#B45309` / latar `#FEF3E2`, `--bad` teks `#B91C1C` / latar `#FDECEC`, `--info` teks `#1D4ED8` / latar `#EEF3FF`, `--neutral` teks `#4B4B55` / latar `#EEEEF2`.

Aturan:
- Teks putih hanya di atas `--blue-600`, `--ink`, atau banner biru gelap. Jangan teks putih kecil di atas `--blue-500`/`--blue-400` (kontras kurang dari 4,5:1).
- Gradient hanya untuk hero, kartu bergradient di bento, dan ilustrasi mini-UI. Tidak ada blob/mesh gradient liar di section lain.
- Definisikan semua token sebagai CSS variables di `resources/css/app.css` dan petakan ke `tailwind.config.js`. Jangan hardcode hex di Blade.

### Tipografi
- Font: **Plus Jakarta Sans**, weight 400/500/600/700 saja.
- Heading: weight 600-700, `letter-spacing: -0.03em`, line-height 1.05-1.15.
- Skala: H1 `clamp(2.5rem, 6vw, 4.5rem)`, H2 `clamp(1.75rem, 3.5vw, 2.75rem)`, H3 1.25rem, body 1rem (line-height 1.6), kecil 0.875rem.
- Heading section **rata tengah** (sesuai referensi), subjudul abu maks. 60 karakter per baris. Konten kartu rata kiri.
- Satu frasa di heading boleh diberi warna `--blue-600` dengan badge ikon inline (lihat 3.3). Maksimum satu per heading.

### Radius
Navbar, tombol, label pill: `9999px`. Kartu bento dan banner: `24px`. Kartu mini-UI di dalam bento: `14px`. Input: `12px`. Elemen kecil di mini-UI: `8px`.

### Bayangan dan border
Kartu: border 1px `--border` + bayangan sangat halus `0 1px 2px rgba(16,24,40,.04), 0 8px 24px rgba(16,24,40,.04)`. Navbar melayang: bayangan sedikit lebih jelas `0 8px 30px rgba(16,24,40,.08)`. Kartu mengambang di hero: `0 12px 32px rgba(37,99,235,.10)`.

## 3. Elemen khas (wajib ada, mengikuti gambar)

### 3.1 Navbar pill melayang
Jarak 16px dari atas, lebar maks. 960px, latar putih 80% + `backdrop-blur`, border tipis. Isi: wordmark | Beranda, Paket, Jadwal, Cara Daftar, Simulasi, FAQ | tombol pill gelap "Daftar Sekarang". Tautan aktif ditandai titik kecil di bawahnya. Mobile: pill ringkas (wordmark + tombol menu) membuka panel penuh sederhana.

### 3.2 Label pill di atas heading
Pill kecil putih, border tipis, teks `--muted` 12px, sentence case (contoh: "Paket", "Jadwal", "FAQ"). Tidak ALL CAPS.

### 3.3 Heading dengan badge ikon inline
Contoh: `Persiapkan [ikon] perjalanan ke Tanah Suci dengan lebih tertata`. Badge = kotak membulat 12px berisi ikon putih di atas `--blue-500`, tinggi sama dengan x-height heading, ditempatkan di tengah kalimat. Frasa sesudahnya berwarna `--blue-600`.

### 3.4 Hero
Latar gradient pastel lembut (`--lavender`, `--sky`, sedikit `--blush`) memudar ke `--bg`. Di bawah CTA: panggung dekoratif berisi beberapa **kartu UI mengambang** miring ringan dan satu **garis vertikal biru** dengan titik ber-ikon sebagai poros (meniru gambar).
Isi kartu mengambang (data nyata, diambil dari DB):
- "Jadwal berikutnya: {kode_kloter} · {tgl_berangkat}"
- "Sisa kuota {kuota_tersedia} dari {kuota_total}"
- "Dokumen: Paspor Valid"
- "Pembayaran: Sah"
Kartu hanya ilustrasi alur; beri teks kecil "Ilustrasi alur pendaftaran" di bawahnya.

### 3.5 Bento grid
Kartu `--surface-2` (atau putih) radius 24px; setiap sel berisi **mini-UI** yang relevan, judul tebal, deskripsi abu 1-2 baris. Ukuran sel berbeda sesuai hierarki.

Fitur (3 sel sama tinggi, boleh identik karena sejajar):
```
┌────────────────┬────────────────┬────────────────┐
│ Paket & Jadwal │ Daftar Online  │ Pantau         │
│ (daftar mini   │ (form mini     │ Pembayaran     │
│  3 baris paket)│  pilih kamar)  │ (grafik garis) │
└────────────────┴────────────────┴────────────────┘
```
Keunggulan (6 sel, ukuran campuran, meniru "Built to Help You Grow"):
```
┌──────────┬──────────┬──────────┐
│ Kuota    │ Dokumen  │ Kuitansi │
│ langsung │ terpantau│ & riwayat│
│ (tinggi) │ (bar     │ (tinggi, │
│          │ live)    │ gradient)│
├──────────┼──────────┤          │
│ Hotel &  │ Muthaw-  │          │
│ maskapai │ if       │          │
│ (lebar)  │ pendamping│         │
└──────────┴──────────┴──────────┘
```
Satu sel bergradient biru-ungu dengan tombol pill gelap (CTA), sebagai pengganti "Enhance Profits".

### 3.6 Langkah bernomor
4 kartu horizontal: panel kiri teks (badge biru "Langkah 1"), panel kanan mini-ilustrasi; angka besar `01`-`04` sangat pudar (opasitas 8%) di sudut. Penomoran sah karena ini urutan nyata.

### 3.7 Simulasi cicilan (pengganti ROI calculator)
Kartu lebar putih: kolom kiri input (pilih paket, tipe kamar, lama cicilan 3/6/12 bulan, slider), kolom kanan hasil (total biaya, cicilan per bulan, indikator setengah lingkaran). Catatan kecil "Estimasi pembagian sederhana, bukan penawaran resmi."

### 3.8 Banner biru "Harga transparan"
Blok `--blue-600` radius 24px, teks putih kiri (judul + paragraf), kartu putih kanan berisi paket unggulan dari DB (nama, 4 fasilitas pertama dengan centang, harga besar, tombol pill gelap "Lihat Detail"). **Tanpa testimoni** (tidak ada di data).

### 3.9 Tabel perbandingan
"Pendaftaran manual vs lewat sistem". Kolom "Cara manual" abu, kolom "Al-Safar" biru dengan centang putih. Baris hanya fitur nyata (lihat `CONTENT.md`).

### 3.10 FAQ
Dua kolom, setiap item pill/kartu putih tipis dengan ikon plus yang berputar menjadi minus saat dibuka. Aksesibel (`aria-expanded`, `aria-controls`).

### 3.11 CTA penutup dan footer
Heading tengah dengan badge ikon + tombol pill gelap. Footer putih: wordmark, kolom tautan (Jelajahi, Bantuan), ikon sosmed hanya bila akun nyata ada, lalu **wordmark raksasa abu sangat pudar terpotong** di bagian bawah. Baris legal kecil berisi disclaimer proyek akademik.

## 4. Citra dan ikonografi
- Ikon SVG gaya Lucide, stroke 1.5px, hanya bila menambah makna.
- Ornamen: pola geometris Islami garis tipis (`opacity ≤ 6%`) sebagai tekstur latar hero/footer, dan siluet kubah/menara/Ka'bah sederhana sebagai ikon.
- **Dilarang**: foto wajah/orang, stok foto, gambar realistis Masjidil Haram/Masjid Nabawi hasil AI, logo instansi, robot AI.
- Gambar paket/hotel yang diunggah admin tampil bila ada; bila kosong, tampilkan placeholder gradient + ikon (jangan gambar karangan).

## 5. Layout
Grid 12 kolom, container 1200px, padding section 96px desktop / 64px mobile. Urutan section mengikuti `PRD.md` bagian 5. Ritme: hero gradient → terang → terang → banner biru → terang → footer.

Hero (desktop):
```
      ( Al-Safar   Beranda Paket Jadwal Cara Daftar Simulasi FAQ  [Daftar Sekarang] )

                         ( Umrah dan Haji )
           Persiapkan [ikon] perjalanan ke Tanah Suci
                     dengan lebih tertata.
         Lihat paket dan jadwal, daftar online, unggah dokumen,
              dan pantau pembayaran dalam satu tempat.
                     [ Lihat Paket ]  Cara Daftar

      [kartu jadwal]     |  [badge kuota]       [kartu dokumen]
           [kartu pembayaran]   (garis vertikal biru)
```
Mobile: teks dulu, kartu mengambang dikecilkan dan disusun vertikal.

## 6. Komponen

**Tombol primer gelap:** pill, latar `--ink`, teks putih, tinggi 48px, ikon kecil opsional (sparkle/panah) di kanan. Hover: latar `#000` + tekanan 1px. Focus-visible: ring 3px `--blue-500` offset 2px.
**Tombol biru:** pill `--blue-600`, teks putih (dipakai di dalam banner dan aksi utama form).
**Tombol sekunder:** pill outline `--ink`, hover isi `--ink`.
**Input:** tinggi 48px, radius 12px, border `--border`, label selalu terlihat, error teks `--bad` + ikon, bukan hanya warna.
**Badge status (chip pill):**

| Nilai | Warna |
|---|---|
| Lunas, Sah, Valid, Sudah Diambil, Disetujui | ok |
| Cicilan, Menunggu Cek, Menunggu, Menunggu DP | warn |
| Batal, Ditolak | bad |
| Belum Ada, Belum Diambil | neutral |

**Kartu jadwal:** kode kloter, tanggal, maskapai, hotel Makkah/Madinah, progress bar kuota (`kuota_total − kuota_tersedia` terisi).
**Tabel admin:** header sticky, baris hover `--surface-2`, aksi ikon (lihat/ubah/hapus) dengan label `aria-label`.
**Modal hapus:** judul jelas, sebut nama data, tombol "Batal" dan "Hapus" (merah).
**Empty state:** ilustrasi mini + satu kalimat + tombol tindakan.

## 7. Dasbor admin
Konsisten dengan token yang sama.
```
┌────────────┬────────────────────────────────────────────┐
│ Sidebar    │ Topbar: judul halaman · pencarian · profil │
│ putih,     ├────────────────────────────────────────────┤
│ radius 24  │ [Stat] [Stat] [Stat] [Stat]                │
│ menu:      │ [Grafik pemasukan/bulan]  [Donat status]   │
│ Dashboard  │ [Pendaftaran terbaru]  [Dokumen menunggu]  │
│ Data induk │                                            │
│ Transaksi  │                                            │
│ Laporan    │                                            │
└────────────┴────────────────────────────────────────────┘
```
Kelompok menu: **Operasional** (Pendaftaran, Pembayaran, Konfirmasi, Dokumen, Perlengkapan), **Data induk** (Paket, Jadwal, Hotel, Maskapai, Muthawwif, Jamaah, Cabang, Staff), **Laporan** (Pembayaran, Log Harga Paket). Grafik: Chart.js dengan warna `--blue-500` dan `--blue-400`, label dan angka terbaca (tanpa hanya mengandalkan warna). Sidebar menjadi drawer di mobile.

## 8. Area jamaah
Layout publik yang lebih sederhana: navbar pill + konten dalam kartu. Dashboard jamaah berisi stepper status (Daftar → Dokumen → Pembayaran → Perlengkapan), kartu sisa tagihan, daftar dokumen dengan chip status dan tombol unggah.

## 9. Motion
- Otomatis: urutan masuk hero saat dimuat (judul lalu kartu mengambang), maks. 600ms; kartu hero mengambang pelan (translateY ±6px, 6 detik) **hanya** di hero.
- Reveal saat scroll: satu pola seragam (fade + naik 12px, 400ms) untuk section publik.
- Dipicu pengguna: hover kartu (naik 2px), hover tombol, buka/tutup FAQ dan menu, pergantian simulasi.
- Easing `cubic-bezier(.2,.7,.2,1)`, durasi 200-400ms.
- Hormati `prefers-reduced-motion`: matikan reveal, pelampung hero, dan transisi non-esensial.
- Tidak ada parallax, video, atau animasi berat.

## 10. Copy
Kalimat pendek, kata kerja aktif, sentence case. Hindari em dash di teks UI; pakai koma atau titik. Hindari klise ("terbaik", "terpercaya", "nomor satu", "revolusioner"). Tombol menyebut hasil ("Lihat Paket", "Daftar Sekarang", "Unggah Dokumen"). Pesan error menyebut kolom dan cara memperbaiki. Semua teks bersumber dari `CONTENT.md`.

## 11. Kualitas dasar (tidak boleh dikorbankan demi gaya)
Kontras WCAG 2.2 AA, focus terlihat, navigasi keyboard, responsif 375/768/1280, CLS ≤ 0,1, tanpa horizontal overflow, target sentuh ≥ 44px, mockup dibuat dengan HTML/CSS/SVG (bukan gambar berat), gambar `loading="lazy"`.

## 12. Proses wajib bagi agent sebelum coding
1. Tulis rencana desain singkat (token, font, wireframe ASCII hero dan bento) dan bandingkan dengan gambar referensi: apa yang sudah sama, apa yang sengaja berbeda (tema, data nyata).
2. Bangun komponen dasar (`x-card`, `x-button`, `x-badge-status`) sebelum section.
3. Setelah tiap section: screenshot 375/1280 dan kritik "apa satu hiasan yang bisa dibuang?".

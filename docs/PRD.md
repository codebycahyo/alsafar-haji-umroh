# PRD — Web Travel Haji & Umroh "Al-Safar"

## 1. Ringkasan
Aplikasi web untuk travel Haji & Umroh: calon jamaah dapat melihat paket dan jadwal, mendaftar online, mengunggah dokumen, dan memantau pembayaran. Admin mengelola seluruh data operasional lewat dasbor.

Bukan marketplace, bukan payment gateway, bukan aplikasi mobile.

**Tujuan pengguna:** paham paket dan jadwal → merasa proses pendaftaran jelas → mendaftar → melengkapi dokumen → memantau pembayaran sampai berangkat.

**Konversi utama:** pendaftaran paket oleh jamaah. **Sekunder:** klik WhatsApp untuk bertanya.

## 2. Ketentuan tugas (sumber: dosen)
| Ketentuan | Pemenuhan di proyek |
|---|---|
| Framework Laravel | Laravel 11 |
| CRUD termasuk file upload | CRUD 12 entitas; upload di paket, hotel, jamaah (foto), dokumen jamaah, bukti pembayaran |
| Tampilan user + dasbor admin | Bagian publik/jamaah dan `/admin` |
| Kelompok 3-5 mahasiswa | Pembagian peran di `TASKS.md` |
| Presentasi 4 pertemuan terakhir sebelum UAS | Skenario demo di `QA_CHECKLIST.md` |
| Submit nama kelompok, anggota, tema via Google Spreadsheet (Waskita LMS) | Checklist serah terima |

## 3. Pengguna
| Peran | Kebutuhan | Akses |
|---|---|---|
| Pengunjung | Lihat paket, jadwal, simulasi cicilan, FAQ | Publik |
| Jamaah (login) | Daftar paket, unggah dokumen, lihat pembayaran dan perlengkapan | `/akun/*` |
| Admin | Kelola semua data, verifikasi, laporan | `/admin/*` |

## 4. Alur utama (end-to-end)
1. Pengunjung membuka paket → daftar akun (membuat `users` + `jamaah`).
2. Jamaah memilih jadwal dan tipe kamar → pendaftaran dibuat (kuota berkurang, total biaya dihitung).
3. Jamaah mengunggah dokumen (status "Menunggu Cek") dan mengirim konfirmasi pembayaran dengan bukti transfer.
4. Admin memverifikasi dokumen (Valid/Ditolak) dan menyetujui konfirmasi pembayaran (membuat catatan `pembayaran` Sah + kuitansi).
5. Status pendaftaran berubah otomatis: Menunggu DP → Cicilan → Lunas.
6. Admin mencatat pengambilan perlengkapan; jamaah memantau statusnya.

## 5. Struktur halaman publik (single landing + halaman pendukung)
| # | Section | ID |
|---|---|---|
| 1 | Hero | `#beranda` |
| 2 | Layanan (bento 3 kartu) | `#layanan` |
| 3 | Keunggulan (bento 6 sel) | `#keunggulan` |
| 4 | Paket pilihan (dari DB) | `#paket` |
| 5 | Jadwal keberangkatan terdekat (dari DB) | `#jadwal` |
| 6 | Langkah daftar (4 langkah) | `#langkah` |
| 7 | Simulasi cicilan | `#simulasi` |
| 8 | Banner harga transparan | `#harga` |
| 9 | Perbandingan manual vs sistem | `#perbandingan` |
| 10 | FAQ | `#faq` |
| 11 | CTA penutup + footer | `#kontak` |

Halaman lain: `/paket`, `/paket/{kode}`, `/jadwal`, `/privasi`, `/login`, `/register`.

## 6. Fitur dan prioritas
| Fitur | Prioritas |
|---|---|
| Landing page gaya referensi (11 section) | Wajib |
| Daftar paket + filter jenis + pencarian, detail paket | Wajib |
| Daftar jadwal (hanya yang belum berangkat) + sisa kuota | Wajib |
| Register/login jamaah (Breeze) | Wajib |
| Pendaftaran paket oleh jamaah (kuota + biaya otomatis) | Wajib |
| Unggah dokumen jamaah + status verifikasi | Wajib |
| Konfirmasi pembayaran + bukti transfer | Wajib |
| Dasbor admin: statistik + grafik | Wajib |
| CRUD admin 12 entitas | Wajib |
| Verifikasi dokumen, persetujuan pembayaran | Wajib |
| Kuitansi cetak (print CSS) | Wajib |
| Log perubahan harga paket (otomatis, read-only) | Wajib |
| Laporan pembayaran per periode + cetak | Disarankan |
| Simulasi cicilan interaktif | Disarankan |
| Tombol WhatsApp dengan pesan terisi | Disarankan |
| Ekspor CSV laporan | Opsional |

## 7. Di luar scope (JANGAN dibangun)
Payment gateway / virtual account otomatis, notifikasi email/WhatsApp otomatis, aplikasi mobile, multi-bahasa, chat/live support, blog/artikel, sistem poin yang menerapkan aturan perolehan/klaim, e-visa atau integrasi Siskohat, manajemen role bertingkat (selain admin/jamaah), API publik, review/rating.

## 8. Aturan konten dan harga
Harga paket **ditampilkan** karena berasal dari database. Tidak ada klaim yang tidak bisa diverifikasi (lihat `CLAUDE.md` aturan 5). Simulasi cicilan adalah **estimasi pembagian sederhana**, bukan penawaran resmi.

## 9. Metrik kualitas
- Alur end-to-end (bagian 4) berjalan tanpa error.
- Tidak ada akses lintas jamaah (uji otorisasi).
- WCAG 2.2 AA untuk kontras dan fokus keyboard.
- Tidak ada horizontal overflow di 375px.
- Halaman daftar admin memuat < 1 detik di data contoh (tanpa N+1).

## 10. Kriteria selesai
Lihat `docs/QA_CHECKLIST.md`.

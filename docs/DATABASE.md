# DATABASE.md — Kamus Data, Migration Tambahan, dan Aturan Bisnis

> Sumber kebenaran struktur: `database/sql/db_haji_umroh.sql` (phpMyAdmin 5.2.1, MariaDB 10.4). Dokumen ini merangkum isinya dan mendefinisikan tambahan yang diizinkan.

## 1. Relasi

```
cabang 1──* staff_agen
staff_agen 1──* pendaftaran
staff_agen 1──* pembayaran
paket 1──* jadwal_keberangkatan
maskapai 1──* jadwal_keberangkatan
muthawwif 1──* jadwal_keberangkatan
hotel 1──* jadwal_keberangkatan (id_hotel_makkah)
hotel 1──* jadwal_keberangkatan (id_hotel_madinah)
jadwal_keberangkatan 1──* pendaftaran
jamaah 1──* pendaftaran
jamaah 1──* dokumen_jamaah        (ON DELETE CASCADE)
pendaftaran 1──* pembayaran
pendaftaran 1──* perlengkapan_jamaah (ON DELETE CASCADE)
log_perubahan_paket                (mandiri, kode_paket sebagai referensi teks)
```
FK lain tanpa `ON DELETE`: menghapus induk yang masih dipakai **ditolak** database. Aplikasi wajib menangkap `QueryException` (kode 23000) dan menampilkan pesan ramah.

## 2. Kamus data (tabel lama, jangan diubah)

| Tabel | PK | Kolom penting |
|---|---|---|
| `cabang` | `id_cabang` int AI | kode_cabang (unik), nama_cabang, kota, alamat |
| `staff_agen` | `id_staff` int AI | id_cabang, nama_staff, jabatan `CS/Admin/Marketing/Agen`, email, no_hp |
| `maskapai` | `id_maskapai` int AI | kode_iata char(2), nama_maskapai |
| `muthawwif` | `id_muthawwif` int AI | nama_muthawwif, bahasa, no_hp |
| `hotel` | `id_hotel` int AI | nama_hotel, kota `Makkah/Madinah`, bintang, jarak_masjid (meter) |
| `paket` | `id_paket` int AI | kode_paket, nama_paket, jenis_paket `Umrah Reguler/Umrah Plus/Haji Khusus/Haji Reguler`, harga_paket, estimasi_biaya, durasi_hari, fasilitas (teks, dipisah koma) |
| `jadwal_keberangkatan` | `id_jadwal` int AI | kode_kloter, id_paket, id_maskapai, id_muthawwif, id_hotel_makkah, id_hotel_madinah, tgl_berangkat, kuota_total, kuota_tersedia |
| `jamaah` | `id_jamaah` **varchar(10)** `JMH0001` | nik char(16), no_paspor (null), nama_lengkap, jenis_kelamin `L/P`, tgl_lahir, status_pernikahan, status_keluarga, no_hp, poin_loyalitas |
| `dokumen_jamaah` | `id_dokumen` int AI | id_jamaah, jenis_dokumen `KTP/KK/Paspor/Vaksin/Visa`, status_verifikasi `Belum Ada/Menunggu Cek/Valid/Ditolak`; unik (id_jamaah, jenis_dokumen) |
| `pendaftaran` | `no_pendaftaran` **varchar(20)** `REG-2026-001` | id_jamaah, id_jadwal, id_staff, tgl_daftar, sumber_lead, tipe_kamar `Quad/Triple/Double`, total_biaya, status_pendaftaran `Menunggu DP/Cicilan/Lunas/Batal`, poin_diklaim |
| `pembayaran` | `id_pembayaran` int AI | no_pendaftaran, id_staff, no_kuitansi `KWT-2026-001`, tgl_bayar (datetime), nominal_bayar, metode `Transfer Bank/Virtual Account/Tunai/Kartu Debit`, status_pembayaran `Sah/Batal` |
| `perlengkapan_jamaah` | `id_perlengkapan` int AI | no_pendaftaran, status_koper/ihram/buku `Belum Diambil/Sudah Diambil`, tgl_ambil |
| `log_perubahan_paket` | `id_log` int AI | kode_paket, harga_lama, harga_baru, waktu_ubah, keterangan (kosong di data contoh) |

`sumber_lead` pada `pendaftaran`: `Marketing/Walk-in/CS/Agen/Cabang` (default `Walk-in/CS`).
Tabel lama **tidak punya** `created_at/updated_at`.

## 3. Snapshot data contoh
cabang 3, staff 5, maskapai 3, muthawwif 3, hotel 4, paket 5, jadwal 5, jamaah 14, dokumen 10, pendaftaran 10, pembayaran 12, perlengkapan 7, log 0.

Catatan data:
- Jadwal `KLT-2026-01` (15 Okt 2026), `KLT-2026-02` (10 Nov 2026), `KLT-2026-03` (5 Des 2026) **sudah lewat** per 15 Des 2026. Hanya `KLT-2027-01` dan `KLT-2027-02` yang akan datang.
- `JMH0013` dan `JMH0014` belum punya `no_paspor`.
- `JMH0007` punya dua pendaftaran di jadwal 1: `REG-2026-007` (Batal) dan `REG-2026-008` (Lunas).

## 4. Migration tambahan (SATU-SATUNYA perubahan skema yang diizinkan)

Gunakan `Schema::table` / `Schema::create`. Tipe FK harus **sama persis** dengan induk: `int(11)` bertanda → `$table->integer(...)`, bukan `unsignedBigInteger`; `varchar(10)` → `string('id_jamaah', 10)`. Jika pembuatan FK gagal karena collation berbeda, set `->collation()` yang sama dengan kolom induk atau lewati FK database dan jaga relasi di aplikasi.

| # | Perubahan | Detail |
|---|---|---|
| 1 | Tabel `users` | id, name, email (unik), email_verified_at null, password, `role` enum(`admin`,`jamaah`) default `jamaah`, `id_jamaah` varchar(10) null unik → `jamaah` (SET NULL), `id_staff` int null → `staff_agen` (SET NULL), remember_token, timestamps |
| 2 | `dokumen_jamaah` | + `file_path` string null, `catatan_verifikasi` string null, `diunggah_at` datetime null |
| 3 | `paket` | + `gambar` string null |
| 4 | `hotel` | + `foto` string null |
| 5 | `jamaah` | + `foto` string null |
| 6 | `pembayaran` | + `bukti_bayar` string null |
| 7 | Tabel `konfirmasi_pembayaran` | id, `no_pendaftaran` varchar(20) → `pendaftaran`, nominal decimal(12,2), metode enum (4 nilai sama dengan `pembayaran`), tgl_transfer date, bukti_path string, `status` enum(`Menunggu`,`Disetujui`,`Ditolak`) default `Menunggu`, catatan_admin null, `id_pembayaran` int null, timestamps |
| 8 | Enum `sumber_lead` | tambah nilai `Website` via `DB::statement('ALTER TABLE pendaftaran MODIFY sumber_lead ENUM(...,\'Website\') NOT NULL DEFAULT \'Walk-in/CS\'')`. Nilai lama tetap |

Alasan #7: tabel `pembayaran` hanya mengenal `Sah/Batal`, sehingga unggahan jamaah yang belum diperiksa tidak boleh langsung masuk ke sana.
Alasan #8: kolom `id_staff` pada `pendaftaran` wajib diisi, dan pendaftaran online tidak dilayani staff tertentu.

Seeder (tidak mengubah data lama):
- `AdminSeeder`: `admin@alsafar.test` / `password` (role admin, `id_staff` = staff admin yang sudah ada, mis. id 4).
- `StaffOnlineSeeder`: staff "Pendaftaran Online" (id_cabang 1, jabatan `CS`, email placeholder, no_hp `-`) untuk pendaftaran yang dibuat jamaah.
- `DemoJamaahSeeder`: user jamaah demo terhubung ke `JMH0001`.
- Opsional: `JadwalDemoSeeder` menambah jadwal mendatang (jangan ubah jadwal lama).

## 5. Aturan bisnis (diimplementasikan di `app/Services`)

| Kode | Aturan |
|---|---|
| R1 | `total_biaya = harga_paket + biaya_kamar(tipe_kamar)`. Biaya kamar di `config/biaya.php`: Quad 0, Triple 2.000.000, Double 4.000.000 (pola dari data contoh, perlu konfirmasi pemilik). `total_biaya` disimpan sebagai snapshot dan **tidak dihitung ulang** jika harga paket berubah. |
| R2 | `no_pendaftaran = REG-{tahun}-{urut 3 digit}`: ambil urutan terbesar pada tahun itu + 1, di dalam transaksi dengan lock. |
| R3 | `no_kuitansi = KWT-{tahun}-{urut 3 digit}` dengan cara yang sama. |
| R4 | `kuota_tersedia = kuota_total − jumlah pendaftaran berstatus bukan Batal`. Sudah konsisten dengan data contoh. Kurangi 1 saat pendaftaran dibuat (`lockForUpdate`); tolak jika 0. Tambah 1 saat status menjadi Batal. Mengaktifkan kembali pendaftaran Batal wajib cek kuota. |
| R5 | Status otomatis dari total pembayaran **Sah**: 0 → `Menunggu DP`; > 0 dan < total_biaya → `Cicilan`; ≥ total_biaya → `Lunas`. Status `Batal` tidak ditimpa. Hitung ulang setiap pembayaran dibuat, diubah, atau dibatalkan. |
| R6 | Sisa tagihan = `total_biaya − total pembayaran Sah`. |
| R7 | Pendaftaran hanya boleh untuk jadwal dengan `tgl_berangkat > hari ini` dan `kuota_tersedia > 0`. Satu jamaah tidak boleh punya dua pendaftaran **non-Batal** pada jadwal yang sama. |
| R8 | Dokumen: tampilkan 5 jenis per jamaah; jenis tanpa record = `Belum Ada`. Unggah/unggah ulang → `updateOrCreate` + `Menunggu Cek` + hapus berkas lama. Admin menetapkan `Valid` atau `Ditolak` (+ `catatan_verifikasi`). |
| R9 | Konfirmasi pembayaran `Disetujui` → buat baris `pembayaran` (status `Sah`, `id_staff` = staff milik admin yang menyetujui, `no_kuitansi` otomatis, salin bukti ke `bukti_bayar`) lalu jalankan R5. `Ditolak` tidak membuat pembayaran. |
| R10 | Perlengkapan: buat dengan `firstOrCreate` saat status pertama kali `Cicilan`/`Lunas` atau lewat admin. Tanpa record tampil "Belum diproses". |
| R11 | `poin_loyalitas` hanya ditampilkan; admin dapat mengubah manual. Aturan perolehan/klaim di luar scope. |
| R12 | Observer `Paket`: saat `harga_paket` berubah, insert ke `log_perubahan_paket` (kode_paket, harga_lama, harga_baru, keterangan "Diubah melalui dasbor admin oleh {nama}"). |
| R13 | Pendaftaran online: `sumber_lead = 'Website'`, `id_staff` = staff "Pendaftaran Online". |
| R14 | Pembayaran tidak dihapus, hanya dibatalkan (`Batal`) agar riwayat kuitansi utuh. |

## 6. Model Eloquent

| Model | `$table` | `$primaryKey` | Catatan |
|---|---|---|---|
| Cabang | cabang | id_cabang | `$timestamps=false` |
| StaffAgen | staff_agen | id_staff | belongsTo Cabang |
| Maskapai | maskapai | id_maskapai | |
| Muthawwif | muthawwif | id_muthawwif | |
| Hotel | hotel | id_hotel | |
| Paket | paket | id_paket | `getRouteKeyName()` = `kode_paket`; Observer R12 |
| Jadwal | jadwal_keberangkatan | id_jadwal | relasi `paket`, `maskapai`, `muthawwif`, `hotelMakkah`, `hotelMadinah` |
| Jamaah | jamaah | id_jamaah | `incrementing=false`, `keyType=string` |
| DokumenJamaah | dokumen_jamaah | id_dokumen | |
| Pendaftaran | pendaftaran | no_pendaftaran | `incrementing=false`, `keyType=string`; hasMany Pembayaran |
| Pembayaran | pembayaran | id_pembayaran | |
| PerlengkapanJamaah | perlengkapan_jamaah | id_perlengkapan | |
| LogPerubahanPaket | log_perubahan_paket | id_log | read-only |
| KonfirmasiPembayaran | konfirmasi_pembayaran | id | memakai timestamps |
| User | users | id | role, relasi Jamaah/StaffAgen |

Gunakan `$fillable` eksplisit (tanpa `$guarded = []`) dan cast `tgl_*` ke date, nominal ke `decimal:2`.

## 7. Query dasbor admin
- Total jamaah: `count(jamaah)`.
- Pendaftaran aktif: status bukan `Batal`.
- Total pemasukan: `sum(nominal_bayar)` untuk `status_pembayaran = 'Sah'`.
- Pemasukan per bulan: group by `DATE_FORMAT(tgl_bayar,'%Y-%m')` (Sah saja).
- Distribusi status pendaftaran: group by `status_pendaftaran`.
- Sisa kuota: `sum(kuota_tersedia)` jadwal mendatang.
- Dokumen menunggu verifikasi: `status_verifikasi = 'Menunggu Cek'`.
- Konfirmasi pembayaran menunggu: `status = 'Menunggu'`.

## 8. Query uji integritas (dipakai di QA)
```sql
-- R4: harus 0 baris
SELECT j.id_jadwal FROM jadwal_keberangkatan j
LEFT JOIN pendaftaran p ON p.id_jadwal=j.id_jadwal AND p.status_pendaftaran<>'Batal'
GROUP BY j.id_jadwal, j.kuota_total, j.kuota_tersedia
HAVING j.kuota_total - COUNT(p.no_pendaftaran) <> j.kuota_tersedia;

-- R5: pendaftaran Lunas yang total bayarnya kurang, harus 0 baris
SELECT p.no_pendaftaran FROM pendaftaran p
LEFT JOIN pembayaran b ON b.no_pendaftaran=p.no_pendaftaran AND b.status_pembayaran='Sah'
WHERE p.status_pendaftaran='Lunas'
GROUP BY p.no_pendaftaran, p.total_biaya
HAVING COALESCE(SUM(b.nominal_bayar),0) < p.total_biaya;
```

## 9. Berkas upload

| Jenis | Disk | Folder | Aturan |
|---|---|---|---|
| Gambar paket, foto hotel | `public` | `paket/`, `hotel/` | jpg/png/webp, maks 2 MB |
| Foto jamaah | `local` (private) | `jamaah/foto/` | jpg/png/webp, maks 2 MB |
| Dokumen jamaah | `local` (private) | `dokumen/{id_jamaah}/` | pdf/jpg/png, maks 4 MB |
| Bukti transfer | `local` (private) | `bukti/{no_pendaftaran}/` | pdf/jpg/png, maks 4 MB |

Nama berkas diacak (`hashName()`), nama asli tidak dipakai. Berkas private disajikan lewat route ber-Policy (`response()->file()`), bukan URL langsung.

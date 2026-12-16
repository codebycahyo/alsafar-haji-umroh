<?php

if (! function_exists('rupiah')) {
    /**
     * Memformat angka ke mata uang Rupiah (contoh: Rp 29.500.000).
     */
    function rupiah(float|int|string|null $nominal): string
    {
        return 'Rp '.number_format((float) ($nominal ?? 0), 0, ',', '.');
    }
}

if (! function_exists('like_pattern')) {
    /**
     * Pola LIKE aman: karakter wildcard dari input pengguna di-escape.
     */
    function like_pattern(string $kataKunci): string
    {
        return '%'.addcslashes($kataKunci, '%_\\').'%';
    }
}

if (! function_exists('mask_tengah')) {
    /**
     * Menyamarkan bagian tengah data sensitif (NIK, paspor) untuk tabel daftar.
     */
    function mask_tengah(?string $nilai, int $awal = 4, int $akhir = 4): string
    {
        $nilai = (string) $nilai;
        $panjang = mb_strlen($nilai);

        if ($panjang === 0) {
            return '-';
        }

        if ($panjang <= $awal + $akhir) {
            return str_repeat('*', $panjang);
        }

        return mb_substr($nilai, 0, $awal).str_repeat('*', $panjang - $awal - $akhir).mb_substr($nilai, -$akhir);
    }
}

if (! function_exists('wa_is_configured')) {
    /**
     * Memeriksa apakah nomor WhatsApp resmi sudah diisi (bukan placeholder).
     */
    function wa_is_configured(): bool
    {
        $raw = trim((string) config('brand.wa_number', ''));
        if ($raw === '' || stripos($raw, 'X') !== false) {
            return false;
        }

        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        return strlen($digits) >= 9;
    }
}

if (! function_exists('wa_link')) {
    /**
     * Menghasilkan tautan WhatsApp dari config('brand.wa_number'), atau anchor #kontak jika masih placeholder.
     */
    function wa_link(string $pesan = ''): string
    {
        if (! wa_is_configured()) {
            return '#kontak';
        }

        $digits = preg_replace('/\D+/', '', (string) config('brand.wa_number')) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return $pesan !== ''
            ? 'https://wa.me/'.$digits.'?text='.rawurlencode($pesan)
            : 'https://wa.me/'.$digits;
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProyekPerpustakaanTest extends TestCase
{
    // 1. Positive Test: Halaman utama QA E-Perpustakaan dapat diakses normal
    public function test_halaman_utama_qa_perpustakaan_dapat_diakses(): void
    {
        $response = $this->get('/uji-proyek');
        $response->assertStatus(200);
        $response->assertSee('Panel Quality Assurance & Error Handling E-Perpustakaan');
        $response->assertSee('Pemrograman Web Lanjut dengan Laravel');
    }

    // 2. Positive Test: Perhitungan sisa stok dan denda keterlambatan akurat
    public function test_simulasi_pinjam_dan_perhitungan_denda_akurat(): void
    {
        $response = $this->get('/uji-proyek/pinjam/BK-001?hari=3');
        $response->assertStatus(200);
        $response->assertSee('4 Eksemplar');
        $response->assertSee('Rp 6.000');
    }

    // 3. Exception Test: Stok buku habis (0) & input hari negatif tertangkap try-catch tanpa crash
    public function test_error_handling_saat_stok_habis_dan_hari_negatif(): void
    {
        // Uji stok habis (BK-003)
        $resStok = $this->get('/uji-proyek/pinjam/BK-003');
        $resStok->assertStatus(200);
        $resStok->assertSee('sedang habis (0 eksemplar)');

        // Uji input hari negatif (BK-001 dengan hari=-2)
        $resNegatif = $this->get('/uji-proyek/pinjam/BK-001?hari=-2');
        $resNegatif->assertStatus(200);
        $resNegatif->assertSee('tidak valid (bernilai negatif');
    }

    // 4. Negative Test: Kode buku palsu mengembalikan HTTP 404 Not Found
    public function test_kode_buku_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/uji-proyek/pinjam/BK-999');
        $response->assertStatus(404);
    }
}
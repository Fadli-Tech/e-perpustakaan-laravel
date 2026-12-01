<?php

namespace Pertemuan16\Tugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusQaController extends Controller
{
    private $katalog_buku = [
        'BK-001' => [
            'judul' => 'Pemrograman Web Lanjut dengan Laravel',
            'penulis' => 'Septa, S.Kom., M.Kom.',
            'stok' => 5,
            'denda_per_hari' => 2000
        ],
        'BK-002' => [
            'judul' => 'Rekayasa Basis Data & SQL Modern',
            'penulis' => 'Dr. Budi Santoso, M.Kom.',
            'stok' => 2,
            'denda_per_hari' => 2000
        ],
        'BK-003' => [
            'judul' => 'Keamanan Jaringan & Sistem Informasi',
            'penulis' => 'Rina Wijaya, S.Kom., M.T.',
            'stok' => 0,
            'denda_per_hari' => 2000
        ],
    ];

    public function index()
    {
        return view('Pertemuan16.Tugas.proyek_index', [
            'daftar_buku' => $this->katalog_buku
        ]);
    }

    public function prosesPinjam(Request $request, $kode)
    {
        $kode_buku = strtoupper($kode);

        // 1. Validasi eksistensi data (Negative Case -> 404)
        if (!isset($this->katalog_buku[$kode_buku])) {
            Log::warning("Percobaan akses kode buku tidak terdaftar: {$kode_buku}");
            abort(404, "Buku dengan kode {$kode_buku} tidak ditemukan di katalog E-Perpustakaan.");
        }

        $buku = $this->katalog_buku[$kode_buku];
        $hari_terlambat = (int) $request->query('hari', 0);

        // 2. Fitur Debugging dd() via query string ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Inspeksi data buku dan parameter keterlambatan sebelum diproses',
                'kode_buku' => $kode_buku,
                'hari_terlambat' => $hari_terlambat,
                'data_buku' => $buku
            ]);
        }

        // 3. Blok Try-Catch Error Handling & Logging
        try {
            if ($buku['stok'] <= 0) {
                throw new \Exception("Stok buku '{$buku['judul']}' sedang habis (0 eksemplar). Peminjaman tidak dapat diproses.");
            }

            if ($hari_terlambat < 0) {
                throw new \Exception("Jumlah hari keterlambatan tidak valid (bernilai negatif: {$hari_terlambat} hari).");
            }

            // Perhitungan normal (Logical Error sudah dipastikan benar: stok dikurangi 1, denda dikali tarif harian)
            $sisa_stok = $buku['stok'] - 1;
            $total_denda = $hari_terlambat * $buku['denda_per_hari'];

            Log::info("Simulasi peminjaman berhasil untuk kode buku: {$kode_buku}", [
                'sisa_stok' => $sisa_stok,
                'total_denda' => $total_denda
            ]);

            return view('Pertemuan16.Tugas.proyek_hasil', [
                'kode' => $kode_buku,
                'buku' => $buku,
                'hari_terlambat' => $hari_terlambat,
                'sisa_stok' => $sisa_stok,
                'total_denda' => $total_denda,
                'pesan_error' => null
            ]);
        } catch (\Throwable $e) {
            Log::error("Gagal memproses peminjaman buku {$kode_buku}: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'baris' => $e->getLine()
            ]);

            return view('Pertemuan16.Tugas.proyek_hasil', [
                'kode' => $kode_buku,
                'buku' => $buku,
                'hari_terlambat' => $hari_terlambat,
                'sisa_stok' => $buku['stok'],
                'total_denda' => 0,
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}
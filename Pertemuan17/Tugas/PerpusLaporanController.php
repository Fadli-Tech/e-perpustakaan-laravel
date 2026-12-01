<?php

namespace Pertemuan17\Tugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Pertemuan15\Tugas\Buku;

class PerpusLaporanController extends Controller
{
    private function ambilDataBuku($status = 'Semua')
    {
        $sumber_data = 'Database MySQL (Tabel bukus)';$semua_buku = [];

        try {
            $koleksi_db = Buku::orderBy('id', 'asc')->get();

            foreach ($koleksi_db as $item) {$semua_buku[] = [
                    'kode_buku' => $item->kode_buku,
                    'judul_buku' => $item->judul_buku,
                    'penulis' => $item->penulis,
                    'stok' => (int) $item->stok,
                    'status' => ((int) $item->stok > 0) ? 'Tersedia' : 'Habis',
                ];
            }
        } catch (\Throwable $e) {$semua_buku = [];
        }

        // Fallback data simulasi jika tabel bukus di MySQL belum terisi
        if (count($semua_buku) === 0) {
            $sumber_data = 'Data Simulasi Default (Tabel bukus kosong)';$semua_buku = [
                [
                    'kode_buku' => 'BK-001',
                    'judul_buku' => 'Pemrograman Web Lanjut dengan Laravel',
                    'penulis' => 'Septa, S.Kom., M.Kom.',
                    'stok' => 12,
                    'status' => 'Tersedia',
                ],
                [
                    'kode_buku' => 'BK-002',
                    'judul_buku' => 'Rekayasa Basis Data & SQL Modern',
                    'penulis' => 'Dr. Budi Santoso, M.Kom.',
                    'stok' => 7,
                    'status' => 'Tersedia',
                ],
                [
                    'kode_buku' => 'BK-003',
                    'judul_buku' => 'Keamanan Jaringan & Kriptografi',
                    'penulis' => 'Rina Wijaya, S.Kom., M.T.',
                    'stok' => 0,
                    'status' => 'Habis',
                ],
                [
                    'kode_buku' => 'BK-004',
                    'judul_buku' => 'Pengembangan RESTful API Skala Enterprise',
                    'penulis' => 'Andi Prasetyo, S.Kom., M.Kom.',
                    'stok' => 5,
                    'status' => 'Tersedia',
                ],
                [
                    'kode_buku' => 'BK-005',
                    'judul_buku' => 'Pengujian Perangkat Lunak & Quality Assurance',
                    'penulis' => 'Septa, S.Kom., M.Kom.',
                    'stok' => 0,
                    'status' => 'Habis',
                ],
            ];
        }

        if ($status !== 'Semua') {
            $semua_buku = array_values(array_filter($semua_buku, function ($buku) use ($status) {
                return $buku['status'] ===$status;
            }));
        }

        return [
            'daftar_buku' => $semua_buku,
            'sumber_data' => $sumber_data,
        ];
    }

    private function hitungRekap($daftar_buku)
    {
        $total_eksemplar = 0;
        $jumlah_tersedia = 0;
        $jumlah_habis = 0;

        foreach ($daftar_buku as$buku) {
            $total_eksemplar +=$buku['stok'];
            if ($buku['status'] === 'Tersedia') {$jumlah_tersedia++;
            } else {
                $jumlah_habis++;
            }
        }

        return [
            'total_judul' => count($daftar_buku),
            'total_eksemplar' => $total_eksemplar,
            'jumlah_tersedia' => $jumlah_tersedia,
            'jumlah_habis' => $jumlah_habis,
        ];
    }

    // 1. Halaman Utama Laporan E-Perpustakaan (/perpus/laporan)
    public function index(Request $request)
    {
        $status =$request->query('status', 'Semua');
        $hasil =$this->ambilDataBuku($status);$rekap = $this->hitungRekap($hasil['daftar_buku']);

        return view('Pertemuan17.Tugas.perpus_laporan_index', [
            'daftar_buku' => $hasil['daftar_buku'],
            'sumber_data' => $hasil['sumber_data'],
            'status_aktif' => $status,
            'rekap' => $rekap,
        ]);
    }

    // 2. Export PDF Resmi via DomPDF (/perpus/laporan/pdf)
    public function exportPdf(Request $request)
    {
        $status =$request->query('status', 'Semua');
        $mode =$request->query('mode', 'download');
        $hasil =$this->ambilDataBuku($status);$rekap = $this->hitungRekap($hasil['daftar_buku']);

        $pdf = Pdf::loadView('Pertemuan17.Tugas.perpus_laporan_pdf', [
            'daftar_buku' => $hasil['daftar_buku'],
            'status_aktif' => $status,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Inventaris-Perpus-' .$status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel / CSV UTF-8 BOM (/perpus/laporan/excel)
    public function exportExcel(Request $request)
    {
        $status =$request->query('status', 'Semua');
        $hasil =$this->ambilDataBuku($status);$daftar_buku = $hasil['daftar_buku'];$rekap = $this->hitungRekap($daftar_buku);

        $nama_file = 'Laporan-Inventaris-Perpus-' .$status . '-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($daftar_buku, $rekap) {$handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel membaca kolom & karakter dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom (pemisah ';' untuk Excel Regional Indonesia)
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok (Eksemplar)', 'Status Ketersediaan'], ';');

            // Data Buku
            $no = 1;
            foreach ($daftar_buku as$buku) {
                fputcsv($handle, [
                    $no++,$buku['kode_buku'],
                    $buku['judul_buku'],$buku['penulis'],
                    $buku['stok'],$buku['status'],
                ], ';');
            }

            // Baris Kosong & Rekapitulasi Total
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL JUDUL BUKU',$rekap['total_judul'], 'Judul'], ';');
            fputcsv($handle, ['', '', '', 'TOTAL STOK EKSEMPLAR',$rekap['total_eksemplar'], 'Eksemplar'], ';');
            fputcsv($handle, ['', '', '', 'JUDUL TERSEDIA',$rekap['jumlah_tersedia'], 'Judul'], ';');
            fputcsv($handle, ['', '', '', 'JUDUL STOK HABIS',$rekap['jumlah_habis'], 'Judul'], ';');

            fclose($handle);
        }, $nama_file,$headers);
    }
}
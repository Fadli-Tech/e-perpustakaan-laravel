<?php

namespace Pertemuan13\Tugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Pertemuan13\Tugas\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $daftar_lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('Pertemuan13.Tugas.lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'daftar_lab' => $daftar_lab,
            'total_pc' => $total_pc,
            'filter_aktif' => 'Semua'
        ]);
    }

    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('Pertemuan13.Tugas.lab_detail', [
            'lab' => $lab
        ]);
    }

    public function statusLab($status = 'Tersedia')
    {
        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('Pertemuan13.Tugas.lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'daftar_lab' => $daftar_lab,
            'total_pc' => $total_pc,
            'filter_aktif' => $status
        ]);
    }
}
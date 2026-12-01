<?php

namespace Pertemuan13\Latihan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Pertemuan13\Latihan\MataKuliah;

class MataKuliahController extends Controller
{
    public function index()
    {
        $matkul = MataKuliah::semuaData();

        $total_sks = 0;
        foreach ($matkul as $item) {
            $total_sks += $item['sks'];
        }

        return view('Pertemuan13.Latihan.matakuliah_index', [
            'judul_halaman' => 'Katalog Mata Kuliah Teknik Informatika',
            'data_matkul' => $matkul,
            'total_sks' => $total_sks
        ]);
    }

    public function detail($kode)
    {
        $matkul_pilihan = MataKuliah::cariKode($kode);

        if (!$matkul_pilihan) {
            abort(404, 'Data Mata Kuliah dengan kode tersebut tidak ditemukan.');
        }

        return view('Pertemuan13.Latihan.matakuliah_detail', [
            'mk' => $matkul_pilihan
        ]);
    }
}
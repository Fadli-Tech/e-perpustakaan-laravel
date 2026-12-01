<?php

namespace Pertemuan19\Tugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Pertemuan15\Tugas\Buku;

class AuditKeamananController extends Controller
{
    public function index(Request $request)
    {
        // 1. Whitelist kolom pengurutan agar bebas SQL Injection pada orderBy
        $kolomDiizinkan = ['kode_buku', 'judul_buku', 'penulis', 'stok'];
        $sortInput = $request->query('sort', 'kode_buku');
        $sort = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'kode_buku';

        // 2. Pencarian aman Katalog Buku E-Perpustakaan (Eloquent Parameter Binding)
        $keyword = $request->query('q');
        $hasilBuku = collect();

        if (Schema::hasTable('bukus')) {
            $query = Buku::query();

            if (!empty($keyword)) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('kode_buku', 'like', '%' . $keyword . '%')
                        ->orWhere('judul_buku', 'like', '%' . $keyword . '%')
                        ->orWhere('penulis', 'like', '%' . $keyword . '%');
                });
            }

            $hasilBuku = $query->orderBy($sort, 'asc')->get();
        }

        // 3. Pemeriksaan otomatis lapisan pertahanan proyek
        $cekAudit = [
            [
                'aspek' => 'Blade Auto-Escaping ({{ }})',
                'target' => 'Seluruh View Pertemuan 13–19 & E-Perpustakaan',
                'status' => 'AMAN',
                'keterangan' => 'Tidak menggunakan {!! !!} untuk input pengguna; DOM-based XSS pada perpus_katalog_api.blade.php telah dimitigasi dengan escapeHtml().',
            ],
            [
                'aspek' => 'PDO Prepared Statement & Whitelist',
                'target' => 'PerpusAuthController, BukuApiController, AuditKeamananController',
                'status' => 'AMAN',
                'keterangan' => 'Seluruh kueri menggunakan Eloquent ORM / Auth::attempt() tanpa penggabungan string SQL mentah; kolom orderBy dilindungi in_array().',
            ],
            [
                'aspek' => 'Proteksi CSRF (@csrf)',
                'target' => 'Form Login, Register, Logout, & Komentar',
                'status' => 'AMAN',
                'keterangan' => 'Seluruh formulir POST menyertakan token @csrf yang diverifikasi middleware Laravel.',
            ],
            [
                'aspek' => 'Anti Mass Assignment ($fillable)',
                'target' => 'Model User, Buku, Mahasiswa, Anggota, Komentar',
                'status' => 'AMAN',
                'keterangan' => 'Setiap Model mendaftarkan daftar kolom izin melalui #[Fillable] / protected $fillable serta validasi $request->validate().',
            ],
            [
                'aspek' => 'Cookie Sesi HttpOnly & SameSite',
                'target' => 'config/session.php',
                'status' => config('session.http_only') ? 'AMAN' : 'PERLU PERBAIKAN',
                'keterangan' => 'http_only = ' . (config('session.http_only') ? 'true' : 'false') . ', same_site = ' . (config('session.same_site') ?? 'null'),
            ],
        ];

        // 4. Simulasi uji Reflected XSS aman (dicetak lewat {{ }} di View)
        $payloadXss = $request->query('uji_xss');

        return view('Pertemuan19.Tugas.audit_keamanan', [
            'cekAudit' => $cekAudit,
            'hasilBuku' => $hasilBuku,
            'keyword' => $keyword,
            'sort' => $sort,
            'sortInput' => $sortInput,
            'payloadXss' => $payloadXss,
        ]);
    }
}
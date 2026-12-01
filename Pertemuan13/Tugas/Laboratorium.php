<?php

namespace Pertemuan13\Tugas;

class Laboratorium
{
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB01',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Tersedia',
            'fasilitas' => '40 PC Core i5 RAM 16GB, Proyektor HD, AC Sentral, Whiteboard, Laragon & VS Code'
        ],
        [
            'kode_lab' => 'LAB02',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => '35 PC Dual LAN, Router Mikrotik & Cisco Switch, Kabel UTP, Cisco Packet Tracer'
        ],
        [
            'kode_lab' => 'LAB03',
            'nama_lab' => 'Lab Basis Data & Rekayasa Perangkat Lunak',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 36,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '36 PC Core i7, Server MySQL & PostgreSQL Lokal, Enterprise Architect, Smart TV'
        ],
        [
            'kode_lab' => 'LAB04',
            'nama_lab' => 'Lab Kecerdasan Buatan & Data Science',
            'penanggung_jawab' => 'Andi Prasetyo, S.Kom., M.Kom.',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => '30 Workstation GPU RTX, Python Anaconda, JupyterLab, Koneksi Fiber 1 Gbps'
        ],
        [
            'kode_lab' => 'LAB05',
            'nama_lab' => 'Lab Multimedia & Teknologi Imersif (AR/VR)',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '25 PC Grafis Tinggi, Headset VR, Unity & Blender, Audio Studio'
        ],
    ];

    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        $kata = strtolower($status);

        foreach (self::$daftar_lab as $lab) {
            if (str_contains(strtolower($lab['status']), $kata)) {
                $hasil[] = $lab;
            }
        }

        return $hasil;
    }
}
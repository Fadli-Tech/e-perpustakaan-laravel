<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Praktikum Pemrograman Web 2</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 36px; color: #1e293b; }
        .container { max-width: 980px; margin: auto; background: #ffffff; padding: 32px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        h1 { margin: 0 0 6px; color: #1e3a5f; font-size: 24px; }
        .subtitle { color: #64748b; font-size: 14px; margin: 0 0 24px; border-bottom: 2px solid #e2e8f0; padding-bottom: 14px; }
        .section-title { font-size: 15px; font-weight: bold; color: #334155; text-transform: uppercase; letter-spacing: 0.5px; margin: 24px 0 12px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 16px; }
        .card { display: block; text-decoration: none; background: #f8fafc; border: 1px solid #cbd5e1; border-left: 5px solid #2563eb; border-radius: 8px; padding: 18px 20px; color: #0f172a; transition: 0.2s; }
        .card:hover { background: #eff6ff; border-color: #2563eb; transform: translateY(-2px); }
        .card-proyek { border-left-color: #16a34a; }
        .card-proyek:hover { background: #f0fdf4; border-color: #16a34a; }
        .badge { display: inline-block; font-size: 12px; font-weight: bold; color: #ffffff; background: #2563eb; padding: 3px 10px; border-radius: 12px; margin-bottom: 10px; }
        .badge-green { background: #16a34a; }
        .card h2 { margin: 0 0 6px; font-size: 16px; color: #1e3a5f; }
        .card p { margin: 0; font-size: 13px; color: #64748b; line-height: 1.45; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Portal Praktikum Pemrograman Web 2</h1>
        <p class="subtitle">Fadli Dzil Ikhrom Rodi (231011400736) — Kelas 07TPLP017 | Universitas Pamulang</p>

        <div class="section-title">Daftar Pertemuan (Latihan &amp; Tugas)</div>
        <div class="grid">
            <a href="{{ url('/pertemuan-13') }}" class="card">
                <span class="badge">Pertemuan 13</span>
                <h2>Konsep MVC pada Laravel</h2>
                <p>Latihan Katalog Mata Kuliah &amp; Tugas Direktori Laboratorium &rarr;</p>
            </a>

            <a href="{{ url('/pertemuan-14') }}" class="card">
                <span class="badge">Pertemuan 14</span>
                <h2>Autentikasi &amp; Otorisasi</h2>
                <p>Latihan Portal Akademik &amp; Tugas E-Perpustakaan Multi-Role &rarr;</p>
            </a>

            <a href="{{ url('/pertemuan-15') }}" class="card">
                <span class="badge">Pertemuan 15</span>
                <h2>RESTful API pada Aplikasi Web</h2>
                <p>Latihan API Mahasiswa &amp; Tugas API Katalog Buku &rarr;</p>
            </a>

            <a href="{{ url('/pertemuan-16') }}" class="card">
                <span class="badge">Pertemuan 16</span>
                <h2>Testing, Debugging &amp; QA</h2>
                <p>Latihan &amp; Tugas Quality Assurance dan Error Handling &rarr;</p>
            </a>

            <a href="{{ url('/pertemuan-17') }}" class="card">
                <span class="badge">Pertemuan 17</span>
                <h2>Laporan PDF, Excel &amp; Cetak</h2>
                <p>Latihan &amp; Tugas Pembuatan Laporan Ekspor Data &rarr;</p>
            </a>
            <a href="{{ url('/pertemuan-19') }}" class="card">
                <span class="badge">Pertemuan 19</span>
                <h2>Sistem Keamanan Web (XSS &amp; SQLi)</h2>
                <p>Latihan Lab Keamanan Laravel &amp; Tugas Audit Keamanan Proyek &rarr;</p>
            </a>
        </div>

        <div class="section-title">Akses Cepat — Proyek E-Perpustakaan Terintegrasi</div>
        <div class="grid">
            <a href="{{ url('/perpus/login') }}" class="card card-proyek">
                <span class="badge badge-green">Modul 1</span>
                <h2>Login &amp; Hak Akses Perpustakaan</h2>
                <p>Autentikasi Multi-Role Pustakawan dan Anggota (/perpus/login) &rarr;</p>
            </a>

            <a href="{{ url('/perpus/katalog-api') }}" class="card card-proyek">
                <span class="badge badge-green">Modul 2</span>
                <h2>Katalog Buku (RESTful API)</h2>
                <p>Kelola katalog buku secara langsung melalui Fetch API (/perpus/katalog-api) &rarr;</p>
            </a>

            <a href="{{ url('/uji-proyek') }}" class="card card-proyek">
                <span class="badge badge-green">Modul 3</span>
                <h2>QA &amp; Error Handling</h2>
                <p>Pengujian proses peminjaman &amp; penanganan error (/uji-proyek) &rarr;</p>
            </a>

            <a href="{{ url('/perpus/laporan') }}" class="card card-proyek">
                <span class="badge badge-green">Modul 4</span>
                <h2>Laporan PDF &amp; Excel/CSV</h2>
                <p>Pratinjau, cetak, dan ekspor laporan perpustakaan (/perpus/laporan) &rarr;</p>
            </a>
        </div>
    </div>
</body>
</html>
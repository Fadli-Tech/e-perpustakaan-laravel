<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Praktikum Pemrograman Web 2</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 36px; color: #1e293b; }
        .container { max-width: 900px; margin: auto; background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        h1 { margin: 0 0 6px; color: #1e3a5f; font-size: 24px; }
        .subtitle { color: #64748b; font-size: 14px; margin: 0 0 24px; border-bottom: 2px solid #e2e8f0; padding-bottom: 14px; }
        .list-pertemuan { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        .card-pertemuan { display: block; text-decoration: none; background: #f8fafc; border: 1px solid #cbd5e1; border-left: 5px solid #2563eb; border-radius: 8px; padding: 20px; color: #0f172a; transition: 0.2s; }
        .card-pertemuan:hover { background: #eff6ff; border-color: #2563eb; transform: translateY(-2px); }
        .label-pertemuan { display: inline-block; font-size: 12px; font-weight: bold; color: #ffffff; background: #2563eb; padding: 3px 10px; border-radius: 12px; margin-bottom: 10px; }
        .card-pertemuan h2 { margin: 0 0 6px; font-size: 17px; color: #1e3a5f; }
        .card-pertemuan p { margin: 0; font-size: 13px; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Portal Praktikum Pemrograman Web 2</h1>
        <p class="subtitle">Fadli Dzil Ikhrom Rodi (231011400736) — Kelas 07TPLP017 | Universitas Pamulang</p>

        <div class="list-pertemuan">
            <a href="{{ url('/pertemuan-13') }}" class="card-pertemuan">
                <span class="label-pertemuan">Pertemuan 13</span>
                <h2>Penggunaan Konsep MVC pada Framework Laravel</h2>
                <p>Klik untuk membuka Latihan 13.5 &amp; Tugas 13.6 &rarr;</p>
            </a>
            <a href="{{ url('/pertemuan-14') }}" class="card-pertemuan">
                <span class="label-pertemuan">Pertemuan 14</span>
                <h2>Autentikasi dan Otorisasi pada Aplikasi Web</h2>
                <p>Klik untuk membuka Latihan 14 &amp; Tugas 14 &rarr;</p>
            </a>
            <a href="{{ url('/pertemuan-15') }}" class="card-pertemuan">
                <span class="label-pertemuan">Pertemuan 15</span>
                <h2>RESTful API pada Aplikasi Web</h2>
                <p>Klik untuk membuka Latihan 15 &amp; Tugas 15 &rarr;</p>
            </a>
            <a href="{{ url('/pertemuan-16') }}" class="card-pertemuan">
                <span class="label-pertemuan">Pertemuan 16</span>
                <h2>Teknik Pengujian dan Debugging pada Aplikasi Web</h2>
                <p>Klik untuk membuka Latihan 16.4 &amp; Tugas 16 &rarr;</p>
            </a>
            <a href="{{ url('/pertemuan-17') }}" class="card-pertemuan">
                <span class="label-pertemuan">Pertemuan 17</span>
                <h2>Membuat Laporan pada Aplikasi Web (PDF &amp; Excel)</h2>
                <p>Klik untuk membuka Latihan 17 &amp; Tugas 17 &rarr;</p>
            </a>
        </div>
    </div>
</body>
</html>
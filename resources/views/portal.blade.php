<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal E-Perpustakaan Kampus</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 40px; color: #1e293b; }
        .container { max-width: 860px; margin: auto; background: #fff; padding: 32px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); border-top: 5px solid #16a34a; }
        h1 { margin: 0 0 8px; color: #1e3a5f; font-size: 24px; }
        .subtitle { color: #64748b; font-size: 14px; margin: 0 0 24px; border-bottom: 2px solid #e2e8f0; padding-bottom: 14px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; }
        .card { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 20px; text-decoration: none; color: inherit; transition: 0.2s; display: block; }
        .card:hover { border-color: #16a34a; transform: translateY(-2px); }
        .badge { display: inline-block; background: #16a34a; color: #fff; font-size: 11px; font-weight: bold; padding: 3px 9px; border-radius: 10px; margin-bottom: 8px; }
        .card h3 { margin: 0 0 6px; font-size: 16px; color: #0f172a; }
        .card p { margin: 0; font-size: 13px; color: #475569; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sistem Informasi E-Perpustakaan Kampus</h1>
        <p class="subtitle">Fadli Dzil Ikhrom Rodi (231011400736) — Pilih modul aplikasi yang ingin diakses:</p>
        <div class="grid">
            <a href="{{ url('/perpus/login') }}" class="card">
                <span class="badge">Modul 1 • Auth &amp; Role</span>
                <h3>Login &amp; Dashboard Multi-Role</h3>
                <p>Autentikasi dan pembatasan hak akses Pustakawan serta Anggota.</p>
            </a>
            <a href="{{ url('/perpus/katalog-api') }}" class="card">
                <span class="badge">Modul 2 • REST API</span>
                <h3>Katalog Buku (API Client)</h3>
                <p>Kelola koleksi buku secara real-time melalui endpoint JSON /api/buku.</p>
            </a>
            <a href="{{ url('/uji-proyek') }}" class="card">
                <span class="badge">Modul 3 • QA &amp; Testing</span>
                <h3>Simulasi Peminjaman &amp; Error Handling</h3>
                <p>Pengujian try-catch stok habis, logging error, debugging, dan halaman 404.</p>
            </a>
            <a href="{{ url('/perpus/laporan') }}" class="card">
                <span class="badge">Modul 4 • Reporting</span>
                <h3>Laporan Inventaris PDF &amp; Excel</h3>
                <p>Filter stok buku, pratinjau/unduh PDF resmi, ekspor CSV, dan cetak langsung.</p>
            </a>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 14 - Autentikasi &amp; Otorisasi</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 36px; color: #1e293b; }
        .container { max-width: 820px; margin: auto; background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        .btn-back { display: inline-block; text-decoration: none; color: #2563eb; font-size: 13px; font-weight: bold; margin-bottom: 14px; }
        h1 { margin: 0 0 6px; color: #1e3a5f; font-size: 22px; }
        .subtitle { color: #64748b; font-size: 14px; margin: 0 0 24px; border-bottom: 2px solid #e2e8f0; padding-bottom: 14px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; }
        .menu-card { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 22px; display: flex; flex-direction: column; justify-content: space-between; }
        .badge { display: inline-block; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 12px; color: #fff; margin-bottom: 10px; width: fit-content; }
        .bg-latihan { background: #0284c7; }
        .bg-tugas { background: #16a34a; }
        .menu-card h3 { margin: 0 0 8px; color: #0f172a; font-size: 16px; }
        .menu-card p { margin: 0 0 18px; font-size: 13px; color: #475569; line-height: 1.5; }
        .btn-group { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn-buka { flex: 1; text-align: center; text-decoration: none; background: #1e3a5f; color: #fff; padding: 9px 12px; border-radius: 6px; font-size: 13px; font-weight: bold; }
        .btn-buka:hover { background: #2563eb; }
        .btn-alt { background: #475569; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ url('/') }}" class="btn-back">&laquo; Kembali ke Portal Utama</a>
        <h1>Pertemuan 14: Autentikasi dan Otorisasi pada Aplikasi Web</h1>
        <p class="subtitle">Pilih modul praktik Latihan atau Tugas yang ingin dijalankan:</p>

        <div class="grid">
            <div class="menu-card">
                <div>
                    <span class="badge bg-latihan">Latihan 14</span>
                    <h3>Sistem Portal Akademik Multi-Role</h3>
                    <p>Fitur Registrasi, Login, Logout, dan pembatasan hak akses Middleware untuk role Administrator Kampus dan Mahasiswa.</p>
                </div>
                <div class="btn-group">
                    <a href="{{ url('/register') }}" class="btn-buka btn-alt">Register</a>
                    <a href="{{ url('/login') }}" class="btn-buka">Login (/login)</a>
                </div>
            </div>

            <div class="menu-card">
                <div>
                    <span class="badge bg-tugas">Tugas 14</span>
                    <h3>Portal E-Perpustakaan Kampus Multi-Role</h3>
                    <p>Autentikasi dan otorisasi role Pustakawan (/perpus/kelola-buku) dan Anggota (/perpus/pinjam-buku) dengan proteksi 403.</p>
                </div>
                <div class="btn-group">
                    <a href="{{ url('/perpus/register') }}" class="btn-buka btn-alt">Register</a>
                    <a href="{{ url('/perpus/login') }}" class="btn-buka">Login (/perpus/login)</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
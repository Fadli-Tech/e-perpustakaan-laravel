<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QA &amp; Error Handling E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #1e293b; }
        .container { max-width: 920px; margin: auto; background: white; padding: 26px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 4px solid #16a34a; }
        h2 { color: #1e3a5f; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 14px; }
        th { background: #1e3a5f; color: white; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: white; }
        .bg-aman { background: #16a34a; }
        .bg-habis { background: #dc2626; }
        .btn { padding: 6px 10px; background: #2563eb; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; margin-right: 4px; display: inline-block; }
        .btn-warn { background: #d97706; }
        .btn-debug { background: #7c3aed; }
        .uji-lain { margin-top: 20px; padding: 14px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; line-height: 1.8; }
        .btn-back { display: inline-block; margin-bottom: 12px; color: #2563eb; text-decoration: none; font-size: 13px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ url('/pertemuan-16') }}" class="btn-back">&laquo; Kembali ke Menu Pertemuan 16</a>
        <h2>Panel Quality Assurance &amp; Error Handling E-Perpustakaan</h2>
        <p>Pilih skenario pengujian peminjaman buku, penanganan stok habis, input negatif, atau inspeksi debugging:</p>

        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi Pengujian</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftar_buku as $kode => $item)
                <tr>
                    <td><b>{{ $kode }}</b></td>
                    <td>{{ $item['judul'] }}</td>
                    <td>{{ $item['penulis'] }}</td>
                    <td>
                        @if ($item['stok'] > 0)
                            <span class="badge bg-aman">{{ $item['stok'] }} Eks</span>
                        @else
                            <span class="badge bg-habis">0 (Habis)</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ url('/uji-proyek/pinjam/' . $kode . '?hari=3') }}" class="btn">Simulasi Pinjam (+3 Hari)</a>
                        <a href="{{ url('/uji-proyek/pinjam/' . $kode . '?hari=-2') }}" class="btn btn-warn">Uji Hari Negatif</a>
                        <a href="{{ url('/uji-proyek/pinjam/' . $kode . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="uji-lain">
            <b>Uji Skenario 404 (Kode Buku Palsu):</b>
            <a href="{{ url('/uji-proyek/pinjam/BK-999') }}">Klik di sini untuk menguji kode buku tidak terdaftar (BK-999)</a>
        </div>
    </div>
</body>
</html>
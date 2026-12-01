<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Proses Peminjaman {{ $kode }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; color: #1e293b; }
        .card { max-width: 580px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1e3a5f; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .alert-error { background: #fee2e2; color: #991b1b; border-left: 5px solid #dc2626; padding: 14px; border-radius: 5px; margin-bottom: 20px; line-height: 1.5; }
        .alert-sukses { background: #dcfce7; color: #166534; border-left: 5px solid #16a34a; padding: 14px; border-radius: 5px; margin-top: 15px; line-height: 1.6; }
        .btn { display: inline-block; margin-top: 20px; padding: 9px 16px; background: #1e3a5f; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Hasil Simulasi Peminjaman E-Perpustakaan</h2>

        @if ($pesan_error)
            <div class="alert-error">
                <b>Peringatan Sistem (Tertangkap Blok Try-Catch &amp; Tercatat di Log):</b><br>
                {{ $pesan_error }}
            </div>
        @endif

        <p><b>Kode Buku:</b> {{ $kode }}</p>
        <p><b>Judul Buku:</b> {{ $buku['judul'] }}</p>
        <p><b>Penulis:</b> {{ $buku['penulis'] }}</p>
        <p><b>Stok Awal:</b> {{ $buku['stok'] }} Eksemplar</p>

        @if (!$pesan_error)
            <div class="alert-sukses">
                <b>Status: Peminjaman Berhasil Diproses</b><br>
                Sisa Stok Setelah Dipinjam: <b>{{ $sisa_stok }} Eksemplar</b><br>
                Simulasi Keterlambatan: <b>{{ $hari_terlambat }} Hari</b><br>
                Estimasi Total Denda: <b>Rp {{ number_format($total_denda, 0, ',', '.') }}</b>
            </div>
        @endif

        <a href="{{ url('/uji-proyek') }}" class="btn">&laquo; Kembali ke Panel QA E-Perpustakaan</a>
    </div>
</body>
</html>
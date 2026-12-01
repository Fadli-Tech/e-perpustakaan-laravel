<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Inventaris E-Perpustakaan</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-surat h2 { margin: 0; font-size: 17px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 14px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 8px; text-align: left; }
        .data-table th { background-color: #1e3a5f; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 40px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 65px; }
    </style>
</head>
<body>
    <!-- KOP SURAT INSTANSI -->
    <div class="kop-surat">
        <h2>UPT Perpustakaan Kampus — Universitas Pamulang</h2>
        <h4>Laporan Resmi Inventaris &amp; Ketersediaan Koleksi Buku</h4>
        <p>Jl. Surya Kencana No. 1, Pamulang, Tangerang Selatan | Email: perpus@unpam.ac.id</p>
    </div>

    <!-- METADATA LAPORAN -->
    <table class="meta-info">
        <tr>
            <td style="width: 22%;"><b>Filter Status Stok</b></td>
            <td style="width: 28%;">: {{ $status_aktif }}</td>
            <td style="width: 22%;"><b>Tanggal Cetak</b></td>
            <td style="width: 28%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Total Judul Buku</b></td>
            <td>: {{ $rekap['total_judul'] }} Judul</td>
            <td><b>Status Dokumen</b></td>
            <td>: Resmi (Sistem E-Perpustakaan)</td>
        </tr>
    </table>

    <!-- TABEL DATA UTAMA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 14%;">Kode Buku</th>
                <th style="width: 36%;">Judul Buku</th>
                <th style="width: 22%;">Penulis</th>
                <th style="width: 10%;">Stok</th>
                <th style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar_buku as $buku)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $buku['kode_buku'] }}</td>
                <td>{{ $buku['judul_buku'] }}</td>
                <td>{{ $buku['penulis'] }}</td>
                <td class="text-center">{{ $buku['stok'] }}</td>
                <td class="text-center">{{ $buku['status'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data buku pada kategori ini.</td>
            </tr>
            @endforelse

            <tr class="total-row">
                <td colspan="4" class="text-right">Jumlah Judul Tersedia / Habis</td>
                <td colspan="2" class="text-center">{{ $rekap['jumlah_tersedia'] }} Tersedia / {{ $rekap['jumlah_habis'] }} Habis</td>
            </tr>
            <tr class="total-row" style="background-color: #dcfce7;">
                <td colspan="4" class="text-right">TOTAL AKUMULASI STOK KOLEKSI</td>
                <td colspan="2" class="text-center">{{ $rekap['total_eksemplar'] }} Eksemplar</td>
            </tr>
        </tbody>
    </table>

    <!-- BLOK TANDA TANGAN PENGESAHAN -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Kepala UPT Perpustakaan</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Pustakawan Penanggung Jawab</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>
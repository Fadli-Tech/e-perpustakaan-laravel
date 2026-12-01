<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris E-Perpustakaan Kampus</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #1e293b; }
        .container { max-width: 980px; margin: auto; background: white; padding: 26px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 4px solid #16a34a; }
        .btn-back { display: inline-block; margin-bottom: 12px; color: #2563eb; text-decoration: none; font-size: 13px; font-weight: bold; }
        h2 { margin: 0 0 6px; color: #1e3a5f; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .meta-sumber { font-size: 13px; color: #64748b; margin-bottom: 16px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8fafc; padding: 14px; border-radius: 8px; border: 1px solid #cbd5e1; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #cbd5e1; }
        .btn { padding: 8px 13px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #334155; }
        .btn-preview { background: #d97706; }
        .btn-pdf { background: #dc2626; }
        .btn-excel { background: #16a34a; }
        .btn-print { background: #2563eb; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 11px 12px; border: 1px solid #cbd5e1; text-align: left; font-size: 14px; }
        th { background: #1e3a5f; color: white; }
        .text-center { text-align: center; }
        .badge { padding: 4px 10px; border-radius: 12px; color: white; font-size: 12px; font-weight: bold; }
        .bg-tersedia { background: #16a34a; }
        .bg-habis { background: #dc2626; }
        .summary-box { margin-top: 20px; padding: 16px; background: #f0fdf4; border-left: 5px solid #16a34a; border-radius: 6px; line-height: 1.8; font-size: 14px; }

        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; border: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ url('/pertemuan-17') }}" class="btn-back no-print">&laquo; Kembali ke Menu Pertemuan 17</a>
        <h2>Laporan Inventaris &amp; Katalog Buku E-Perpustakaan (Status: {{ $status_aktif }})</h2>
        <div class="meta-sumber no-print">
            Sumber Data: <b>{{ $sumber_data }}</b> |
            <a href="{{ url('/perpus/katalog-api') }}">Kelola / Tambah Data Buku di Katalog API &rarr;</a>
        </div>

        <!-- Toolbar Filter & Export (Otomatis disembunyikan saat Print) -->
        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/perpus/laporan') }}">
                <label><b>Filter Status Stok:</b></label>
                <select name="status">
                    <option value="Semua" {{ $status_aktif == 'Semua' ? 'selected' : '' }}>Semua Buku</option>
                    <option value="Tersedia" {{ $status_aktif == 'Tersedia' ? 'selected' : '' }}>Tersedia (Stok &gt; 0)</option>
                    <option value="Habis" {{ $status_aktif == 'Habis' ? 'selected' : '' }}>Stok Habis (0)</option>
                </select>
                <button type="submit" class="btn btn-filter">Terapkan Filter</button>
            </form>

            <div>
                <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
                <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
                <a href="{{ url('/perpus/laporan/excel?status=' . $status_aktif) }}" class="btn btn-excel">Export Excel (CSV)</a>
                <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar_buku as $buku)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><b>{{ $buku['kode_buku'] }}</b></td>
                    <td>{{ $buku['judul_buku'] }}</td>
                    <td>{{ $buku['penulis'] }}</td>
                    <td class="text-center">{{ $buku['stok'] }} Eks</td>
                    <td class="text-center">
                        @if ($buku['status'] === 'Tersedia')
                            <span class="badge bg-tersedia">Tersedia</span>
                        @else
                            <span class="badge bg-habis">Habis</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada buku yang cocok dengan filter status <b>{{ $status_aktif }}</b>.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary-box">
            <b>Total Judul Ditampilkan:</b> {{ $rekap['total_judul'] }} Judul Buku <br>
            <b>Status Ketersediaan:</b> {{ $rekap['jumlah_tersedia'] }} Tersedia | {{ $rekap['jumlah_habis'] }} Stok Habis <br>
            <b>Akumulasi Total Stok:</b> <span style="font-size: 16px; color: #15803d;"><b>{{ $rekap['total_eksemplar'] }} Eksemplar</b></span>
        </div>
    </div>
</body>
</html>
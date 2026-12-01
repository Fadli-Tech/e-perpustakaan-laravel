<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 19.5 - Audit Keamanan Proyek E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 24px; color: #1e293b; }
        .container { max-width: 1080px; margin: auto; }
        .banner { background: #14532d; color: #fff; padding: 18px 24px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .banner h2 { margin: 0; font-size: 20px; }
        .banner a { color: #bbf7d0; text-decoration: none; font-size: 13px; font-weight: bold; }
        .card { background: #fff; padding: 22px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); margin-bottom: 20px; }
        h3 { margin-top: 0; color: #1e3a5f; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; }
        th { background: #1e3a5f; color: #fff; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: #fff; }
        .bg-ok { background: #16a34a; }
        .bg-warn { background: #dc2626; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 20px; }
        input, select { width: 100%; padding: 9px; margin: 6px 0 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { background: #14532d; color: #fff; border: none; padding: 9px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        button:hover { background: #16a34a; }
        .output-box { background: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #16a34a; padding: 12px; border-radius: 6px; margin-top: 12px; font-size: 14px; }
        .code-hint { font-family: Consolas, monospace; background: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="banner">
            <h2>Tugas 19.5 — Audit Keamanan &amp; Pengujian Mitigasi Proyek E-Perpustakaan</h2>
            <a href="{{ url('/pertemuan-19') }}">&laquo; Kembali ke Menu Pertemuan 19</a>
        </div>

        <!-- BAGIAN 1: CHECKLIST AUDIT KEAMANAN PROYEK -->
        <div class="card">
            <h3>1. Hasil Audit Lapisan Pertahanan (Defense in Depth)</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Aspek Keamanan</th>
                        <th>Target Audit</th>
                        <th>Status</th>
                        <th>Catatan Hasil Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cekAudit as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><b>{{ $item['aspek'] }}</b></td>
                            <td>{{ $item['target'] }}</td>
                            <td>
                                <span class="badge {{ $item['status'] === 'AMAN' ? 'bg-ok' : 'bg-warn' }}">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                            <td>{{ $item['keterangan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- BAGIAN 2: PENGUJIAN LANGSUNG SQLi & XSS -->
        <div class="grid">
            <!-- UJI ANTI-SQL INJECTION PADA KATALOG BUKU -->
            <div class="card">
                <h3>2. Uji Anti-SQL Injection (Tabel Katalog Buku)</h3>
                <form method="GET" action="{{ url('/audit-keamanan') }}">
                    <input type="text" name="q" value="{{ $keyword }}" placeholder="Coba: ' OR '1'='1 atau ' UNION SELECT 1,2,3 --">
                    <select name="sort">
                        <option value="kode_buku" {{ $sort === 'kode_buku' ? 'selected' : '' }}>Urutkan: Kode Buku</option>
                        <option value="judul_buku" {{ $sort === 'judul_buku' ? 'selected' : '' }}>Urutkan: Judul Buku</option>
                        <option value="penulis" {{ $sort === 'penulis' ? 'selected' : '' }}>Urutkan: Penulis</option>
                        <option value="stok" {{ $sort === 'stok' ? 'selected' : '' }}>Urutkan: Stok</option>
                    </select>
                    <button type="submit">Uji Pencarian Aman</button>
                </form>

                @if ($sortInput !== $sort)
                    <div class="output-box">
                        Parameter sort <span class="code-hint">{{ $sortInput }}</span> ditolak whitelist dan otomatis dikembalikan ke <span class="code-hint">{{ $sort }}</span>.
                    </div>
                @endif

                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hasilBuku as $b)
                            <tr>
                                <td><b>{{ $b->kode_buku }}</b></td>
                                <td>{{ $b->judul_buku }}</td>
                                <td>{{ $b->penulis }}</td>
                                <td>{{ $b->stok }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Tidak ada data cocok (Payload SQLi berhasil ditangkal / katalog kosong).</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- UJI ANTI-XSS PADA OUTPUT BLADE -->
            <div class="card">
                <h3>3. Uji Anti-XSS (Reflected Input &amp; Blade Escaping)</h3>
                <p style="font-size:13px; color:#475569; margin-top:0;">
                    Uji payload seperti <span class="code-hint">&lt;script&gt;alert('XSS')&lt;/script&gt;</span> atau
                    <span class="code-hint">&lt;img src=x onerror=alert(1)&gt;</span>:
                </p>

                <form method="GET" action="{{ url('/audit-keamanan') }}">
                    <input type="text" name="uji_xss" value="{{ $payloadXss }}" placeholder="Masukkan payload XSS di sini..." required>
                    <button type="submit">Uji Mitigasi XSS</button>
                </form>

                @if ($payloadXss)
                    <div class="output-box">
                        <b>Hasil Render Aman (@{{ $payloadXss }}):</b><br>
                        {{ $payloadXss }}
                    </div>
                @endif

                <div class="output-box" style="border-left-color:#2563eb;">
                    <b>Pengujian Proyek Langsung:</b><br>
                    &bull; Uji Login SQLi: <a href="{{ url('/perpus/login') }}">/perpus/login</a><br>
                    &bull; Uji DOM-XSS Katalog Buku: <a href="{{ url('/perpus/katalog-api') }}">/perpus/katalog-api</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
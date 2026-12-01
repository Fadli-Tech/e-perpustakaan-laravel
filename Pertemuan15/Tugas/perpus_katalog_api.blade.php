<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku E-Perpustakaan (RESTful API Client)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 860px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 4px solid #16a34a; }
        .header-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 12px; }
        h2 { margin: 0; color: #2c3e50; }
        .badge-status { background: #16a34a; color: white; padding: 6px 14px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .alert { display: none; padding: 10px 14px; border-radius: 5px; font-size: 13px; margin-top: 15px; }
        .alert-sukses { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .form-row { display: flex; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
        .form-row input { flex: 1; min-width: 140px; padding: 9px; border: 1px solid #ccc; border-radius: 5px; }
        .btn-simpan { background: #16a34a; color: white; border: none; padding: 9px 18px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #2c3e50; color: white; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .btn-hapus { background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header-row">
            <h2>Katalog Buku E-Perpustakaan (API Client)</h2>
            <span class="badge-status">ENDPOINT: /api/buku</span>
        </div>

        <div id="kotakPesan" class="alert"></div>

        <!-- Form Tambah Buku ke POST /api/buku -->
        <form id="formApiBuku" class="form-row">
            <input type="text" id="kode_buku" placeholder="Kode Buku (Mis: BK-001)" required>
            <input type="text" id="judul_buku" placeholder="Judul Buku" required>
            <input type="text" id="penulis" placeholder="Penulis" required>
            <input type="number" id="stok" min="0" placeholder="Stok" required>
            <button type="submit" class="btn-simpan">+ Tambah Buku</button>
        </form>

        <!-- Tabel Katalog Buku dari GET /api/buku -->
        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi API</th>
                </tr>
            </thead>
            <tbody id="tabelBodyBuku">
                <tr><td colspan="5">Memuat data katalog dari endpoint /api/buku...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        const API_URL = '/api/buku';

        // Mitigasi DOM-based XSS: mengubah karakter HTML berbahaya menjadi entitas teks biasa
        function escapeHtml(teks) {
            return String(teks ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function tampilkanPesan(teks, sukses = true) {
            const box = document.getElementById('kotakPesan');
            box.style.display = 'block';
            box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
            box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
        }

        // 1. GET /api/buku
        async function muatDataBuku() {
            const res = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
            const json = await res.json();
            const tbody = document.getElementById('tabelBodyBuku');
            tbody.innerHTML = '';

            if (json.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">Belum ada koleksi buku di katalog API.</td></tr>';
                return;
            }

            json.data.forEach(buku => {
                tbody.innerHTML += `
                    <tr>
                        <td><b>${escapeHtml(buku.kode_buku)}</b></td>
                        <td>${escapeHtml(buku.judul_buku)}</td>
                        <td>${escapeHtml(buku.penulis)}</td>
                        <td>${escapeHtml(buku.stok)} Eks</td>
                        <td>
                            <button class="btn-hapus" onclick="hapusBuku(${Number(buku.id)})">Hapus (DELETE)</button>
                        </td>
                    </tr>
                `;
            });
        }

        // 2. POST /api/buku
        document.getElementById('formApiBuku').addEventListener('submit', async function(e) {
            e.preventDefault();
            const payload = {
                kode_buku: document.getElementById('kode_buku').value,
                judul_buku: document.getElementById('judul_buku').value,
                penulis: document.getElementById('penulis').value,
                stok: parseInt(document.getElementById('stok').value, 10)
            };

            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const json = await res.json();
            if (res.status === 201) {
                tampilkanPesan(json.pesan, true);
                this.reset();
                muatDataBuku();
            } else {
                tampilkanPesan(json.pesan, false);
            }
        });

        // 3. DELETE /api/buku/{id}
        async function hapusBuku(id) {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            });

            const json = await res.json();
            tampilkanPesan(json.pesan, res.ok);
            muatDataBuku();
        }

        muatDataBuku();
    </script>
</body>
</html>
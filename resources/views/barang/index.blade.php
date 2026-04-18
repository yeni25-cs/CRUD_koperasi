<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    :root {
        --warna-utama: #245076;
    }
    
    .table thead.table-dark th {
        background-color: var(--warna-utama) !important;
        border-color: var(--warna-utama) !important;
        color: white !important;
    }

    .btn-primary {
        background-color: var(--warna-utama) !important;
        border-color: var(--warna-utama) !important;
    }

    .btn-outline-primary {
        color: var(--warna-utama) !important;
        border-color: var(--warna-utama) !important;
    }

    .btn-outline-primary:hover {
        background-color: var(--warna-utama) !important;
        color: white !important;
    }

    .table th, .table td {
        white-space: nowrap;
        vertical-align: middle;
    }

    .highlight-custom td {
        background-color: var(--warna-utama) !important;
        color: white !important;
        font-weight: bold;
    }
</style>
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0" style="color: var(--warna-utama);">Stok Koperasi</h1>
        
        <div class="d-flex align-items-center">
            <div class="me-3">
                <div class="input-group">
                    <input type="text" id="inputCari" class="form-control form-control-sm" placeholder="Cari nama barang..." style="width: 200px;">
                    <button class="btn btn-outline-primary btn-sm" type="button" onclick="cariDanHighlight(event)">cari</button>
                </div>
            </div>

            <a href="{{ route('barang.create') }}" class="btn btn-primary btn-tambah">
                <span style="font-size: 24px; line-height: 0;">+</span>
            </a>
        </div>
    </div>

    <table class="table table-bordered table-hover w-auto shadow-sm">
        <thead class="table-dark text-white">
            <tr>
                <th style="width: 1%">No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th style="width: 1%">Stok</th>
                <th>Harga</th>
                <th style="width: 1%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $b)
            <tr class="baris-item">
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="nama-produk">{{ $b->nama_barang }}</td>
                <td>{{ $b->kategori }}</td>
                <td class="text-center">{{ $b->stok }}</td>
                <td>Rp {{ number_format($b->harga * 1000, 0, ',', '.') }}</td>
                <td class="text-center">
                    <div class="dropdown">
                        <button class="btn btn-link text-dark p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                            <span style="font-size: 1.2rem; font-weight: bold;">&#8942;</span>
                        </button>
                        <ul class="dropdown-menu shadow border-0">
                            <li><a class="dropdown-item" href="{{ route('barang.edit', $b->id) }}">Edit</a></li>
                            <li>
                                <form action="{{ route('barang.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Yakin?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">Hapus</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function cariDanHighlight(event) {
            if(event) event.stopPropagation();
            const input = document.getElementById('inputCari').value.toLowerCase();
            const rows = document.querySelectorAll('.baris-item');
            let ditemukan = false;

            if (input === "") return;

            rows.forEach(row => row.classList.remove('highlight-custom'));

            rows.forEach(row => {
                const nama = row.querySelector('.nama-produk').innerText.toLowerCase();
                if (nama.includes(input)) {
                    ditemukan = true;
                    row.classList.add('highlight-custom');
                    row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }
        document.addEventListener('click', function() {
            document.querySelectorAll('.baris-item').forEach(row => {
                row.classList.remove('highlight-custom');
            });
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Stok Es Teh</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #198754;
            color: white;
        }

        .btn {
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .tambah { background: #198754; }
        .edit { background: #0d6efd; }
        .hapus { background: #dc3545; }

        .success {
            background: #d1e7dd;
            padding: 12px;
            border-radius: 6px;
        }

        .warning {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Manajemen Stok Bahan Baku</h2>
    <p>Kelola persediaan bahan baku Es Teh.</p>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <a href="{{ route('stok.create') }}" class="btn tambah">
        + Tambah Stok
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bahan</th>
                <th>Jumlah Stok</th>
                <th>Satuan</th>
                <th>Batas Minimum</th>
                <th>Status Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($stoks as $stok)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $stok->nama_bahan }}</td>
                    <td>{{ number_format($stok->jumlah_stok, 0, ',', '.') }}</td>
                    <td>{{ $stok->satuan }}</td>
                    <td>{{ number_format($stok->batas_minimum, 0, ',', '.') }}</td>

                    <td>
                        @if($stok->jumlah_stok <= $stok->batas_minimum)
                            <span class="warning">Stok Menipis</span>
                        @else
                            <span style="color:green">Aman</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('stok.edit', $stok->id_stok) }}"
                           class="btn edit">
                            Edit
                        </a>

                        <form action="{{ route('stok.destroy', $stok->id_stok) }}"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Yakin ingin menghapus stok ini?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn hapus" type="submit">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Belum ada data stok.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>

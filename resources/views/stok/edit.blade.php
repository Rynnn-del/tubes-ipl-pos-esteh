
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Stok</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #0d6efd;
            color: white;
        }

        a {
            background: #6c757d;
            color: white;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Stok Bahan Baku</h2>

    @if($errors->any())
        <ul class="error">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('stok.update', $stok->id_stok) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nama Bahan</label>
        <input type="text" name="nama_bahan"
               value="{{ old('nama_bahan', $stok->nama_bahan) }}"
               required>

        <label>Jumlah Stok</label>
        <input type="number" name="jumlah_stok"
               min="0" step="0.01"
               value="{{ old('jumlah_stok', $stok->jumlah_stok) }}"
               required>

        <label>Satuan</label>
        <input type="text" name="satuan"
               value="{{ old('satuan', $stok->satuan) }}"
               required>

        <label>Batas Minimum</label>
        <input type="number" name="batas_minimum"
               min="0" step="0.01"
               value="{{ old('batas_minimum', $stok->batas_minimum) }}"
               required>

        <button type="submit">Update Stok</button>

        <a href="{{ route('stok.index') }}">Kembali</a>

    </form>

</div>

</body>
</html>

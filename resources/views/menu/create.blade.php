
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu</title>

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

        input, select {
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
            background: #198754;
            color: white;
        }

        a {
            background: #6c757d;
            color: white;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Menu Es Teh</h2>

    @if($errors->any())
        <ul class="error">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('menu.store') }}" method="POST">
        @csrf

        <label>Nama Menu</label>
        <input type="text" name="nama_menu"
               value="{{ old('nama_menu') }}"
               required>

        <label>Kategori</label>
        <input type="text" name="kategori"
               value="{{ old('kategori') }}"
               required>

        <label>Harga</label>
        <input type="number" name="harga"
               min="0" step="0.01"
               value="{{ old('harga') }}"
               required>

        <label>Status Menu</label>
        <select name="status_menu" required>
            <option value="Tersedia">Tersedia</option>
            <option value="Tidak Tersedia">Tidak Tersedia</option>
        </select>

        <button type="submit">Simpan Menu</button>

        <a href="{{ route('menu.index') }}">Kembali</a>
    </form>

</div>

</body>
</html>

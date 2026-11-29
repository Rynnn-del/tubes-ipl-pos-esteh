
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu</title>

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

    <h2>Edit Menu Es Teh</h2>

    @if($errors->any())
        <ul class="error">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('menu.update', $menu->id_menu) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nama Menu</label>
        <input type="text" name="nama_menu"
               value="{{ old('nama_menu', $menu->nama_menu) }}"
               required>

        <label>Kategori</label>
        <input type="text" name="kategori"
               value="{{ old('kategori', $menu->kategori) }}"
               required>

        <label>Harga</label>
        <input type="number" name="harga"
               min="0" step="0.01"
               value="{{ old('harga', $menu->harga) }}"
               required>

        <label>Status Menu</label>
        <select name="status_menu" required>
            <option value="Tersedia"
                {{ old('status_menu', $menu->status_menu) == 'Tersedia' ? 'selected' : '' }}>
                Tersedia
            </option>

            <option value="Tidak Tersedia"
                {{ old('status_menu', $menu->status_menu) == 'Tidak Tersedia' ? 'selected' : '' }}>
                Tidak Tersedia
            </option>
        </select>

        <button type="submit">Update Menu</button>

        <a href="{{ route('menu.index') }}">Kembali</a>

    </form>

</div>

</body>
</html>

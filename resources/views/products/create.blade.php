<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>

<h1>Tambah Produk</h1>

<form method="POST" action="{{ route('products.store') }}">
    @csrf

    <label>Nama Produk</label><br>
    <input type="text" name="name" required>
    <br><br>

    <label>Harga Produk</label><br>
    <input type="number" step="0.01" name="price" required>
    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="description"></textarea>
    <br><br>

    <button type="submit">Tambah</button>
</form>

<br>

<a href="{{ route('products.index') }}">Kembali</a>

</body>
</html>
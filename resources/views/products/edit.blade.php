<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>

<h1>Edit Produk</h1>

<form method="POST" action="{{ route('products.update', $product->id) }}">
    @csrf
    @method('PUT')

    <label>Nama Produk</label><br>
    <input type="text" name="name" value="{{ $product->name }}" required>
    <br><br>

    <label>Harga Produk</label><br>
    <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>
    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="description">{{ $product->description }}</textarea>
    <br><br>

    <button type="submit">Update</button>
</form>

<br>

<a href="{{ route('products.index') }}">Kembali</a>

</body>
</html>
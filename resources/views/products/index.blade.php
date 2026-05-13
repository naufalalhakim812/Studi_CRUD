<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
</head>
<body>

<h1>Daftar Produk</h1>

<a href="{{ route('products.create') }}">Tambah Produk</a>

@if ($message = Session::get('success'))
    <p style="color: green;">{{ $message }}</p>
@endif

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

    @foreach ($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->price }}</td>
        <td>{{ $product->description }}</td>
        <td>
            <a href="{{ route('products.edit', $product->id) }}">Edit</a>

            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
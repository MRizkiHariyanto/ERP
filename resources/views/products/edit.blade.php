<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container dashboard-container">
        <h2>Edit Barang: {{ $product->name }}</h2>
        <a href="{{ route('products.index') }}" style="float: right;">Kembali ke Daftar Barang</a>
        <hr>

        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama Barang:</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="form-group">
                <label for="sku">SKU (Kode Barang):</label>
                <input type="text" id="sku" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" required>
            </div>
            <div class="form-group">
                <label for="stock">Stok:</label>
                <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
            </div>
            <div class="form-group">
                <label for="price">Harga:</label>
                <input type="text" id="price" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
            </div>
            <button type="submit" class="btn">Perbarui</button>
        </form>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard ERP</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
            <a href="{{ url('/logout') }}" class="logout-btn">Logout</a>
        </div>
        <hr>
        <p>Ini adalah halaman utama dashboard. Di sini nanti kita akan menampilkan informasi penting dari modul-modul lain.</p>
        <p>
            <a href="{{ route('profile') }}">Lihat & Edit Profil</a>
        </p>
        <p>
            <a href="{{ route('products.index') }}">Lihat Daftar Barang</a>
        </p>
    </div>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
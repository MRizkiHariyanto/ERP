<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container dashboard-container">
        <div class="dashboard-header">
            <h2>Profil Pengguna</h2>
            <a href="{{ url('/logout') }}" class="logout-btn">Logout</a>
        </div>
        <hr>

        @if (session('success'))
            <div style="color: green; text-align: center; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif
        
        <form action="{{ route('profile') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama:</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
            </div>
            <button type="submit" class="btn">Perbarui Profil</button>
        </form>

        <p style="margin-top: 20px;"><a href="{{ route('dashboard') }}">Kembali ke Dashboard</a></p>
    </div>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
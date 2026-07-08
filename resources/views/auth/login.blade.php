<!DOCTYPE html>
<html lang="id" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include('partials.theme-toggle')
<div class="container h-100 d-flex align-items-center justify-content-center">
    <div class="card bg-secondary-subtle text-dark p-4 shadow" style="min-width: 360px;">
        <h2 class="text-center mb-4">Masuk</h2>
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first('login') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="mt-3 text-center"><a href="{{ route('register') }}">Belum punya akun? Daftar</a></p>
    </div>
</div>
</body>
</html>


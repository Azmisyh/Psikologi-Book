<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include('partials.theme-toggle')
<div class="container py-4" style="max-width: 640px;">
  <h2>Tambah Kategori</h2>
  <form method="POST" action="{{ route('categories.store') }}">
    @csrf
    <div class="mb-3"><label>Nama</label><input class="form-control" name="name" required></div>
    <div class="mb-3"><label>Deskripsi</label><textarea class="form-control" name="description"></textarea></div>
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-light" href="{{ route('categories.index') }}">Batal</a>
  </form>
</div>
</body>
</html>


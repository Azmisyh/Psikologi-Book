<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include('partials.theme-toggle')
<div class="container py-4" style="max-width: 640px;">
  <h2>Tambah Buku</h2>
  <form method="POST" action="{{ route('books.store') }}">
    @csrf
    <div class="mb-3"><label>Judul</label><input class="form-control" name="title" required></div>
    <div class="mb-3"><label>Penulis</label><input class="form-control" name="author" required></div>
    <div class="mb-3"><label>Penerbit</label><input class="form-control" name="publisher"></div>
    <div class="mb-3"><label>Tahun</label><input class="form-control" name="year"></div>
    <div class="mb-3"><label>Stok</label><input class="form-control" type="number" name="stock" value="1" required></div>
    <div class="mb-3"><label>Kategori</label><select class="form-select" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-light" href="{{ route('books.index') }}">Batal</a>
  </form>
</div>
</body>
</html>


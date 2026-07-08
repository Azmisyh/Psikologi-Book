<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Denda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include('partials.theme-toggle')
<div class="container py-4" style="max-width: 640px;">
  <h2>Tambah Denda</h2>
  <form method="POST" action="{{ route('fines.store') }}">
    @csrf
    <div class="mb-3"><label>Nominal</label><input class="form-control" type="number" name="amount" required></div>
    <div class="mb-3"><label>Status</label><select class="form-select" name="status"><option value="pending">pending</option><option value="paid">paid</option></select></div>
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-light" href="{{ route('fines.index') }}">Batal</a>
  </form>
</div>
</body>
</html>


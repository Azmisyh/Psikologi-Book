<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Denda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include('partials.theme-toggle')
<div class="container py-4" style="max-width: 640px;">
  <h2>Edit Denda</h2>
  <form method="POST" action="{{ route('fines.update', $fine) }}">
    @csrf
    @method('PUT')
    <div class="mb-3"><label>Nominal</label><input class="form-control" type="number" name="amount" value="{{ $fine->amount }}" required></div>
    <div class="mb-3"><label>Status</label><select class="form-select" name="status"><option value="pending" {{ $fine->status == 'pending' ? 'selected' : '' }}>pending</option><option value="paid" {{ $fine->status == 'paid' ? 'selected' : '' }}>paid</option></select></div>
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-light" href="{{ route('fines.index') }}">Batal</a>
  </form>
</div>
</body>
</html>


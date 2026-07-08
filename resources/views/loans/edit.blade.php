<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include('partials.theme-toggle')
<div class="container py-4" style="max-width: 640px;">
  <h2>Edit Peminjaman</h2>
  <form method="POST" action="{{ route('loans.update', $loan) }}">
    @csrf
    @method('PUT')
    <div class="mb-3"><label>Anggota</label><select class="form-select" name="member_id" required>@foreach($members as $member)<option value="{{ $member->id }}" {{ $loan->member_id == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>@endforeach</select></div>
    <div class="mb-3"><label>Buku</label><select class="form-select" name="book_id" required>@foreach($books as $book)<option value="{{ $book->id }}" {{ $loan->book_id == $book->id ? 'selected' : '' }}>{{ $book->title }}</option>@endforeach</select></div>
    <div class="mb-3"><label>Status</label><select class="form-select" name="status" required><option value="borrowed" {{ $loan->status == 'borrowed' ? 'selected' : '' }}>borrowed</option><option value="returned" {{ $loan->status == 'returned' ? 'selected' : '' }}>returned</option></select></div>
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-light" href="{{ route('loans.index') }}">Batal</a>
  </form>
</div>
</body>
</html>


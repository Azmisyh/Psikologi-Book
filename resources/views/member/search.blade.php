@extends('layouts.app')

@section('title','Cari Buku')

@section('content')
<div class="bg-surface shadow-soft p-4 rounded-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Hasil Pencarian</h2>
            <p class="text-muted mb-0">Menampilkan hasil untuk "{{ $query }}".</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('member.portal') }}">Kembali ke Portal</a>
    </div>

    @if($books->isEmpty())
        <div class="alert alert-secondary">Tidak ditemukan buku dengan kata kunci ini.</div>
    @else
        <div class="table-responsive rounded-4 overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td>{{ $book->stock }}</td>
                        <td>
                            <form method="POST" action="{{ route('member.borrow') }}">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <button class="btn btn-sm btn-primary">Pinjam</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $books->links() }}
    @endif
</div>
@endsection

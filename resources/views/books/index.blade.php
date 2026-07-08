@extends('layouts.app')

@section('title','Data Buku')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="mb-1">Data Buku</h2>
        <p class="text-muted mb-0">Kelola koleksi buku dan stok dengan mudah.</p>
    </div>
    <div class="page-actions d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="btn btn-primary" href="{{ route('books.create') }}">Tambah Buku</a>
        <a class="btn btn-success" href="{{ route('export.books.excel') }}">Export Excel</a>
    </div>
</div>
@if(session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif
<div class="table-responsive shadow-soft rounded-4 overflow-hidden">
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
                    <a class="btn btn-sm btn-warning" href="{{ route('books.edit', $book) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('books.destroy', $book) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $books->links() }}
@endsection

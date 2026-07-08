@extends('layouts.app')

@section('title','Kategori Buku')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="mb-1">Kategori Buku</h2>
        <p class="text-muted mb-0">Kelola kategori agar koleksi lebih teratur.</p>
    </div>
    <div class="page-actions d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="btn btn-primary" href="{{ route('categories.create') }}">Tambah Kategori</a>
    </div>
</div>
@if(session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif
<div class="table-responsive shadow-soft rounded-4 overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td>
                    <a class="btn btn-sm btn-warning" href="{{ route('categories.edit', $category) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('categories.destroy', $category) }}">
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
{{ $categories->links() }}
@endsection

@extends('layouts.app')

@section('title','Data Peminjaman')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="mb-1">Data Peminjaman</h2>
        <p class="text-muted mb-0">Pantau status peminjaman buku anggota.</p>
    </div>
    <div class="page-actions d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="btn btn-primary" href="{{ route('loans.create') }}">Tambah Peminjaman</a>
    </div>
</div>
@if(session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif
<div class="table-responsive shadow-soft rounded-4 overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
            <tr>
                <td>{{ $loan->member->name ?? '-' }}</td>
                <td>{{ $loan->book->title ?? '-' }}</td>
                <td>{{ $loan->borrow_date }}</td>
                <td>{{ $loan->status }}</td>
                <td>
                    <a class="btn btn-sm btn-warning" href="{{ route('loans.edit', $loan) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('loans.destroy', $loan) }}">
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
{{ $loans->links() }}
@endsection

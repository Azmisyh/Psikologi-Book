@extends('layouts.app')

@section('title','Data Denda')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="mb-1">Data Denda</h2>
        <p class="text-muted mb-0">Kelola denda dan status pengembalian buku.</p>
    </div>
    <div class="page-actions d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="btn btn-primary" href="{{ route('fines.create') }}">Tambah Denda</a>
    </div>
</div>
@if(session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif
<div class="table-responsive shadow-soft rounded-4 overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Nominal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fines as $fine)
            <tr>
                <td>Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                <td>{{ $fine->status }}</td>
                <td>
                    <a class="btn btn-sm btn-warning" href="{{ route('fines.edit', $fine) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('fines.destroy', $fine) }}">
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
{{ $fines->links() }}
@endsection

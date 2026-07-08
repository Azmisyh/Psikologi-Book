@extends('layouts.app')

@section('title','Portal Member')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="bg-surface shadow-soft p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-start mb-4 gap-3 flex-column flex-md-row">
                <div>
                    <h2 class="mb-1">Halo, {{ $member->name ?? auth()->user()->name }}</h2>
                    <p class="text-muted mb-0">Selamat datang di portal member. Pinjam buku, bayar denda, dan kelola pinjamanmu di sini.</p>
                </div>
                <form class="d-flex gap-2" method="GET" action="{{ route('member.search') }}">
                    <input class="form-control form-control-sm" name="q" placeholder="Cari judul, penulis, kategori" value="" />
                    <button class="btn btn-primary btn-sm">Cari</button>
                </form>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 bg-surface-soft rounded-4">
                        <h5 class="mb-2">Total Buku Tersedia</h5>
                        <p class="display-6 mb-0">{{ $books->total() }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-surface-soft rounded-4">
                        <h5 class="mb-2">Pinjaman Aktif</h5>
                        <p class="display-6 mb-0">{{ $loans->total() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-surface shadow-soft p-4 rounded-4 mt-4">
            <h3 class="mb-3">Daftar Buku Tersedia</h3>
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
        </div>
    </div>
    <div class="col-lg-4">
        <div class="bg-surface shadow-soft p-4 rounded-4 mb-4">
            <h4 class="mb-3">Aktivitas Pinjaman</h4>
            @forelse($loans as $loan)
                <div class="mb-3 p-3 bg-surface-soft rounded-4">
                    <strong>{{ $loan->book->title ?? '-' }}</strong>
                    <p class="mb-1 text-muted">{{ $loan->borrow_date }} · {{ ucfirst($loan->status) }}</p>
                </div>
            @empty
                <p class="text-muted">Belum ada pinjaman aktif.</p>
            @endforelse
        </div>
        <div class="bg-surface shadow-soft p-4 rounded-4">
            <h4 class="mb-3">Denda</h4>
            @forelse($fines as $fine)
                <div class="mb-3 p-3 bg-surface-soft rounded-4 d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <div class="fw-semibold">Rp {{ number_format($fine->amount, 0, ',', '.') }}</div>
                        <div class="text-muted">{{ ucfirst($fine->status) }}</div>
                    </div>
                    @if($fine->status === 'pending')
                        <form method="POST" action="{{ route('member.fine.pay', $fine) }}">
                            @csrf
                            <button class="btn btn-sm btn-success">Bayar</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-muted">Tidak ada denda saat ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

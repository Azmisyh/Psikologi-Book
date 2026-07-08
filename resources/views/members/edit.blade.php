@extends('layouts.app')

@section('title','Edit Anggota')

@section('content')
<div class="mx-auto" style="max-width: 720px;">
    <div class="bg-surface shadow-soft p-4 rounded-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="mb-1">Edit Anggota</h2>
                <p class="text-muted mb-0">Perbarui data anggota perpustakaan.</p>
            </div>
            <a class="btn btn-outline-primary" href="{{ route('members.index') }}">Kembali ke Daftar Anggota</a>
        </div>
        <form method="POST" action="{{ route('members.update', $member) }}">
            @csrf
            @method('PUT')
            <div class="row gy-3">
                <div class="col-12">
                    <label class="form-label">Nama</label>
                    <input class="form-control" name="name" value="{{ $member->name }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input class="form-control" type="email" name="email" value="{{ $member->email }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Telepon</label>
                    <input class="form-control" name="phone" value="{{ $member->phone }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="address" rows="4">{{ $member->address }}</textarea>
                </div>
            </div>
            <div class="mt-4 d-flex flex-wrap gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a class="btn btn-outline-secondary" href="{{ route('members.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection


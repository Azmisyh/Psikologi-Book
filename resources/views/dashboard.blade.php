@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="p-4 bg-surface shadow-soft">
            <h5 class="mb-2">Total Buku</h5>
            <h2>{{ $books }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="p-4 bg-surface shadow-soft">
            <h5 class="mb-2">Total Kategori</h5>
            <h2>{{ $categories }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="p-4 bg-surface shadow-soft">
            <h5 class="mb-2">Total Anggota</h5>
            <h2>{{ $members }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="p-4 bg-surface shadow-soft">
            <h5 class="mb-2">Peminjaman Aktif</h5>
            <h2>{{ $activeLoans }}</h2>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="p-4 bg-surface shadow-soft">
            <h5 class="mb-3">Statistik Ringkas</h5>
            <ul class="mb-0 ps-3 text-muted">
                <li>Jumlah Peminjaman: {{ $loans }}</li>
                <li>Pengembalian: {{ $returned }}</li>
                <li>Total Denda: {{ $fines }}</li>
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="p-4 bg-surface shadow-soft">
            <h5 class="mb-3">Ringkasan Visual</h5>
            <canvas id="chart" height="180"></canvas>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Buku','Kategori','Anggota','Peminjaman'],
        datasets: [{
            label: 'Data',
            data: [{{ $books }}, {{ $categories }}, {{ $members }}, {{ $loans }}],
            backgroundColor: ['#0d6efd', '#198754', '#fd7e14', '#dc3545']
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
@endsection

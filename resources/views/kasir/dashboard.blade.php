@extends('layouts.app')
@section('title', 'Dashboard Kasir — Nyemil Saji')
@section('page-title', 'Dashboard Kasir')

@section('content')
<div class="page-header">
    <h1>Dashboard Kasir</h1>
    <p>Selamat datang, {{ auth()->user()->name }}. Kelola meja dan pesanan pelanggan.</p>
</div>

<!-- Quick Actions -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:24px;">
    <a href="{{ route('kasir.table.grid') }}" class="stat-card lime-card" style="text-decoration:none;display:block;">
        <div class="stat-icon"><i class="fas fa-table-cells"></i></div>
        <div class="stat-value">Meja & Antrian</div>
        <div class="stat-label">Pantau status meja</div>
    </a>
    <a href="{{ route('kasir.order.create') }}" class="stat-card maranara-card" style="text-decoration:none;display:block;">
        <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
        <div class="stat-value">Buat Order</div>
        <div class="stat-label">Catat pesanan baru</div>
    </a>
    <a href="{{ route('kasir.payment.process') }}" class="stat-card salmon-card" style="text-decoration:none;display:block;">
        <div class="stat-icon"><i class="fas fa-cash-register"></i></div>
        <div class="stat-value">Pembayaran</div>
        <div class="stat-label">Proses transaksi</div>
    </a>
    <div class="stat-card olive-card">
        @php $available = \App\Models\Table::where('status', 'Tersedia')->count(); @endphp
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-value">{{ $available }}</div>
        <div class="stat-label">Meja Tersedia</div>
    </div>
</div>

<!-- Ringkasan Status Meja -->
<div class="card">
    <div class="card-title"><i class="fas fa-table-cells" style="color:var(--maranara);margin-right:8px"></i>Ringkasan Status Meja</div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:12px;">
        @php
            $allTables = \App\Models\Table::all();
        @endphp
        @forelse($allTables as $table)
            <div class="table-card {{ $table->status == 'Tersedia' ? 'available' : ($table->status == 'Dipesan' ? 'reserved' : 'occupied') }}" style="cursor:default;">
                <div style="font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:#9a7060;margin-bottom:4px;">Meja</div>
                <div class="table-num" style="font-size:22px;">{{ $table->number }}</div>
                <div style="font-size:11px;color:#9a7060;margin-top:4px;">{{ $table->capacity }} org</div>
            </div>
        @empty
            <p style="color:#9a7060;grid-column:1/-1;text-align:center;padding:16px;">Belum ada meja.</p>
        @endforelse
    </div>
</div>
@endsection
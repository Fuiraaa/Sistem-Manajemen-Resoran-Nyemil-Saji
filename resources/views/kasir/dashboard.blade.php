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
</div>

<!-- Live Tables Preview -->
<livewire:kasir.table-grid />
@endsection
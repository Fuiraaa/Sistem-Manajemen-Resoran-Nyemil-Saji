@extends('layouts.app')
@section('title', 'Dashboard Admin — Nyemil Saji')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan operasional hari ini.</p>
</div>

<!-- Stat Cards -->
<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px,1fr)); gap:16px; margin-bottom:24px;">
    <div class="stat-card maranara-card">
        <div class="stat-icon"><i class="fas fa-chair"></i></div>
        <div class="stat-value">{{ \App\Models\Table::count() }}</div>
        <div class="stat-label">Total Meja</div>
    </div>
    <div class="stat-card lime-card">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-value">{{ \App\Models\Table::where('status', 'Tersedia')->count() }}</div>
        <div class="stat-label">Meja Tersedia</div>
    </div>
    <div class="stat-card salmon-card">
        <div class="stat-icon"><i class="fas fa-fire-burner"></i></div>
        <div class="stat-value">{{ \App\Models\Table::where('status', 'Ditempati')->count() }}</div>
        <div class="stat-label">Meja Ditempati</div>
    </div>
    <div class="stat-card olive-card">
        <div class="stat-icon"><i class="fas fa-bowl-food"></i></div>
        <div class="stat-value">{{ \App\Models\Menu::count() }}</div>
        <div class="stat-label">Total Menu</div>
    </div>
</div>

<!-- Quick Access -->
<div class="card">
    <div class="card-title"><i class="fas fa-bolt" style="color:var(--lime);margin-right:8px"></i>Akses Cepat</div>
    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:12px;">
        <a href="{{ route('admin.table.management') }}" class="quick-link-card" style="background:rgba(142,40,12,0.06);border-color:rgba(142,40,12,0.15);">
            <div style="width:44px;height:44px;background:var(--maranara);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--parmesan);font-size:18px;"><i class="fas fa-chair"></i></div>
            <span>Manajemen Meja</span>
        </a>
        <a href="{{ route('admin.financial.report') }}" class="quick-link-card" style="background:rgba(182,73,38,0.06);border-color:rgba(182,73,38,0.15);">
            <div style="width:44px;height:44px;background:var(--salmon);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:18px;"><i class="fas fa-file-invoice-dollar"></i></div>
            <span>Laporan Keuangan</span>
        </a>
        <a href="{{ route('admin.statistics') }}" class="quick-link-card" style="background:rgba(116,104,3,0.06);border-color:rgba(116,104,3,0.15);">
            <div style="width:44px;height:44px;background:var(--olive);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:18px;"><i class="fas fa-chart-bar"></i></div>
            <span>Statistik</span>
        </a>
        <a href="{{ route('admin.settings') }}" class="quick-link-card" style="background:rgba(166,155,2,0.06);border-color:rgba(166,155,2,0.15);">
            <div style="width:44px;height:44px;background:var(--lime);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:18px;"><i class="fas fa-sliders"></i></div>
            <span>Pengaturan</span>
        </a>
    </div>
</div>

<style>
.quick-link-card {
    display:flex; flex-direction:column; align-items:center; gap:10px;
    padding:20px 16px; border:1.5px solid; border-radius:12px;
    text-decoration:none; transition:all 0.2s;
}
.quick-link-card:hover { transform:translateY(-2px); box-shadow:0 6px 18px rgba(0,0,0,0.1); }
.quick-link-card span { font-size:13px; font-weight:600; color:var(--olive-dark); text-align:center; }
</style>
@endsection
@extends('layouts.app')
@section('title', 'Dashboard Admin — Nyemil Saji')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan operasional hari ini.</p>
</div>

@php
    $lowStockMenus = \App\Models\Menu::with('category')
        ->where('stock', '<', 10)
        ->orderBy('stock')
        ->get();
@endphp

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
    <div class="stat-card olive-card">
        <div class="stat-icon"><i class="fas fa-bowl-food"></i></div>
        <div class="stat-value">{{ \App\Models\Menu::count() }}</div>
        <div class="stat-label">Total Menu</div>
    </div>
    <div class="stat-card salmon-card">
        <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-value" style="color:{{ $lowStockMenus->count() > 0 ? '#dc2626' : 'var(--olive-dark)' }};">
            {{ $lowStockMenus->count() }}
        </div>
        <div class="stat-label">Stok Menipis</div>
    </div>
</div>

<!-- Stock Alert -->
@if($lowStockMenus->count() > 0)
<div class="card" style="margin-bottom:24px;border-left:4px solid #dc2626;">
    <div class="card-title" style="color:#dc2626;">
        <i class="fas fa-bell" style="margin-right:8px;"></i>Peringatan Stok Menipis (&lt; 10 pcs)
    </div>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Kategori</th>
                    <th>Stok Saat Ini</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStockMenus as $menu)
                    <tr>
                        <td style="font-weight:600;color:var(--olive-dark);">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}"
                                     style="width:32px;height:32px;border-radius:6px;object-fit:cover;margin-right:8px;vertical-align:middle;">
                            @else
                                <span style="display:inline-flex;width:32px;height:32px;border-radius:6px;background:#f0e0d0;align-items:center;justify-content:center;margin-right:8px;font-size:12px;color:#9a7060;"><i class="fas fa-image"></i></span>
                            @endif
                            {{ $menu->name }}
                        </td>
                        <td style="color:#9a7060;">{{ $menu->category->name ?? '-' }}</td>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:6px;font-weight:700;font-family:'Roboto Mono',monospace;
                                background:{{ $menu->stock <= 0 ? '#fce4e4' : ($menu->stock < 5 ? '#fff3e0' : '#fff8e1') }};
                                color:{{ $menu->stock <= 0 ? '#dc2626' : ($menu->stock < 5 ? '#e65100' : '#f59e0b') }};">
                                @if($menu->stock <= 0)
                                    <i class="fas fa-times-circle" style="font-size:11px;"></i>
                                @else
                                    <i class="fas fa-box" style="font-size:11px;"></i>
                                @endif
                                {{ $menu->stock }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.menu.management') }}"
                               class="btn btn-primary" style="padding:6px 14px;font-size:12px;">
                                <i class="fas fa-plus"></i> Tambah Stok
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<style>
    .data-table{width:100%;border-collapse:collapse;font-size:13px;}
    .data-table th{padding:10px 12px;text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#9a7060;border-bottom:2px solid #f0e0d0;}
    .data-table td{padding:10px 12px;border-bottom:1px solid #f5ebe0;}
    .data-table tr:last-child td{border-bottom:none;}
</style>
@endsection

@extends('layouts.app')
@section('title', 'Dashboard Koki — Nyemil Saji')
@section('page-title', 'Dashboard Koki')

@section('content')
<div class="page-header">
    <h1>Dashboard Koki</h1>
    <p>Selamat datang, {{ auth()->user()->name }}. Pantau dan proses pesanan dapur.</p>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:24px;">
    <a href="{{ route('koki.kitchen') }}" class="stat-card maranara-card" style="text-decoration:none;display:block;">
        <div class="stat-icon"><i class="fas fa-fire-burner"></i></div>
        <div class="stat-value">Kitchen Display</div>
        <div class="stat-label">Monitor pesanan masuk</div>
    </a>
</div>

<livewire:koki.kitchen-display />
@endsection

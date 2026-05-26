@extends('layouts.app')

@section('title', 'Admin Dashboard - Toko Sendal Zahra')
@section('header', 'Dashboard Overview')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        padding: 1.5rem;
        border-radius: 1rem;
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        display: flex;
        align-items: center;
        gap: 1.5rem;
        transition: transform 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px -10px rgba(0,0,0,0.5);
    }
    
    .stat-icon {
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .stat-info h3 {
        font-size: 0.9rem;
        color: var(--gray);
        margin-bottom: 0.25rem;
    }
    
    .stat-info p {
        font-size: 1.5rem;
        font-weight: 700;
    }
</style>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(79, 70, 229, 0.1); color: #818cf8;">
            <i class="fa-solid fa-box-open"></i>
        </div>
        <div class="stat-info">
            <h3>Total Produk</h3>
            <p>{{ number_format($totalProducts) }}</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #34d399;">
            <i class="fa-solid fa-money-bill-wave"></i>
        </div>
        <div class="stat-info">
            <h3>Total Penjualan</h3>
            <p>Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #f87171;">
            <i class="fa-solid fa-dolly"></i>
        </div>
        <div class="stat-info">
            <h3>Pengeluaran Restock</h3>
            <p>Rp {{ number_format($totalRestocks, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<div class="card">
    <h2 style="margin-bottom: 1rem; font-size: 1.2rem;">Quick Actions</h2>
    <div style="display: flex; gap: 1rem;">
        <a href="{{ route('admin.products') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Produk</a>
        <a href="{{ route('admin.restocks') }}" class="btn btn-secondary"><i class="fa-solid fa-truck-loading"></i> Restock Barang</a>
        <a href="{{ route('kasir.index') }}" target="_blank" class="btn" style="background: var(--dark); border: 1px solid var(--glass-border); color: white;"><i class="fa-solid fa-cash-register"></i> Buka Kasir</a>
    </div>
</div>
@endsection

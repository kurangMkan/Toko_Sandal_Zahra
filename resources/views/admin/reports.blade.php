@extends('layouts.app')

@section('title', 'Laporan Keuangan - Toko Sendal Zahra')
@section('header', 'Laporan Keuangan')

@section('content')
<style>
    .report-tabs {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--glass-border);
        padding-bottom: 1rem;
    }
    .tab-btn {
        background: transparent;
        color: var(--gray);
        border: none;
        padding: 0.5rem 1rem;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        position: relative;
    }
    .tab-btn.active {
        color: white;
    }
    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1rem;
        left: 0;
        width: 100%;
        height: 2px;
        background: var(--primary);
    }
    .tab-content { display: none; }
    .tab-content.active { display: block; }
</style>

<!-- Form Filter Tanggal -->
<form action="{{ request()->url() }}" method="GET" style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap; margin-bottom: 1.5rem; background: var(--glass-bg); border: 1px solid var(--glass-border); padding: 1.25rem; border-radius: 1rem; backdrop-filter: blur(10px);">
    <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 180px;">
        <label for="start_date" style="color: var(--gray); font-size: 0.85rem; margin-bottom: 0.5rem; font-weight: 500;">Tanggal Mulai</label>
        <input type="date" id="start_date" name="start_date" class="form-control" value="{{ $startDate ?? '' }}" style="background: rgba(0,0,0,0.3); border-color: var(--glass-border);">
    </div>
    <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 180px;">
        <label for="end_date" style="color: var(--gray); font-size: 0.85rem; margin-bottom: 0.5rem; font-weight: 500;">Tanggal Selesai</label>
        <input type="date" id="end_date" name="end_date" class="form-control" value="{{ $endDate ?? '' }}" style="background: rgba(0,0,0,0.3); border-color: var(--glass-border);">
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.25rem;">
            <i class="fa-solid fa-filter"></i> Filter
        </button>
        @if($startDate || $endDate)
            <a href="{{ request()->url() }}" class="btn btn-danger" style="padding: 0.75rem 1.25rem;">
                <i class="fa-solid fa-xmark"></i> Reset
            </a>
        @endif
    </div>
</form>

<div class="card">
    <div class="report-tabs">
        <button class="tab-btn active" onclick="showTab('sales')">Riwayat Penjualan (Pemasukan)</button>
        <button class="tab-btn" onclick="showTab('restocks')">Riwayat Restock (Pengeluaran)</button>
    </div>

    <!-- Tab Penjualan -->
    <div id="sales" class="tab-content active">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <span style="color: var(--gray); font-size: 0.95rem;">Daftar transaksi penjualan yang masuk.</span>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.reports.print') : route('kasir.reports.print') }}?type=sales&start_date={{ $startDate ?? '' }}&end_date={{ $endDate ?? '' }}" target="_blank" class="btn btn-secondary" style="background: linear-gradient(135deg, #10b981, #059669); border: none;">
                <i class="fa-solid fa-print"></i> Cetak PDF Penjualan
            </a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Item Terjual</th>
                        <th>Total Pemasukan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td>#TRX-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <ul style="list-style-type: none; margin:0; padding:0; font-size: 0.9rem; color: #cbd5e1;">
                                @foreach($sale->items as $item)
                                    <li>{{ $item->product->name ?? 'Produk Dihapus' }} (x{{ $item->quantity }}) - Rp {{ number_format($item->subtotal, 0, ',', '.') }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td style="color: #34d399; font-weight: 700;">+ Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--gray); padding: 2rem;">Belum ada data penjualan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tab Restock -->
    <div id="restocks" class="tab-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <span style="color: var(--gray); font-size: 0.95rem;">Daftar transaksi pengadaan stok produk.</span>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.reports.print') : route('kasir.reports.print') }}?type=restocks&start_date={{ $startDate ?? '' }}&end_date={{ $endDate ?? '' }}" target="_blank" class="btn btn-secondary" style="background: linear-gradient(135deg, #f59e0b, #d97706); border: none;">
                <i class="fa-solid fa-print"></i> Cetak PDF Restock
            </a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total Pengeluaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($restocks as $restock)
                    <tr>
                        <td>{{ $restock->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $restock->product->name ?? 'Produk Dihapus' }}</td>
                        <td>{{ $restock->quantity }} unit</td>
                        <td style="color: #f87171; font-weight: 700;">- Rp {{ number_format($restock->total_cost, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--gray); padding: 2rem;">Belum ada data pengeluaran restock.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function showTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    
    document.getElementById(tabId).classList.add('active');
    event.currentTarget.classList.add('active');
}
</script>
@endsection

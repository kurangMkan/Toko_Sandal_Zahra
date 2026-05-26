@extends('layouts.app')

@section('title', 'Restock Barang - Toko Sendal Zahra')
@section('header', 'Restock Barang')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
    <!-- Form Restock -->
    <div class="card" style="height: fit-content;">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.2rem;">Input Barang Masuk</h2>
        <form action="{{ route('admin.restocks.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="product_id">Pilih Produk</label>
                <select id="product_id" name="product_id" class="form-control" required style="background-color: var(--darker);" onchange="updateSizes()">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} (Total Stok: {{ $product->total_stock }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="size">Pilih Ukuran</label>
                <select id="size" name="size" class="form-control" style="background-color: var(--darker);">
                    <option value="">-- Pilih Ukuran --</option>
                </select>
            </div>
            <div class="form-group">
                <label for="quantity">Jumlah Masuk</label>
                <input type="number" id="quantity" name="quantity" class="form-control" required min="1" placeholder="0">
            </div>
            <div class="form-group">
                <label for="cost_per_item">Harga Beli Satuan (Rp)</label>
                <input type="number" id="cost_per_item" name="cost_per_item" class="form-control" required min="0" placeholder="0">
                <small style="color: var(--gray); margin-top: 0.5rem; display: block;">Total biaya akan dihitung otomatis.</small>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <i class="fa-solid fa-check"></i> Proses Restock
            </button>
        </form>
    </div>

    <script>
        const productSizes = {
            @foreach($products as $product)
            '{{ $product->id }}': [
                @foreach($product->sizes as $ps)
                { size: '{{ $ps->size }}', stock: {{ $ps->stock }} },
                @endforeach
            ],
            @endforeach
        };

        function updateSizes() {
            const pid = document.getElementById('product_id').value;
            const sizeSelect = document.getElementById('size');
            sizeSelect.innerHTML = '<option value="">-- Pilih Ukuran (Opsional jika tanpa ukuran) --</option>';
            
            if(pid && productSizes[pid]) {
                productSizes[pid].forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.size;
                    opt.textContent = `${s.size} (Stok Saat Ini: ${s.stock})`;
                    sizeSelect.appendChild(opt);
                });
            }
        }
    </script>

    <!-- Tabel Riwayat Restock -->
    <div class="card">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.2rem;">Riwayat Restock Terakhir</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Harga Beli</th>
                        <th>Total Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($restocks as $restock)
                    <tr>
                        <td>{{ $restock->created_at->format('d/m/Y H:i') }}</td>
                        <td style="font-weight: 500;">
                            {{ $restock->product->name ?? 'Produk Dihapus' }}
                            @if($restock->size)
                                <br><span style="font-size: 0.8rem; color: var(--gray);">Ukuran: {{ $restock->size }}</span>
                            @endif
                        </td>
                        <td><span class="badge badge-success">+{{ $restock->quantity }}</span></td>
                        <td>Rp {{ number_format($restock->cost_per_item, 0, ',', '.') }}</td>
                        <td style="color: #f87171; font-weight: 500;">- Rp {{ number_format($restock->total_cost, 0, ',', '.') }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.restocks.edit', $restock) }}" class="btn btn-secondary" style="padding: 0.4rem 0.75rem; font-size: 0.8rem; background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2);">
                                    <i class="fa-solid fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.restocks.destroy', $restock) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus restock ini? Stok produk akan otomatis disesuaikan kembali.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--gray); padding: 2rem;">Belum ada riwayat restock.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

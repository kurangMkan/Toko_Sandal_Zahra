@extends('layouts.app')

@section('title', 'Edit Restock - Toko Sendal Zahra')
@section('header', 'Edit Restock')

@section('content')
<div style="max-width: 600px;">
    <div class="card">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.2rem;">Edit Data Restock</h2>
        <form action="{{ route('admin.restocks.update', $restock) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="product_id">Pilih Produk</label>
                <select id="product_id" name="product_id" class="form-control" required style="background-color: var(--darker);" onchange="updateSizes()">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ $restock->product_id == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} (Total Stok: {{ $product->total_stock }})
                        </option>
                    @endforeach
                </select>
                <small style="color: var(--gray); margin-top: 0.5rem; display: block;">Perhatian: Mengubah data restock akan otomatis menyesuaikan stok produk.</small>
            </div>
            <div class="form-group">
                <label for="size">Pilih Ukuran</label>
                <select id="size" name="size" class="form-control" style="background-color: var(--darker);">
                    <option value="">-- Pilih Ukuran --</option>
                </select>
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
                    const currentSize = '{{ $restock->size }}';
                    sizeSelect.innerHTML = '<option value="">-- Pilih Ukuran (Opsional jika tanpa ukuran) --</option>';
                    
                    if(pid && productSizes[pid]) {
                        productSizes[pid].forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.size;
                            opt.textContent = `${s.size} (Stok Saat Ini: ${s.stock})`;
                            if (s.size === currentSize && pid == '{{ $restock->product_id }}') {
                                opt.selected = true;
                            }
                            sizeSelect.appendChild(opt);
                        });
                    }
                }
                
                // Initialize sizes on page load
                window.addEventListener('DOMContentLoaded', updateSizes);
            </script>
            <div class="form-group">
                <label for="quantity">Jumlah Masuk</label>
                <input type="number" id="quantity" name="quantity" class="form-control" required min="1" value="{{ old('quantity', $restock->quantity) }}">
            </div>
            <div class="form-group">
                <label for="cost_per_item">Harga Beli Satuan (Rp)</label>
                <input type="number" id="cost_per_item" name="cost_per_item" class="form-control" required min="0" value="{{ old('cost_per_item', $restock->cost_per_item) }}">
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.restocks') }}" class="btn" style="background: transparent; color: var(--gray); border: 1px solid var(--glass-border); flex: 1; justify-content: center;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

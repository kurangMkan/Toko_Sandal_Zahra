@extends('layouts.app')

@section('title', 'Edit Produk - Toko Sendal Zahra')
@section('header', 'Edit Produk')

@section('content')
<div style="max-width: 600px;">
    <div class="card">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.2rem;">Edit Data Produk</h2>
        <form action="{{ route('admin.products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama Sandal/Sepatu</label>
                <input type="text" id="name" name="name" class="form-control" required value="{{ old('name', $product->name) }}">
            </div>
            <div class="form-group">
                <label for="category">Kategori</label>
                <input type="text" id="category" name="category" class="form-control" value="{{ old('category', $product->category) }}">
            </div>
            <div class="form-group">
                <label>Ukuran & Stok</label>
                <div id="sizes-container" style="display: flex; flex-direction: column; gap: 0.5rem;">
                    @foreach($product->sizes as $ps)
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" name="sizes[]" class="form-control" value="{{ $ps->size }}" placeholder="Ukuran (mis. 38)" required>
                        <input type="number" name="stocks[]" class="form-control" value="{{ $ps->stock }}" placeholder="Stok" min="0" required>
                        <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()" style="padding: 0.5rem;">-</button>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-secondary" onclick="addSizeRow()" style="margin-top: 0.5rem; padding: 0.5rem; font-size: 0.8rem;">+ Tambah Ukuran</button>
            </div>
            <div class="form-group">
                <label for="price">Harga Jual (Rp)</label>
                <input type="number" id="price" name="price" class="form-control" required min="0" value="{{ old('price', $product->price) }}">
            </div>
            
            <script>
                function addSizeRow() {
                    const container = document.getElementById('sizes-container');
                    const row = document.createElement('div');
                    row.style.display = 'flex';
                    row.style.gap = '0.5rem';
                    row.innerHTML = `
                        <input type="text" name="sizes[]" class="form-control" placeholder="Ukuran (mis. 38)" required>
                        <input type="number" name="stocks[]" class="form-control" placeholder="Stok" min="0" required>
                        <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()" style="padding: 0.5rem;">-</button>
                    `;
                    container.appendChild(row);
                }
            </script>
            
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.products') }}" class="btn" style="background: transparent; color: var(--gray); border: 1px solid var(--glass-border); flex: 1; justify-content: center;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

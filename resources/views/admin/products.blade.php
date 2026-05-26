@extends('layouts.app')

@section('title', 'Inventaris Produk - Toko Sendal Zahra')
@section('header', 'Inventaris Produk')

@section('content')
<div style="display: grid; grid-template-columns: {{ auth()->user()->isAdmin() ? '1fr 2fr' : '1fr' }}; gap: 1.5rem;">
    <!-- Form Tambah Produk -->
    @if(auth()->user()->isAdmin())
    <div class="card" style="height: fit-content;">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.2rem;">Tambah Produk Baru</h2>
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama Sandal/Sepatu</label>
                <input type="text" id="name" name="name" class="form-control" required placeholder="Contoh: Sandal Gunung Zahra">
            </div>
            <div class="form-group">
                <label for="category">Kategori</label>
                <input type="text" id="category" name="category" class="form-control" placeholder="Contoh: Pria, Wanita, Anak">
            </div>
            <div class="form-group">
                <label>Ukuran & Stok</label>
                <div id="sizes-container" style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" name="sizes[]" class="form-control" placeholder="Ukuran (mis. 38)" required>
                        <input type="number" name="stocks[]" class="form-control" placeholder="Stok" min="0" required>
                        <button type="button" class="btn btn-secondary" onclick="addSizeRow()" style="padding: 0.5rem;">+</button>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="price">Harga Jual (Rp)</label>
                <input type="number" id="price" name="price" class="form-control" required min="0" placeholder="0">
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
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <i class="fa-solid fa-save"></i> Simpan Produk
            </button>
        </form>
    </div>
    @endif

    <!-- Tabel Daftar Produk -->
    <div class="card">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.2rem;">Daftar Produk</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        @if(auth()->user()->isAdmin())
                        <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td style="font-weight: 500;">{{ $product->name }}</td>
                        <td><span class="badge" style="background: var(--glass-bg);">{{ $product->category ?? '-' }}</span></td>
                        <td>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.25rem;">
                                @foreach($product->sizes as $ps)
                                    <span class="badge" style="background: var(--glass-bg); font-size: 0.75rem;">
                                        {{ $ps->size }} ({{ $ps->stock }})
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            @php $totalStock = $product->sizes->sum('stock'); @endphp
                            @if($totalStock > 10)
                                <span class="badge badge-success">{{ $totalStock }}</span>
                            @elseif($totalStock > 0)
                                <span class="badge badge-warning">{{ $totalStock }}</span>
                            @else
                                <span class="badge badge-danger">Habis</span>
                            @endif
                        </td>
                        @if(auth()->user()->isAdmin())
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-secondary" style="padding: 0.4rem 0.75rem; font-size: 0.8rem; background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2);">
                                    <i class="fa-solid fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? '6' : '5' }}" style="text-align: center; color: var(--gray); padding: 2rem;">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

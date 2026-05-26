@extends('layouts.app')

@section('title', 'Kasir - Toko Sendal Zahra')
@section('header', 'Sistem Kasir Zahra')

@section('content')
<style>
    .pos-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        height: calc(100vh - 150px);
    }
    
    .products-area {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: 1rem;
        padding: 1.5rem;
        overflow-y: auto;
    }
    
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1rem;
    }
    
    .product-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 0.75rem;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .product-card:hover {
        background: rgba(79, 70, 229, 0.1);
        border-color: rgba(79, 70, 229, 0.3);
        transform: translateY(-2px);
    }
    
    .product-name {
        font-weight: 600;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }
    
    .product-price {
        color: #34d399;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .product-stock {
        font-size: 0.8rem;
        color: var(--gray);
    }

    .cart-area {
        background: var(--darker);
        border: 1px solid var(--glass-border);
        border-radius: 1rem;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    
    .cart-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--glass-border);
        font-weight: 700;
        font-size: 1.2rem;
        display: flex;
        justify-content: space-between;
    }
    
    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
    }
    
    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: rgba(255,255,255,0.02);
        border-radius: 0.5rem;
        margin-bottom: 0.5rem;
    }
    
    .cart-item-info h4 {
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }
    
    .cart-item-info p {
        color: #34d399;
        font-size: 0.85rem;
    }
    
    .cart-qty-ctrl {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--dark);
        border-radius: 2rem;
        padding: 0.25rem;
    }
    
    .qty-btn {
        width: 1.75rem;
        height: 1.75rem;
        border-radius: 50%;
        border: none;
        background: var(--glass-bg);
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .qty-btn:hover { background: var(--primary); }
    
    .cart-summary {
        padding: 1.5rem;
        background: rgba(0,0,0,0.2);
        border-top: 1px solid var(--glass-border);
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        font-size: 1.1rem;
    }
    .summary-row.total {
        font-size: 1.5rem;
        font-weight: 700;
        color: #34d399;
        margin-bottom: 1.5rem;
        padding-top: 0.75rem;
        border-top: 1px dashed var(--glass-border);
    }
</style>

<div class="pos-container">
    <!-- Area Produk -->
    <div class="products-area">
        <h3 style="margin-bottom: 1.5rem;"><i class="fa-solid fa-th"></i> Pilih Produk</h3>
        <div class="product-grid">
            @forelse($products as $product)
                <div class="product-card">
                    <div>
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    </div>
                    <div style="margin-top: 1rem;">
                        <div style="font-size: 0.8rem; color: var(--gray); margin-bottom: 0.5rem;">Pilih Ukuran:</div>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        @foreach($product->sizes as $ps)
                            @if($ps->stock > 0)
                            <button type="button" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 0.5rem;" onclick="addToCart('{{ $product->id }}_{{ $ps->size }}', {{ $product->id }}, '{{ addslashes($product->name) }}', '{{ $ps->size }}', {{ $product->price }}, {{ $ps->stock }})">
                                {{ $ps->size }} <span style="opacity: 0.5; font-size: 0.7rem; margin-left: 2px;">({{ $ps->stock }})</span>
                            </button>
                            @endif
                        @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1/-1; text-align: center; color: var(--gray); padding: 3rem;">
                    Belum ada produk atau stok habis. Silakan tambah di Admin.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Area Keranjang -->
    <div class="cart-area">
        <div class="cart-header">
            <span><i class="fa-solid fa-shopping-cart"></i> Keranjang</span>
            <span id="cart-count" class="badge badge-warning">0</span>
        </div>
        
        <div id="empty-cart-msg" style="text-align: center; color: var(--gray); padding: 3rem 1rem; flex: 1;">
            <i class="fa-solid fa-cart-arrow-down" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>Keranjang masih kosong</p>
        </div>
        
        <div class="cart-items" id="cart-items" style="display: none;">
            <!-- Items will be injected here via JS -->
        </div>
        
        <div class="cart-summary">
            <div class="summary-row total">
                <span>Total</span>
                <span id="cart-total">Rp 0</span>
            </div>
            
            <form action="{{ route('kasir.checkout') }}" method="POST" id="checkout-form">
                @csrf
                <input type="hidden" name="cart" id="cart-data-input">
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem; font-size: 1.1rem; border-radius: 0.75rem;" id="checkout-btn" disabled>
                    <i class="fa-solid fa-check-circle"></i> Proses Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    let cart = [];

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    function addToCart(cartId, id, name, size, price, maxStock) {
        const existingItem = cart.find(item => item.cartId === cartId);
        
        if (existingItem) {
            if (existingItem.quantity < maxStock) {
                existingItem.quantity += 1;
            } else {
                alert('Stok tidak mencukupi!');
            }
        } else {
            cart.push({
                cartId: cartId,
                id: id,
                name: name,
                size: size,
                price: price,
                quantity: 1,
                maxStock: maxStock
            });
        }
        
        renderCart();
    }

    function updateTotalsOnly() {
        const cartCount = document.getElementById('cart-count');
        const cartTotal = document.getElementById('cart-total');
        const checkoutBtn = document.getElementById('checkout-btn');
        const cartDataInput = document.getElementById('cart-data-input');
        
        let total = 0;
        let count = 0;
        
        cart.forEach(item => {
            const subtotal = item.price * item.quantity;
            total += subtotal;
            count += item.quantity;
            
            const subtotalEl = document.getElementById(`subtotal-${item.cartId}`);
            const qtyTextEl = document.getElementById(`qty-text-${item.cartId}`);
            if(subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
            if(qtyTextEl) qtyTextEl.textContent = `${formatRupiah(item.price)} x ${item.quantity}`;
        });
        
        if (cartCount) cartCount.textContent = count;
        if (cartTotal) cartTotal.textContent = formatRupiah(total);
        if (cartDataInput) cartDataInput.value = JSON.stringify(cart);
        if (checkoutBtn) checkoutBtn.disabled = cart.length === 0;
    }

    function updateQty(cartId, change) {
        const itemIndex = cart.findIndex(item => item.cartId === cartId);
        if (itemIndex > -1) {
            const item = cart[itemIndex];
            
            const inputEl = document.querySelector(`input[data-cartid="${cartId}"]`);
            if (inputEl) {
                let currentVal = parseInt(inputEl.value);
                if (!isNaN(currentVal) && currentVal > 0) {
                    item.quantity = currentVal;
                }
            }

            const newQty = item.quantity + change;
            
            if (newQty <= 0) {
                cart.splice(itemIndex, 1);
                renderCart();
            } else if (newQty > item.maxStock) {
                alert('Stok tidak mencukupi!');
            } else {
                item.quantity = newQty;
                if (inputEl) inputEl.value = newQty;
                updateTotalsOnly();
            }
        }
    }

    function setQty(cartId, val) {
        const itemIndex = cart.findIndex(item => item.cartId === cartId);
        if (itemIndex > -1) {
            const item = cart[itemIndex];
            let newQty = parseInt(val);
            
            if (isNaN(newQty) || newQty <= 0) {
                return; // Wait for valid input
            }
            if (newQty > item.maxStock) {
                alert('Stok tidak mencukupi!');
                newQty = item.maxStock;
                const inputEl = document.querySelector(`input[data-cartid="${cartId}"]`);
                if (inputEl) inputEl.value = newQty;
            }
            
            item.quantity = newQty;
            updateTotalsOnly();
        }
    }

    function handleInputBlur(cartId, val) {
        const itemIndex = cart.findIndex(item => item.cartId === cartId);
        if (itemIndex > -1) {
            const item = cart[itemIndex];
            let newQty = parseInt(val);
            if (isNaN(newQty) || newQty <= 0) {
                cart.splice(itemIndex, 1);
                renderCart();
            }
        }
    }

    function renderCart() {
        const cartItemsContainer = document.getElementById('cart-items');
        const emptyMsg = document.getElementById('empty-cart-msg');
        const checkoutBtn = document.getElementById('checkout-btn');
        
        if (cart.length === 0) {
            if(emptyMsg) emptyMsg.style.display = 'block';
            if(cartItemsContainer) cartItemsContainer.style.display = 'none';
            if(cartItemsContainer) cartItemsContainer.innerHTML = '';
            if(checkoutBtn) checkoutBtn.disabled = true;
            updateTotalsOnly();
        } else {
            if(emptyMsg) emptyMsg.style.display = 'none';
            if(cartItemsContainer) cartItemsContainer.style.display = 'block';
            if(cartItemsContainer) cartItemsContainer.innerHTML = '';
            
            cart.forEach(item => {
                const subtotal = item.price * item.quantity;
                const itemEl = document.createElement('div');
                itemEl.className = 'cart-item';
                itemEl.innerHTML = `
                    <div class="cart-item-info">
                        <h4>${item.name} <span style="color:var(--gray); font-weight:normal; font-size:0.8rem;">(${item.size})</span></h4>
                        <p id="qty-text-${item.cartId}" style="color: #cbd5e1; font-size: 0.8rem;">${formatRupiah(item.price)} x ${item.quantity}</p>
                        <p id="subtotal-${item.cartId}" style="color: #34d399; font-weight: 700; margin-top: 0.25rem;">${formatRupiah(subtotal)}</p>
                    </div>
                    <div class="cart-qty-ctrl">
                        <button type="button" class="qty-btn" onclick="updateQty('${item.cartId}', -1)"><i class="fa-solid fa-minus" style="font-size:0.7rem;"></i></button>
                        <input type="number" data-cartid="${item.cartId}" value="${item.quantity}" min="1" max="${item.maxStock}" oninput="setQty('${item.cartId}', this.value)" onblur="handleInputBlur('${item.cartId}', this.value)" style="width: 2.5rem; text-align: center; background: transparent; border: 1px solid rgba(255,255,255,0.2); color: white; font-weight: 600; border-radius: 0.25rem; -moz-appearance: textfield;">
                        <button type="button" class="qty-btn" onclick="updateQty('${item.cartId}', 1)"><i class="fa-solid fa-plus" style="font-size:0.7rem;"></i></button>
                    </div>
                `;
                cartItemsContainer.appendChild(itemEl);
            });
            updateTotalsOnly();
        }
    }
</script>
@endsection

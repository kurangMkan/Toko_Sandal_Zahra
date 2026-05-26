<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Sendal Zahra')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #10b981;
            --danger: #ef4444;
            --dark: #0f172a;
            --darker: #020617;
            --light: #f8fafc;
            --gray: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--dark);
            color: var(--light);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background-color: var(--darker);
            border-right: 1px solid var(--glass-border);
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 10;
        }

        .brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 3rem;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-item {
            text-decoration: none;
            color: var(--gray);
            padding: 1rem 1.25rem;
            border-radius: 0.75rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-item:hover, .nav-item.active {
            background: var(--glass-bg);
            color: white;
            transform: translateX(5px);
        }

        .nav-item.active {
            border-left: 4px solid var(--primary);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
            background: radial-gradient(circle at top right, rgba(79, 70, 229, 0.1), transparent 40%),
                        radial-gradient(circle at bottom left, rgba(168, 85, 247, 0.05), transparent 40%);
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
        }

        /* Cards & Glassmorphism */
        .card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 1rem;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Forms & Inputs */
        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gray);
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            background: rgba(0,0,0,0.2);
            border: 1px solid var(--glass-border);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            outline: none;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-hover); transform: translateY(-2px); }
        .btn-secondary { background: var(--secondary); color: white; }
        .btn-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.2); }
        .btn-danger:hover { background: var(--danger); color: white; }

        /* Tables */
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--glass-border); }
        th { color: var(--gray); font-weight: 500; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; }
        tr:hover { background: rgba(255, 255, 255, 0.02); }

        .badge { padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.8rem; font-weight: 500; }
        .badge-success { background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.2); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }

        /* Alerts */
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem; }
        .alert-success { background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    @if(!isset($hideSidebar))
    <aside class="sidebar">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.index') : route('kasir.index') }}" class="brand">
            <i class="fa-solid fa-shoe-prints"></i>
            Zahra Shoes
        </a>
        
        <nav>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.index') }}" class="nav-item {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i> Dashboard
                </a>
                <a href="{{ route('admin.products') }}" class="nav-item {{ request()->routeIs('admin.products') ? 'active' : '' }}">
                    <i class="fa-solid fa-box"></i> Inventaris Produk
                </a>
                <a href="{{ route('admin.restocks') }}" class="nav-item {{ request()->routeIs('admin.restocks') ? 'active' : '' }}">
                    <i class="fa-solid fa-truck-loading"></i> Restock Barang
                </a>
                <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i> Laporan Keuangan
                </a>
                <div style="margin-top: 2rem; border-top: 1px solid var(--glass-border); padding-top: 1rem;">
                    <a href="{{ route('kasir.index') }}" class="nav-item" target="_blank">
                        <i class="fa-solid fa-cash-register"></i> Ke Kasir
                    </a>
                </div>
            @else
                <!-- Kasir Sidebar Links -->
                <a href="{{ route('kasir.index') }}" class="nav-item {{ request()->routeIs('kasir.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-cash-register"></i> Transaksi Kasir
                </a>
                <a href="{{ route('kasir.stock') }}" class="nav-item {{ request()->routeIs('kasir.stock') ? 'active' : '' }}">
                    <i class="fa-solid fa-box"></i> Cek Stok Barang
                </a>
                <a href="{{ route('kasir.reports') }}" class="nav-item {{ request()->routeIs('kasir.reports') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i> Laporan Keuangan
                </a>
            @endif
            
            <div style="margin-top: 1rem;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-item" style="width: 100%; background: transparent; border: none; cursor: pointer; text-align: left; color: #f87171;">
                        <i class="fa-solid fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </nav>
    </aside>
    @endif

    <main class="main-content" style="{{ isset($hideSidebar) ? 'margin-left: 0;' : '' }}">
        <div class="header-top">
            <h1 class="page-title">@yield('header', 'Dashboard')</h1>
            <div class="user-profile" style="display: flex; align-items: center; gap: 1rem; background: var(--glass-bg); padding: 0.5rem 1rem; border-radius: 2rem; border: 1px solid var(--glass-border);">
                <i class="fa-solid fa-user-circle" style="font-size: 1.5rem; color: var(--primary);"></i>
                <span style="font-weight: 500; font-size: 0.9rem;">
                    {{ auth()->check() ? auth()->user()->name : 'Guest' }}
                    <small style="display: block; color: var(--gray); font-size: 0.75rem; text-transform: uppercase;">
                        {{ auth()->check() ? auth()->user()->role : '' }}
                    </small>
                </span>
                
                @if(isset($hideSidebar))
                    <!-- Show logout explicitly if sidebar is hidden -->
                    <form action="{{ route('logout') }}" method="POST" style="margin-left: 1rem; border-left: 1px solid var(--glass-border); padding-left: 1rem;">
                        @csrf
                        <button type="submit" style="background: transparent; border: none; color: #f87171; cursor: pointer; font-size: 1.2rem;" title="Logout">
                            <i class="fa-solid fa-sign-out-alt"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if(auth()->check() && isset($lowStockSizes) && $lowStockSizes->count() > 0)
            <div class="alert" style="background: rgba(245, 158, 11, 0.1); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.2); display: flex; flex-direction: column; align-items: flex-start; gap: 0.5rem; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; font-weight: 600; font-size: 1rem;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.1rem;"></i>
                    Peringatan: Stok Menipis! Harap segera melakukan restock.
                </div>
                <ul style="margin: 0; padding-left: 1.75rem; font-size: 0.9rem; list-style-type: disc;">
                    @foreach($lowStockSizes as $item)
                        @if($item->product)
                            <li>Stok produk <strong>{{ $item->product->name }}</strong> (Ukuran: <strong>{{ $item->size }}</strong>) tersisa <strong>{{ $item->stock }}</strong> unit!</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-triangle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @yield('scripts')
</body>
</html>

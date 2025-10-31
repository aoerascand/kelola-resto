<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Sistem Kasir Restoran</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Kustom -->
    <style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #F2E8CF;
    }

    /* === SIDEBAR === */
    .sidebar {
        min-height: 100vh;
        background: linear-gradient(180deg, #4B2E05 0%, #2E1E0F 100%);
        padding-top: 20px;
        box-shadow: 2px 0 15px rgba(0,0,0,0.25);
    }

    .sidebar .nav-link {
        color: #F2E8CF;
        padding: 12px 20px;
        border-radius: 8px;
        margin: 6px 12px;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .sidebar .nav-link:hover {
        background: linear-gradient(135deg, #C19A6B, #8B5E3C);
        color: #fff;
        transform: translateX(6px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .sidebar .nav-link.active {
        background: linear-gradient(135deg, #8B5E3C, #C19A6B);
        color: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    /* === MAIN CONTENT === */
    .main-content {
        padding-top: 20px;
        background-color: #F2E8CF;
    }

    /* === NAVBAR === */
    .navbar {
        background: linear-gradient(135deg, #4B2E05, #2E1E0F) !important;
        box-shadow: 0 2px 15px rgba(0,0,0,0.3);
    }

    .navbar-brand {
        font-weight: 600;
        color: #F2E8CF !important;
        font-size: 1.3rem;
        letter-spacing: 0.5px;
    }

    .navbar-brand:hover {
        color: #C19A6B !important;
    }

    .navbar-nav .nav-link {
        color: #F2E8CF !important;
    }

    .navbar-nav .nav-link:hover {
        color: #C19A6B !important;
    }

    /* === USER INFO === */
    .user-info {
        background: rgba(255, 255, 255, 0.05);
        padding: 15px;
        border-radius: 10px;
        margin: 10px;
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(6px);
    }

    .user-info h6 {
        color: #F2E8CF;
        font-weight: 600;
    }

    /* === ROLE BADGES === */
    .role-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 15px;
        font-size: 0.8em;
        font-weight: bold;
        text-transform: uppercase;
        box-shadow: 0 2px 4px rgba(0,0,0,0.25);
    }

    .role-admin { background: linear-gradient(135deg, #8B5E3C, #C19A6B); color: #fff; }
    .role-kasir { background: linear-gradient(135deg, #C19A6B, #8B5E3C); color: #fff; }
    .role-waiter { background: linear-gradient(135deg, #D4A373, #8B5E3C); color: #fff; }
    .role-owner { background: linear-gradient(135deg, #4B2E05, #8B5E3C); color: #F2E8CF; }

    /* === CARD === */
    .card {
        border: 1px solid #C19A6B;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        border-radius: 10px;
    }

    .card-header {
        background: linear-gradient(135deg, #4B2E05, #8B5E3C);
        color: #F2E8CF;
        font-weight: 600;
        border-bottom: 1px solid #C19A6B;
    }

    /* === BUTTONS === */
    .btn-primary {
        background: linear-gradient(135deg, #8B5E3C, #4B2E05);
        border: none;
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #C19A6B, #8B5E3C);
        transform: translateY(-1px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.25);
    }

    .btn-success {
        background: linear-gradient(135deg, #C19A6B, #8B5E3C);
        border: none;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #8B5E3C, #4B2E05);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6F4E37, #3E2A1A);
        border: none;
        color: #F2E8CF;
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #C19A6B, #8B5E3C);
        color: #fff;
    }

    /* === FORM === */
    .form-control:focus,
    .form-select:focus {
        border-color: #C19A6B;
        box-shadow: 0 0 0 0.2rem rgba(193, 154, 107, 0.3);
    }

    /* === TABLE === */
    .table thead th {
        background: linear-gradient(135deg, #4B2E05, #8B5E3C);
        color: #F2E8CF;
        border: none;
    }

    .table tbody tr:hover {
        background-color: #F2E8CF;
    }

    /* === ALERT === */
    .alert-success {
        background: linear-gradient(135deg, #8B5E3C, #C19A6B);
        color: #fff;
        border: none;
    }

    .alert-danger {
        background: linear-gradient(135deg, #4B2E05, #2E1E0F);
        color: #F2E8CF;
        border: none;
    }

    .alert-info {
        background: linear-gradient(135deg, #C19A6B, #8B5E3C);
        color: #fff;
        border: none;
    }

    .badge {
        background: linear-gradient(135deg, #4B2E05, #8B5E3C);
    }

    @media (max-width: 768px) {
        .sidebar { min-height: auto; }
        .main-content { padding-top: 10px; }
    }
</style>

</head>
<body>
    <div id="app">
        @if(Auth::check())          
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <i class="fas fa-utensils me-2"></i>
                    Sistem Kasir Restoran
                </a>
                
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            {{ Auth::user()->namauser }} ({{ ucfirst(Auth::user()->role) }})
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Keluar</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                    <div class="user-info text-center">
                        <h6 class="text-white">{{ Auth::user()->namauser }}</h6>
                        <span class="role-badge role-{{ Auth::user()->role }}">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </div>
                    
                    <ul class="nav flex-column ms-2">
                        <li class="nav-item">
                            <a class="nav-link {{ (request()->routeIs('dashboard')) ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Dasboard
                            </a>
                        </li>
                        
                        @if(in_array(Auth::user()->role, ['admin']))
                        <li class="nav-item">
                            <a class="nav-link {{ (request()->routeIs('mejas.*')) ? 'active' : '' }}" href="{{ route('mejas.index') }}">
                                <i class="fas fa-table me-2"></i>Manajemen Meja
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ (request()->routeIs('menus.*')) ? 'active' : '' }}" href="{{ route('menus.index') }}">
                                <i class="fas fa-list me-2"></i>Manajemen Menu
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ (request()->routeIs('pelanggans.*')) ? 'active' : '' }}" href="{{ route('pelanggans.index') }}">
                                <i class="fas fa-users me-2"></i>Manajemen Pelanggan
                            </a>
                        </li>
                        @endif
                        
                        @if(in_array(Auth::user()->role, ['admin', 'waiter']))
                        <li class="nav-item">
                            <a class="nav-link {{ (request()->routeIs('pesanans.*')) ? 'active' : '' }}" href="{{ route('pesanans.index') }}">
                                <i class="fas fa-shopping-cart me-2"></i>Manajemen Pesanan
                            </a>
                        </li>
                        @endif
                        
                        @if(Auth::user()->role == 'kasir')
                        <li class="nav-item">
                            <a class="nav-link {{ (request()->routeIs('transaksis.*')) ? 'active' : '' }}" href="{{ route('transaksis.index') }}">
                                <i class="fas fa-cash-register me-2"></i>Manajemen Transaksi
                            </a>
                        </li>
                        @endif
                        
                        @if(in_array(Auth::user()->role, ['waiter', 'kasir', 'owner']))
                        <li class="nav-item">
                            <a class="nav-link {{ (request()->routeIs('laporan.*')) ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                                <i class="fas fa-chart-bar me-2"></i>Laporan
                            </a>
                        </li>
                        @endif
                    </ul>
                </nav>

                <!-- Konten Utama -->
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                    @yield('content')
                </main>
            </div>
        </div>
        @else
            @yield('content')
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</body>
</html>

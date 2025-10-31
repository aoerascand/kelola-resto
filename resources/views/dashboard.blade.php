@extends('layouts.app')

@section('content')
<style>
    .elev { transition: transform .2s ease, box-shadow .2s ease; box-shadow: 0 2px 8px rgba(0,0,0,.06); border-radius: 12px; }
    .elev:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,.12); }
    .stat-card { border-top: 4px solid #8B5E3C; border-radius: 12px; }
    .icon-pill { width: 40px; height: 40px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; 
        background: linear-gradient(135deg,#4B2E05,#8B5E3C); color: #F2E8CF; }
    .muted { color: #8B5E3C; }
    .btn-soft-primary { background: linear-gradient(135deg,#8B5E3C,#4B2E05); color: #F2E8CF; border: 0; }
    .btn-soft-primary:hover { background: linear-gradient(135deg,#C19A6B,#8B5E3C); color: #fff; }
    .btn-soft-secondary { background: linear-gradient(135deg,#C19A6B,#8B5E3C); color:#fff; border:0; }
    .btn-soft-secondary:hover { background: linear-gradient(135deg,#8B5E3C,#4B2E05); color:#F2E8CF; }
</style>
<div class="pt-3 pb-2 mb-3">
    <div class="d-flex align-items-center justify-content-between">
        <h1 class="h4 m-0"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h1>
        <small class="text-muted">Halo, {{ Auth::user()->namauser }}</small>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Stat Ringkas -->
<div class="row g-3">
    <div class="col-6 col-md-3">
        <div class="card stat-card elev h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="icon-pill"><i class="fas fa-list"></i></span>
                    <div>
                        <div class="fs-5 fw-bold">{{ $data['total_menu'] }}</div>
                        <div class="small text-muted">Total Menu</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card elev h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="icon-pill"><i class="fas fa-users"></i></span>
                    <div>
                        <div class="fs-5 fw-bold">{{ $data['total_pelanggan'] }}</div>
                        <div class="small text-muted">Pelanggan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card elev h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="icon-pill"><i class="fas fa-shopping-cart"></i></span>
                    <div>
                        <div class="fs-5 fw-bold">{{ $data['pesanan_hari_ini'] }}</div>
                        <div class="small text-muted">Pesanan Hari Ini</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card elev h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="icon-pill"><i class="fas fa-receipt"></i></span>
                    <div>
                        <div class="fs-5 fw-bold">{{ $data['total_transaksi'] }}</div>
                        <div class="small text-muted">Total Transaksi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Aksi Cepat (role-aware) -->
<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-3">
                <div class="d-flex flex-wrap gap-2">
                    @if($userRole == 'kasir')
                        <a href="{{ route('transaksis.create') }}" class="btn btn-soft-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Transaksi Baru
                        </a>
                        <a href="{{ route('laporan.transaksi') }}" class="btn btn-soft-secondary btn-sm">
                            <i class="fas fa-chart-bar me-1"></i> Laporan Transaksi
                        </a>
                    @endif

                    @if($userRole == 'waiter')
                        <a href="{{ route('pesanans.create') }}" class="btn btn-soft-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Pesanan Baru
                        </a>
                        <a href="{{ route('pesanans.index') }}" class="btn btn-soft-secondary btn-sm">
                            <i class="fas fa-list me-1"></i> Daftar Pesanan
                        </a>
                        <a href="{{ route('laporan.pesanan') }}" class="btn btn-soft-secondary btn-sm">
                            <i class="fas fa-chart-bar me-1"></i> Laporan Pesanan
                        </a>
                    @endif

                    @if($userRole == 'admin')
                        <a href="{{ route('menus.index') }}" class="btn btn-soft-primary btn-sm">
                            <i class="fas fa-list me-1"></i> Kelola Menu
                        </a>
                        <a href="{{ route('pelanggans.index') }}" class="btn btn-soft-secondary btn-sm">
                            <i class="fas fa-users me-1"></i> Kelola Pelanggan
                        </a>
                        <a href="{{ route('laporan.index') }}" class="btn btn-soft-secondary btn-sm">
                            <i class="fas fa-chart-bar me-1"></i> Laporan
                        </a>
                    @endif

                    @if($userRole == 'owner')
                        <a href="{{ route('laporan.transaksi') }}" class="btn btn-soft-primary btn-sm">
                            <i class="fas fa-chart-line me-1"></i> Laporan Transaksi
                        </a>
                        <a href="{{ route('laporan.pesanan') }}" class="btn btn-soft-secondary btn-sm">
                            <i class="fas fa-chart-pie me-1"></i> Laporan Pesanan
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Info singkat sistem (opsional, non-distracting) -->
<div class="row g-3 mt-2">
    <div class="col-12 col-md-4">
        <div class="card elev h-100">
            <div class="card-body p-3 text-center">
                <div class="small muted">Tanggal</div>
                <div class="fw-semibold">{{ date('d F Y') }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card elev h-100">
            <div class="card-body p-3 text-center">
                <div class="small muted">Waktu</div>
                <div class="fw-semibold">{{ date('H:i') }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card elev h-100">
            <div class="card-body p-3 text-center">
                <div class="small muted">Peran</div>
                <div class="fw-semibold">{{ ucfirst(Auth::user()->role) }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
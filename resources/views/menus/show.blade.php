@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-info-circle me-2"></i>Menu Details
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Menu List
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <strong>{{ $menu->namamenu }}</strong>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <h5 class="text-muted">Menu Information</h5>
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 150px;">ID Menu</th>
                        <td>: {{ $menu->idmenu }}</td>
                    </tr>
                    <tr>
                        <th>Menu Name</th>
                        <td>: {{ $menu->namamenu }}</td>
                    </tr>
                    <tr>
                        <th>Price</th>
                        <td>: Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    </tr>
                    @if(isset($menu->kategori))
                    <tr>
                        <th>Category</th>
                        <td>: {{ $menu->kategori }}</td>
                    </tr>
                    @endif
                    @if(isset($menu->deskripsi))
                    <tr>
                        <th>Description</th>
                        <td>: {{ $menu->deskripsi }}</td>
                    </tr>
                    @endif
                </table>
            </div>

            @if($menu->gambar)
            <div class="col-md-6 text-center">
                <h5 class="text-muted mb-3">Menu Image</h5>
                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->namamenu }}"
                    class="img-fluid rounded shadow-sm" style="max-width: 300px;">
            </div>
            @endif
        </div>
    </div>

    <div class="card-footer d-flex justify-content-end">
        <a href="{{ route('menus.edit', $menu->idmenu) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('menus.destroy', $menu->idmenu) }}" method="POST"
            onsubmit="return confirm('Are you sure you want to delete this menu item?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete
            </button>
        </form>
    </div>
</div>
@endsection
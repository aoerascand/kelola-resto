@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-list me-2"></i>Menu Management
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('menus.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Menu
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                    <tr>
                        <td>{{ $menu->idmenu }}</td>
                        <td>{{ $menu->namamenu }}</td>
                        <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('menus.show', $menu->idmenu) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('menus.edit', $menu->idmenu) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('menus.destroy', $menu->idmenu) }}" method="POST"
                                class="d-inline" onsubmit="return confirm('Are you sure you want to delete this menu item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                            No menu items found. <a href="{{ route('menus.create') }}">Add your first menu</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($menus->count() > 0)
        <div class="mt-3">
            <small class="text-muted">
                Showing {{ $menus->count() }} menu item(s)
            </small>
        </div>
        @endif
    </div>
</div>
@endsection
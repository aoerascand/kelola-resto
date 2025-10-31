@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-edit me-2"></i>Edit Menu
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Menu List
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="fas fa-utensils me-2"></i>Edit Menu Details
            </div>
            <div class="card-body">
                <form action="{{ route('menus.update', $menu->idmenu) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="namamenu" class="form-label">
                            <i class="fas fa-tag me-1"></i>Menu Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                            class="form-control @error('namamenu') is-invalid @enderror"
                            id="namamenu"
                            name="namamenu"
                            value="{{ old('namamenu', $menu->namamenu) }}"
                            required
                            placeholder="Enter menu name">
                        @error('namamenu')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">
                            <i class="fas fa-dollar-sign me-1"></i>Price <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number"
                                class="form-control @error('harga') is-invalid @enderror"
                                id="harga"
                                name="harga"
                                value="{{ old('harga', $menu->harga) }}"
                                required
                                placeholder="Enter price"
                                min="0">
                            @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('menus.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-warning text-dark">
                            <i class="fas fa-save me-1"></i>Update Menu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hanya angka yang boleh diketik di input harga
        const priceInput = document.getElementById('harga');
        priceInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });
</script>
@endsection
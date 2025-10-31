@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Data Pesanan</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('pesanans.update', $pesanan) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Pelanggan -->
                        <div class="mb-3">
                            <label for="idpelanggan" class="form-label">Pilih Pelanggan</label>
                            <select class="form-select @error('idpelanggan') is-invalid @enderror" 
                                    id="idpelanggan" name="idpelanggan" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->idpelanggan }}" 
                                            {{ old('idpelanggan', $pesanan->idpelanggan) == $pelanggan->idpelanggan ? 'selected' : '' }}>
                                        {{ $pelanggan->namapelanggan }} - {{ $pelanggan->nohp }}
                                    </option>
                                @endforeach
                            </select>
                            @error('idpelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Items: dynamic list -->
                        <div id="items-wrapper">
                            @php $idx = 0; @endphp
                            @forelse($pesanan->items as $item)
                                <div class="item-row border rounded p-3 mb-3">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-7">
                                            <label class="form-label">Menu</label>
                                            <select class="form-select item-menu" name="items[{{ $idx }}][idmenu]" required>
                                                <option value="">-- Pilih Menu --</option>
                                                @foreach($menus as $menu)
                                                    <option value="{{ $menu->idmenu }}" data-harga="{{ $menu->harga }}" {{ $menu->idmenu == $item->idmenu ? 'selected' : '' }}>
                                                        {{ $menu->namamenu }} - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Jumlah</label>
                                            <input type="number" class="form-control item-jumlah" name="items[{{ $idx }}][jumlah]" min="1" value="{{ $item->jumlah }}" required>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-outline-danger btn-remove">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @php $idx++; @endphp
                            @empty
                                <div class="item-row border rounded p-3 mb-3">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-7">
                                            <label class="form-label">Menu</label>
                                            <select class="form-select item-menu" name="items[0][idmenu]" required>
                                                <option value="">-- Pilih Menu --</option>
                                                @foreach($menus as $menu)
                                                    <option value="{{ $menu->idmenu }}" data-harga="{{ $menu->harga }}">
                                                        {{ $menu->namamenu }} - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Jumlah</label>
                                            <input type="number" class="form-control item-jumlah" name="items[0][jumlah]" min="1" value="1" required>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-outline-danger btn-remove" disabled>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-secondary" id="btn-add-item">
                                <i class="fas fa-plus"></i> Tambah Menu
                            </button>
                        </div>

                        <div class="mb-3">
                            <div class="alert alert-info">
                                <label class="form-label"><strong>Total Harga:</strong></label>
                                <div id="total-harga" class="fs-5 text-primary">Rp 0</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="iduser" class="form-label">Penanggung Jawab</label>
                            <select class="form-select @error('iduser') is-invalid @enderror" 
                                    id="iduser" name="iduser" required>
                                <option value="">-- Pilih User --</option>
                                <option value="{{ auth()->user()->id }}" {{ old('iduser', $pesanan->iduser) == auth()->user()->id ? 'selected' : '' }}>
                                    {{ auth()->user()->namauser ?? auth()->user()->name }}
                                </option>
                            </select>
                            @error('iduser')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('pesanans.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function recalcTotal() {
    const wrapper = document.getElementById('items-wrapper');
    let total = 0;
    wrapper.querySelectorAll('.item-row').forEach(row => {
        const menuSel = row.querySelector('.item-menu');
        const jumlahEl = row.querySelector('.item-jumlah');
        const harga = parseInt(menuSel?.selectedOptions[0]?.getAttribute('data-harga') || '0');
        const jumlah = parseInt(jumlahEl?.value || '0');
        total += (harga * jumlah);
    });
    document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function bindRowEvents(row) {
    row.querySelector('.item-menu').addEventListener('change', recalcTotal);
    row.querySelector('.item-jumlah').addEventListener('input', recalcTotal);
    row.querySelector('.btn-remove').addEventListener('click', function() {
        row.remove();
        refreshIndexes();
        recalcTotal();
    });
}

function refreshIndexes() {
    const rows = document.querySelectorAll('#items-wrapper .item-row');
    rows.forEach((row, idx) => {
        row.querySelector('.item-menu').setAttribute('name', `items[${idx}][idmenu]`);
        row.querySelector('.item-jumlah').setAttribute('name', `items[${idx}][jumlah]`);
        const removeBtn = row.querySelector('.btn-remove');
        removeBtn.disabled = rows.length === 1;
    });
}

document.getElementById('btn-add-item').addEventListener('click', function() {
    const wrapper = document.getElementById('items-wrapper');
    const first = wrapper.querySelector('.item-row');
    const clone = first.cloneNode(true);
    // reset values
    clone.querySelector('.item-menu').selectedIndex = 0;
    clone.querySelector('.item-jumlah').value = 1;
    wrapper.appendChild(clone);
    bindRowEvents(clone);
    refreshIndexes();
    recalcTotal();
});

// init
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('#items-wrapper .item-row').forEach(bindRowEvents);
    refreshIndexes();
    recalcTotal();
});
</script>
@endsection

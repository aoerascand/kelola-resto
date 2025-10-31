@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Data Meja</h4>
                    <a href="{{ route('mejas.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Meja
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No Meja</th>
                                    <th>Kapasitas</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mejas as $meja)
                                <tr>
                                    <td><strong>{{ $meja->nomor_meja }}</strong></td>
                                    <td>{{ $meja->kapasitas }} orang</td>
                                    <td>
                                        @if($meja->status == 'tersedia')
                                            <span class="badge bg-success">Tersedia</span>
                                        @elseif($meja->status == 'terisi')
                                            <span class="badge bg-danger">Terisi</span>
                                        @else
                                            <span class="badge bg-warning">Reserved</span>
                                        @endif
                                    </td>
                                    <td>{{ $meja->keterangan ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('mejas.show', $meja) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('mejas.edit', $meja) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="{{ route('mejas.destroy', $meja) }}" 
                                                  style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($mejas->isEmpty())
                        <div class="text-center py-4">
                            <h5 class="text-muted">Belum ada data meja</h5>
                            <p class="text-muted">Klik tombol "Tambah Meja" untuk membuat meja pertama.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

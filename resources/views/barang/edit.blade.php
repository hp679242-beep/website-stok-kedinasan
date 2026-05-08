@extends('layouts.app')
@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')

@section('content')
<div class="page-header">
    <div>
        <h2>Edit Barang</h2>
        <p>Perbarui data barang: {{ $barang->nama_barang }}</p>
    </div>
    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="table-card">
            <div class="card-header">
                <h5><i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Barang</h5>
                <span class="kode-badge">{{ $barang->kode_barang }}</span>
            </div>
            <div class="p-4">
                @if($errors->any())
                <div class="alert alert-danger-custom mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('barang.update', $barang) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" name="kode_barang" class="form-control"
                                   value="{{ old('kode_barang', $barang->kode_barang) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-select" required>
                                @foreach(['kg','gram','ton','liter','ml','botol','pak','sak','unit','buah','lembar','roll','vial'] as $s)
                                    <option value="{{ $s }}" {{ old('satuan', $barang->satuan) == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" class="form-control"
                                   value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Saldo Awal <span class="text-danger">*</span></label>
                            <input type="number" name="saldo_awal" class="form-control"
                                   value="{{ old('saldo_awal', $barang->saldo_awal) }}" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Saldo Akhir Saat Ini</label>
                            <input type="text" class="form-control" value="{{ number_format($barang->saldo_akhir, 0) }} {{ $barang->satuan }}" disabled>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $barang->keterangan) }}</textarea>
                        </div>
                        <div class="col-12 d-flex gap-2 justify-content-end border-top pt-3 mt-2">
                            <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-hijau">
                                <i class="bi bi-check-lg me-2"></i>Perbarui Barang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

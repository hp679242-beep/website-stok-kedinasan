@extends('layouts.app')
@section('title', 'Detail Barang')
@section('page-title', 'Detail Barang')

@section('content')
<div class="page-header">
    <div>
        <h2>Detail Barang</h2>
        <p>{{ $barang->kode_barang }} – {{ $barang->nama_barang }}</p>
    </div>
    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Info Card -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#e8f5ee;">🗂️</div>
            <div class="value" style="font-size:20px;">{{ $barang->kode_barang }}</div>
            <div class="label">Kode Barang</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#eff6ff;">📦</div>
            <div class="value" style="font-size:20px;">{{ number_format($barang->saldo_awal, 0) }}</div>
            <div class="label">Saldo Awal ({{ $barang->satuan }})</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#f0fdf4;">📥</div>
            <div class="value" style="font-size:20px; color:#16a34a;">{{ number_format($barang->total_mutasi_tambah, 0) }}</div>
            <div class="label">Total Masuk</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#fef2f2;">📤</div>
            <div class="value" style="font-size:20px; color:#dc2626;">{{ number_format($barang->total_mutasi_kurang, 0) }}</div>
            <div class="label">Total Keluar</div>
        </div>
    </div>
</div>

<!-- Riwayat -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header">
                <h5><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Riwayat Masuk</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Jumlah</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiMasuk as $t)
                        <tr>
                            <td><span class="no-transaksi">{{ $t->no_transaksi }}</span></td>
                            <td><span class="text-success fw-600">+{{ number_format($t->mutasi_tambah, 0) }}</span></td>
                            <td style="font-size:12px;">{{ $t->waktu_masuk->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-4" style="color:#94a3b8;font-size:13px;">Belum ada transaksi masuk</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header">
                <h5><i class="bi bi-box-arrow-up me-2 text-danger"></i>Riwayat Keluar</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Jumlah</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiKeluar as $t)
                        <tr>
                            <td><span class="no-transaksi">{{ $t->no_transaksi }}</span></td>
                            <td><span class="text-danger fw-600">-{{ number_format($t->mutasi_kurang, 0) }}</span></td>
                            <td style="font-size:12px;">{{ $t->waktu_keluar->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-4" style="color:#94a3b8;font-size:13px;">Belum ada transaksi keluar</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

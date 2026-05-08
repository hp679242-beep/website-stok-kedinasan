@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Cetak Laporan')

@section('content')
<div class="page-header">
    <div>
        <h2>Cetak Laporan</h2>
        <p>Pilih jenis laporan yang ingin dicetak</p>
    </div>
</div>

<div class="row g-3">
    <!-- Laporan Masuk -->
    <div class="col-md-4">
        <div class="stat-card h-100" style="border-top: 4px solid #16a34a;">
            <div class="icon-wrap" style="background:#e8f5ee; font-size:28px; width:60px; height:60px;">📥</div>
            <h5 class="fw-700 mt-3 mb-1">Laporan Barang Masuk</h5>
            <p style="font-size:13px;color:#64748b;margin-bottom:20px;">
                Cetak laporan penerimaan barang dalam periode tertentu
            </p>
            <a href="{{ route('laporan.masuk') }}" class="btn btn-hijau w-100">
                <i class="bi bi-file-earmark-arrow-down me-2"></i>Buat Laporan Masuk
            </a>
        </div>
    </div>

    <!-- Laporan Keluar -->
    <div class="col-md-4">
        <div class="stat-card h-100" style="border-top: 4px solid #dc2626;">
            <div class="icon-wrap" style="background:#fef2f2; font-size:28px; width:60px; height:60px;">📤</div>
            <h5 class="fw-700 mt-3 mb-1">Laporan Barang Keluar</h5>
            <p style="font-size:13px;color:#64748b;margin-bottom:20px;">
                Cetak laporan pengeluaran barang dalam periode tertentu
            </p>
            <a href="{{ route('laporan.keluar') }}" class="btn" style="background:#dc2626;color:#fff;border-radius:10px;font-weight:600;width:100%;">
                <i class="bi bi-file-earmark-arrow-up me-2"></i>Buat Laporan Keluar
            </a>
        </div>
    </div>

    <!-- Laporan Gabungan -->
    <div class="col-md-4">
        <div class="stat-card h-100" style="border-top: 4px solid #c9a227;">
            <div class="icon-wrap" style="background:#fff8e1; font-size:28px; width:60px; height:60px;">📊</div>
            <h5 class="fw-700 mt-3 mb-1">Laporan Gabungan</h5>
            <p style="font-size:13px;color:#64748b;margin-bottom:20px;">
                Ringkasan mutasi masuk & keluar semua barang
            </p>
            <a href="{{ route('laporan.gabungan') }}" class="btn btn-emas w-100">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>Buat Laporan Gabungan
            </a>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="table-card p-4">
            <h5 class="fw-700 mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Panduan Laporan</h5>
            <div class="row g-3" style="font-size:13.5px;">
                <div class="col-md-4">
                    <div style="padding:16px;background:#f8fafc;border-radius:12px;border-left:3px solid #16a34a;">
                        <strong>Laporan Masuk</strong>
                        <p class="mb-0 mt-1" style="color:#64748b;">Menampilkan semua transaksi penerimaan barang, termasuk saldo awal, mutasi tambah, dan saldo akhir per transaksi.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="padding:16px;background:#f8fafc;border-radius:12px;border-left:3px solid #dc2626;">
                        <strong>Laporan Keluar</strong>
                        <p class="mb-0 mt-1" style="color:#64748b;">Menampilkan semua transaksi pengeluaran barang, termasuk saldo awal, mutasi kurang, dan saldo akhir per transaksi.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="padding:16px;background:#f8fafc;border-radius:12px;border-left:3px solid #c9a227;">
                        <strong>Laporan Gabungan</strong>
                        <p class="mb-0 mt-1" style="color:#64748b;">Ringkasan per barang menampilkan saldo awal, total mutasi tambah, total mutasi kurang, dan saldo akhir.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

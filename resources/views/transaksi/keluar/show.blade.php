@extends('layouts.app')
@section('title', 'Detail Transaksi Keluar')
@section('page-title', 'Detail Transaksi Keluar')

@section('content')
<div class="page-header">
    <div>
        <h2>Detail Transaksi Keluar</h2>
        <p>{{ $transaksiKeluar->no_transaksi }}</p>
    </div>
    <a href="{{ route('transaksi-keluar.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="table-card">
            <div class="card-header" style="background:linear-gradient(135deg,#fef2f2,#fff5f5);">
                <h5><i class="bi bi-box-arrow-up me-2 text-danger"></i>Informasi Transaksi</h5>
                <span class="badge bg-danger px-3 py-2">KELUAR</span>
            </div>
            <div class="p-4">
                <table class="table" style="font-size:14px;">
                    <tr>
                        <td width="40%" style="color:#64748b;font-weight:600;">No. Transaksi</td>
                        <td><span class="no-transaksi fw-700 text-danger">{{ $transaksiKeluar->no_transaksi }}</span></td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Kode Barang</td>
                        <td><span class="kode-badge">{{ $transaksiKeluar->barang->kode_barang }}</span></td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Nama Barang</td>
                        <td class="fw-600">{{ $transaksiKeluar->barang->nama_barang }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Satuan</td>
                        <td>{{ $transaksiKeluar->barang->satuan }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Saldo Awal</td>
                        <td>{{ number_format($transaksiKeluar->saldo_awal, 0) }} {{ $transaksiKeluar->barang->satuan }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Mutasi Kurang</td>
                        <td><span class="fw-700 text-danger" style="font-size:16px;">-{{ number_format($transaksiKeluar->mutasi_kurang, 0) }} {{ $transaksiKeluar->barang->satuan }}</span></td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Saldo Akhir</td>
                        <td class="fw-700" style="font-size:16px;">{{ number_format($transaksiKeluar->saldo_akhir, 0) }} {{ $transaksiKeluar->barang->satuan }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Waktu Keluar</td>
                        <td>{{ $transaksiKeluar->waktu_keluar->format('d F Y, H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Tujuan</td>
                        <td>{{ $transaksiKeluar->tujuan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Keterangan</td>
                        <td>{{ $transaksiKeluar->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Dicatat Oleh</td>
                        <td>{{ $transaksiKeluar->user->name }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Dibuat Pada</td>
                        <td>{{ $transaksiKeluar->created_at->format('d F Y, H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Detail Transaksi Masuk')
@section('page-title', 'Detail Transaksi Masuk')

@section('content')
<div class="page-header">
    <div>
        <h2>Detail Transaksi Masuk</h2>
        <p>{{ $transaksiMasuk->no_transaksi }}</p>
    </div>
    <a href="{{ route('transaksi-masuk.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="table-card">
            <div class="card-header" style="background:linear-gradient(135deg,#e8f5ee,#f0fdf4);">
                <h5><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Informasi Transaksi</h5>
                <span class="badge bg-success px-3 py-2">MASUK</span>
            </div>
            <div class="p-4">
                <table class="table" style="font-size:14px;">
                    <tr>
                        <td width="40%" style="color:#64748b;font-weight:600;">No. Transaksi</td>
                        <td><span class="no-transaksi fw-700 text-success">{{ $transaksiMasuk->no_transaksi }}</span></td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Kode Barang</td>
                        <td><span class="kode-badge">{{ $transaksiMasuk->barang->kode_barang }}</span></td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Nama Barang</td>
                        <td class="fw-600">{{ $transaksiMasuk->barang->nama_barang }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Satuan</td>
                        <td>{{ $transaksiMasuk->barang->satuan }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Saldo Awal</td>
                        <td>{{ number_format($transaksiMasuk->saldo_awal, 0) }} {{ $transaksiMasuk->barang->satuan }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Mutasi Tambah</td>
                        <td><span class="fw-700 text-success" style="font-size:16px;">+{{ number_format($transaksiMasuk->mutasi_tambah, 0) }} {{ $transaksiMasuk->barang->satuan }}</span></td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Saldo Akhir</td>
                        <td class="fw-700" style="font-size:16px;">{{ number_format($transaksiMasuk->saldo_akhir, 0) }} {{ $transaksiMasuk->barang->satuan }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Waktu Masuk</td>
                        <td>{{ $transaksiMasuk->waktu_masuk->format('d F Y, H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Sumber</td>
                        <td>{{ $transaksiMasuk->sumber ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Keterangan</td>
                        <td>{{ $transaksiMasuk->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Dicatat Oleh</td>
                        <td>{{ $transaksiMasuk->user->name }}</td>
                    </tr>
                    <tr>
                        <td style="color:#64748b;font-weight:600;">Dibuat Pada</td>
                        <td>{{ $transaksiMasuk->created_at->format('d F Y, H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

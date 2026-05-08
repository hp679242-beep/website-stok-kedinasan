@extends('layouts.app')
@section('title', 'Laporan Barang Keluar')
@section('page-title', 'Laporan Barang Keluar')

@section('content')
<div class="page-header">
    <div>
        <h2>Laporan Barang Keluar</h2>
        <p>Filter dan cetak laporan pengeluaran barang</p>
    </div>
    <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="table-card mb-4 p-4">
    <h5 class="fw-700 mb-3"><i class="bi bi-funnel me-2"></i>Filter Laporan</h5>
    <form method="GET" action="{{ route('laporan.keluar') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal <span class="text-danger">*</span></label>
                <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal <span class="text-danger">*</span></label>
                <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Barang (Opsional)</label>
                <select name="barang_id" class="form-select">
                    <option value="">-- Semua Barang --</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->id }}" {{ request('barang_id') == $b->id ? 'selected' : '' }}>
                            [{{ $b->kode_barang }}] {{ $b->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-hijau w-100">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
            </div>
        </div>
    </form>
</div>

@isset($transaksis)
<div class="table-card">
    <div class="card-header" style="background:linear-gradient(135deg,#fef2f2,#fff5f5);">
        <div>
            <h5><i class="bi bi-file-earmark-text me-2 text-danger"></i>Hasil Laporan Barang Keluar</h5>
            <p style="font-size:12px;color:#64748b;margin:2px 0 0;">
                Periode: {{ \Carbon\Carbon::parse(request('dari_tanggal'))->format('d F Y') }}
                s/d {{ \Carbon\Carbon::parse(request('sampai_tanggal'))->format('d F Y') }}
                @if($selectedBarang) | {{ $selectedBarang->nama_barang }} @endif
                &nbsp;·&nbsp; <strong>{{ $transaksis->count() }} transaksi</strong>
            </p>
        </div>
        @if($transaksis->count() > 0)
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <form method="GET" action="{{ route('laporan.keluar') }}" target="_blank">
                <input type="hidden" name="dari_tanggal" value="{{ request('dari_tanggal') }}">
                <input type="hidden" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}">
                <input type="hidden" name="barang_id" value="{{ request('barang_id') }}">
                <input type="hidden" name="cetak" value="1">
                <button type="submit" class="btn btn-sm" style="background:#475569;color:#fff;border-radius:8px;font-size:12px;font-weight:600;padding:7px 14px;">
                    <i class="bi bi-printer me-1"></i>Cetak PDF
                </button>
            </form>
            <form method="GET" action="{{ route('laporan.keluar') }}">
                <input type="hidden" name="dari_tanggal" value="{{ request('dari_tanggal') }}">
                <input type="hidden" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}">
                <input type="hidden" name="barang_id" value="{{ request('barang_id') }}">
                <input type="hidden" name="export_excel" value="1">
                <button type="submit" class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:8px;font-size:12px;font-weight:600;padding:7px 14px;">
                    <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                </button>
            </form>
        </div>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Transaksi</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Saldo Awal</th>
                    <th>Mutasi Kurang</th>
                    <th>Saldo Akhir</th>
                    <th>Tujuan</th>
                    <th>Waktu Keluar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><span class="no-transaksi text-danger">{{ $t->no_transaksi }}</span></td>
                    <td><span class="kode-badge">{{ $t->barang->kode_barang }}</span></td>
                    <td>{{ $t->barang->nama_barang }}</td>
                    <td>{{ $t->barang->satuan }}</td>
                    <td>{{ number_format($t->saldo_awal, 0) }}</td>
                    <td><span class="text-danger fw-700">-{{ number_format($t->mutasi_kurang, 0) }}</span></td>
                    <td class="fw-600">{{ number_format($t->saldo_akhir, 0) }}</td>
                    <td style="font-size:12px;">{{ $t->tujuan ?? '-' }}</td>
                    <td style="font-size:12px;">{{ $t->waktu_keluar->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-5" style="color:#94a3b8;">
                        <i class="bi bi-inbox" style="font-size:36px;display:block;margin-bottom:10px;"></i>
                        Tidak ada data pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($transaksis->count() > 0)
            <tfoot>
                <tr style="background:#fef2f2; font-weight:700;">
                    <td colspan="6" class="text-end">TOTAL MUTASI KELUAR:</td>
                    <td class="text-danger" style="font-size:15px;">-{{ number_format($totalMutasi, 0) }}</td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endisset
@endsection

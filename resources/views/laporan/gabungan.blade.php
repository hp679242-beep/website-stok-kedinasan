@extends('layouts.app')
@section('title', 'Laporan Gabungan')
@section('page-title', 'Laporan Gabungan')

@section('content')
<div class="page-header">
    <div>
        <h2>Laporan Gabungan</h2>
        <p>Ringkasan mutasi masuk & keluar semua barang</p>
    </div>
    <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="table-card mb-4 p-4">
    <h5 class="fw-700 mb-3"><i class="bi bi-funnel me-2"></i>Filter Periode</h5>
    <form method="GET" action="{{ route('laporan.gabungan') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Dari Tanggal <span class="text-danger">*</span></label>
                <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Sampai Tanggal <span class="text-danger">*</span></label>
                <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-hijau w-100">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
            </div>
        </div>
    </form>
</div>

@isset($ringkasan)
<div class="table-card">
    <div class="card-header" style="background:linear-gradient(135deg,#fff8e1,#fffbf0);">
        <div>
            <h5><i class="bi bi-file-earmark-bar-graph me-2" style="color:#c9a227;"></i>Laporan Gabungan Persediaan</h5>
            <p style="font-size:12px;color:#64748b;margin:2px 0 0;">
                Periode: {{ \Carbon\Carbon::parse(request('dari_tanggal'))->format('d F Y') }}
                s/d {{ \Carbon\Carbon::parse(request('sampai_tanggal'))->format('d F Y') }}
                &nbsp;·&nbsp; <strong>{{ $ringkasan->count() }} jenis barang</strong>
            </p>
        </div>
        @if($ringkasan->count() > 0)
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <form method="GET" action="{{ route('laporan.gabungan') }}" target="_blank">
                <input type="hidden" name="dari_tanggal" value="{{ request('dari_tanggal') }}">
                <input type="hidden" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}">
                <input type="hidden" name="cetak" value="1">
                <button type="submit" class="btn btn-sm" style="background:#475569;color:#fff;border-radius:8px;font-size:12px;font-weight:600;padding:7px 14px;">
                    <i class="bi bi-printer me-1"></i>Cetak PDF
                </button>
            </form>
            <form method="GET" action="{{ route('laporan.gabungan') }}">
                <input type="hidden" name="dari_tanggal" value="{{ request('dari_tanggal') }}">
                <input type="hidden" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}">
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
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Saldo Awal</th>
                    <th>Mutasi Tambah</th>
                    <th>Mutasi Kurang</th>
                    <th>Saldo Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ringkasan as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><span class="kode-badge">{{ $r['barang']->kode_barang }}</span></td>
                    <td class="fw-500">{{ $r['barang']->nama_barang }}</td>
                    <td>{{ $r['barang']->satuan }}</td>
                    <td>{{ number_format($r['saldo_awal'], 0) }}</td>
                    <td>
                        @if($r['mutasi_tambah'] > 0)
                            <span class="text-success fw-700">+{{ number_format($r['mutasi_tambah'], 0) }}</span>
                        @else
                            <span style="color:#94a3b8;">0</span>
                        @endif
                    </td>
                    <td>
                        @if($r['mutasi_kurang'] > 0)
                            <span class="text-danger fw-700">-{{ number_format($r['mutasi_kurang'], 0) }}</span>
                        @else
                            <span style="color:#94a3b8;">0</span>
                        @endif
                    </td>
                    <td>
                        <span class="fw-700" style="font-family:'JetBrains Mono',monospace; font-size:14px;">
                            {{ number_format($r['saldo_akhir'], 0) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5" style="color:#94a3b8;">
                        <i class="bi bi-inbox" style="font-size:36px;display:block;margin-bottom:10px;"></i>
                        Tidak ada data barang
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($ringkasan->count() > 0)
            <tfoot>
                <tr style="background:#fff8e1; font-weight:700;">
                    <td colspan="4" class="text-end">TOTAL:</td>
                    <td>{{ number_format($ringkasan->sum('saldo_awal'), 0) }}</td>
                    <td class="text-success">+{{ number_format($ringkasan->sum('mutasi_tambah'), 0) }}</td>
                    <td class="text-danger">-{{ number_format($ringkasan->sum('mutasi_kurang'), 0) }}</td>
                    <td class="fw-700">{{ number_format($ringkasan->sum('saldo_akhir'), 0) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endisset
@endsection

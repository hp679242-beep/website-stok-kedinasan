@extends('layouts.app')
@section('title', 'Barang Masuk')
@section('page-title', 'Barang Masuk')

@section('content')
<div class="page-header">
    <div>
        <h2>Barang Masuk</h2>
        <p>Riwayat transaksi penerimaan barang</p>
    </div>
    <a href="{{ route('transaksi-masuk.create') }}" class="btn btn-hijau">
        <i class="bi bi-plus-lg me-2"></i>Input Masuk
    </a>
</div>

<!-- Filter -->
<div class="table-card mb-3 p-3">
    <form class="row g-2 align-items-end" method="GET">
        <div class="col-md-3">
            <label class="form-label mb-1" style="font-size:12px;">Cari</label>
            <input type="text" name="search" class="form-control" placeholder="No. transaksi / nama barang" value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1" style="font-size:12px;">Dari Tanggal</label>
            <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1" style="font-size:12px;">Sampai Tanggal</label>
            <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-hijau flex-grow-1"><i class="bi bi-search me-1"></i>Filter</button>
            <a href="{{ route('transaksi-masuk.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="card-header">
        <h5><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Data Transaksi Masuk</h5>
        <span style="font-size:12px;color:#64748b;">{{ $transaksis->total() }} transaksi</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Transaksi</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Saldo Awal</th>
                    <th>Mutasi Tambah</th>
                    <th>Saldo Akhir</th>
                    <th>Waktu Masuk</th>
                    <th>Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $t)
                <tr>
                    <td>{{ $transaksis->firstItem() + $i }}</td>
                    <td><span class="no-transaksi text-success">{{ $t->no_transaksi }}</span></td>
                    <td><span class="kode-badge">{{ $t->barang->kode_barang }}</span></td>
                    <td>{{ $t->barang->nama_barang }}</td>
                    <td>{{ number_format($t->saldo_awal, 0) }}</td>
                    <td>
                        <span class="text-success fw-700">
                            <i class="bi bi-plus"></i>{{ number_format($t->mutasi_tambah, 0) }}
                        </span>
                        <span style="font-size:11px;color:#94a3b8;"> {{ $t->barang->satuan }}</span>
                    </td>
                    <td class="fw-600">{{ number_format($t->saldo_akhir, 0) }}</td>
                    <td style="font-size:12px;">{{ $t->waktu_masuk->format('d/m/Y H:i') }}</td>
                    <td style="font-size:12px;">{{ $t->user->name }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('transaksi-masuk.show', $t) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('transaksi-masuk.destroy', $t) }}" method="POST"
                                  onsubmit="return confirm('Hapus transaksi ini? Stok akan dikurangi kembali.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-5" style="color:#94a3b8;">
                        <i class="bi bi-inbox" style="font-size:36px;display:block;margin-bottom:10px;"></i>
                        Tidak ada transaksi masuk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksis->hasPages())
    <div class="p-3 border-top">{{ $transaksis->links() }}</div>
    @endif
</div>
@endsection

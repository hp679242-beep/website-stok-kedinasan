@extends('layouts.app')
@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')
<div class="page-header">
    <div>
        <h2>Data Barang</h2>
        <p>Kelola daftar barang persediaan</p>
    </div>
    <a href="{{ route('barang.create') }}" class="btn btn-hijau">
        <i class="bi bi-plus-lg me-2"></i>Tambah Barang
    </a>
</div>

<div class="table-card">
    <div class="card-header">
        <h5><i class="bi bi-box-seam me-2 text-success"></i>Daftar Barang</h5>
        <form class="d-flex gap-2" method="GET" action="{{ route('barang.index') }}">
            <input type="text" name="search" class="form-control" placeholder="Cari kode / nama..." value="{{ request('search') }}" style="width:220px;">
            <button type="submit" class="btn btn-hijau btn-sm px-3">
                <i class="bi bi-search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x"></i>
                </a>
            @endif
        </form>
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $i => $b)
                <tr>
                    <td>{{ $barangs->firstItem() + $i }}</td>
                    <td><span class="kode-badge">{{ $b->kode_barang }}</span></td>
                    <td class="fw-500">{{ $b->nama_barang }}</td>
                    <td>{{ $b->satuan }}</td>
                    <td>{{ number_format($b->saldo_awal, 0) }}</td>
                    <td>
                        <span class="text-success fw-600">
                            +{{ number_format($b->total_mutasi_tambah, 0) }}
                        </span>
                    </td>
                    <td>
                        <span class="text-danger fw-600">
                            -{{ number_format($b->total_mutasi_kurang, 0) }}
                        </span>
                    </td>
                    <td>
                        <span class="fw-700" style="font-family:'JetBrains Mono',monospace;">
                            {{ number_format($b->saldo_akhir, 0) }}
                        </span>
                        <span style="font-size:11px;color:#94a3b8;"> {{ $b->satuan }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('barang.show', $b) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('barang.edit', $b) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('barang.destroy', $b) }}" method="POST"
                                  onsubmit="return confirm('Hapus barang {{ $b->nama_barang }}?')">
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
                    <td colspan="9" class="text-center py-5" style="color:#94a3b8;">
                        <i class="bi bi-inbox" style="font-size:36px;display:block;margin-bottom:10px;"></i>
                        Tidak ada data barang
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($barangs->hasPages())
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
        <span style="font-size:12px;color:#64748b;">
            Menampilkan {{ $barangs->firstItem() }}-{{ $barangs->lastItem() }} dari {{ $barangs->total() }} data
        </span>
        {{ $barangs->links() }}
    </div>
    @endif
</div>
@endsection

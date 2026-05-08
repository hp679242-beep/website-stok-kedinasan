@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
.chart-wrap { background:#fff; border-radius:16px; border:1px solid #e2e8f0; padding:24px; }
.recent-label { font-size:11px; font-weight:700; letter-spacing:.8px; text-transform:uppercase; color:#94a3b8; }
.jenis-dot { width:8px;height:8px;border-radius:50%;display:inline-block;margin-right:6px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h2>Dashboard</h2>
        <p>Ringkasan sistem persediaan barang</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transaksi-masuk.create') }}" class="btn btn-hijau btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Barang Masuk
        </a>
        <a href="{{ route('transaksi-keluar.create') }}" class="btn btn-emas btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Barang Keluar
        </a>
    </div>
</div>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#e8f5ee;">🗂️</div>
            <div class="value">{{ number_format($totalBarang) }}</div>
            <div class="label">Total Jenis Barang</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#dbeafe;">📥</div>
            <div class="value">{{ number_format($totalMasukHariIni) }}</div>
            <div class="label">Masuk Hari Ini</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#fef9c3;">📤</div>
            <div class="value">{{ number_format($totalKeluarHariIni) }}</div>
            <div class="label">Keluar Hari Ini</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#fce7f3;">📦</div>
            <div class="value">{{ number_format($totalNilaiStok, 0) }}</div>
            <div class="label">Total Stok Akhir</div>
        </div>
    </div>
</div>

<!-- CHART + RECENT -->
<div class="row g-3">
    <div class="col-lg-7">
        <div class="chart-wrap">
            <h5 class="fw-700 mb-1" style="font-size:15px;">Grafik Mutasi 6 Bulan Terakhir</h5>
            <p style="font-size:12px;color:#94a3b8;margin-bottom:16px;">Perbandingan barang masuk dan keluar</p>
            <canvas id="mutasiChart" height="220"></canvas>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="table-card h-100">
            <div class="card-header">
                <h5>Transaksi Terbaru</h5>
                <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-secondary" style="font-size:12px; border-radius:8px;">
                    Lihat Laporan
                </a>
            </div>
            <div style="overflow-y:auto;max-height:340px;">
                @forelse($semuaTransaksi as $t)
                <div style="padding:12px 20px; border-bottom:1px solid #f1f5f9;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="no-transaksi" style="font-size:12px;color:#1e293b;">{{ $t->no_transaksi }}</span>
                            <div style="font-size:12px;color:#64748b;margin-top:2px;">{{ $t->barang->nama_barang }}</div>
                        </div>
                        <div class="text-end">
                            @if($t->jenis === 'masuk')
                                <span class="badge badge-masuk rounded-pill px-2 py-1">+{{ number_format($t->mutasi_tambah) }}</span>
                            @else
                                <span class="badge badge-keluar rounded-pill px-2 py-1">-{{ number_format($t->mutasi_kurang) }}</span>
                            @endif
                            <div style="font-size:11px;color:#94a3b8;margin-top:2px;">
                                {{ $t->jenis === 'masuk' ? $t->waktu_masuk->format('d/m H:i') : $t->waktu_keluar->format('d/m H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5" style="color:#94a3b8;font-size:13px;">
                    <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                    Belum ada transaksi
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('mutasiChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($bulanLabels) !!},
        datasets: [
            {
                label: 'Masuk',
                data: {!! json_encode($dataMasuk) !!},
                backgroundColor: 'rgba(76,175,128,.75)',
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Keluar',
                data: {!! json_encode($dataKeluar) !!},
                backgroundColor: 'rgba(220,53,69,.65)',
                borderRadius: 6,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top', labels: { font: { family: 'Plus Jakarta Sans', size: 12 }, usePointStyle: true } }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>
@endpush

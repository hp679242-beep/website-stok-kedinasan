@extends('layouts.app')
@section('title', 'Input Barang Keluar')
@section('page-title', 'Input Barang Keluar')

@section('content')
<div class="page-header">
    <div>
        <h2>Input Barang Keluar</h2>
        <p>Catat pengeluaran barang dari gudang</p>
    </div>
    <a href="{{ route('transaksi-keluar.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header" style="background:linear-gradient(135deg,#fef2f2,#fff5f5);">
                <h5><i class="bi bi-box-arrow-up me-2 text-danger"></i>Form Pengeluaran Barang</h5>
            </div>
            <div class="p-4">
                @if($errors->any())
                <div class="alert alert-danger-custom mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('transaksi-keluar.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Barang <span class="text-danger">*</span></label>
                            <select name="barang_id" id="barang_id" class="form-select" required onchange="loadBarangInfo()">
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id }}"
                                            data-saldo="{{ $b->saldo_akhir }}"
                                            data-satuan="{{ $b->satuan }}"
                                            {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                                        [{{ $b->kode_barang }}] {{ $b->nama_barang }} (Stok: {{ number_format($b->saldo_akhir, 0) }} {{ $b->satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12" id="info-stok" style="display:none;">
                            <div style="background:#fef9c3;border:1px solid #fde047;border-radius:10px;padding:12px 16px;">
                                <span style="font-size:12px;color:#a16207;font-weight:600;">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Stok tersedia: <strong id="stok-display">-</strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jumlah Keluar <span class="text-danger">*</span></label>
                            <input type="number" name="mutasi_kurang" id="mutasi_kurang" class="form-control"
                                   value="{{ old('mutasi_kurang') }}" min="0.01" step="0.01"
                                   placeholder="0" required oninput="hitungSaldo()">
                            <div id="peringatan-stok" class="text-danger mt-1" style="font-size:12px;display:none;">
                                <i class="bi bi-exclamation-circle me-1"></i>Jumlah melebihi stok tersedia!
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Saldo Akhir (Estimasi)</label>
                            <input type="text" id="estimasi_saldo" class="form-control" disabled style="background:#f8fafc;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waktu Keluar <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="waktu_keluar" class="form-control"
                                   value="{{ old('waktu_keluar', now()->format('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tujuan / Penerima</label>
                            <input type="text" name="tujuan" class="form-control" value="{{ old('tujuan') }}"
                                   placeholder="Nama penerima / tujuan barang">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"
                                      placeholder="Keterangan tambahan">{{ old('keterangan') }}</textarea>
                        </div>
                        <div class="col-12 d-flex gap-2 justify-content-end border-top pt-3 mt-2">
                            <a href="{{ route('transaksi-keluar.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-emas" id="btn-submit">
                                <i class="bi bi-check-lg me-2"></i>Simpan Transaksi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentSaldo = 0;
function loadBarangInfo() {
    const sel = document.getElementById('barang_id');
    const opt = sel.options[sel.selectedIndex];
    const infoBox = document.getElementById('info-stok');
    if (sel.value) {
        currentSaldo = parseFloat(opt.dataset.saldo) || 0;
        const satuan = opt.dataset.satuan;
        document.getElementById('stok-display').textContent = currentSaldo.toLocaleString('id-ID') + ' ' + satuan;
        infoBox.style.display = 'block';
        hitungSaldo();
    } else {
        infoBox.style.display = 'none';
    }
}
function hitungSaldo() {
    const jumlah = parseFloat(document.getElementById('mutasi_kurang').value) || 0;
    const saldoAkhir = currentSaldo - jumlah;
    document.getElementById('estimasi_saldo').value = saldoAkhir.toLocaleString('id-ID');
    const warn = document.getElementById('peringatan-stok');
    if (jumlah > currentSaldo) {
        warn.style.display = 'block';
        document.getElementById('estimasi_saldo').style.color = '#dc2626';
    } else {
        warn.style.display = 'none';
        document.getElementById('estimasi_saldo').style.color = '#1e293b';
    }
}
document.addEventListener('DOMContentLoaded', loadBarangInfo);
</script>
@endpush

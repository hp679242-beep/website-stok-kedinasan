@extends('layouts.app')
@section('title', 'Input Barang Masuk')
@section('page-title', 'Input Barang Masuk')

@section('content')
<div class="page-header">
    <div>
        <h2>Input Barang Masuk</h2>
        <p>Catat penerimaan barang ke gudang</p>
    </div>
    <a href="{{ route('transaksi-masuk.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header" style="background:linear-gradient(135deg,#e8f5ee,#f0fdf4);">
                <h5><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Form Penerimaan Barang</h5>
            </div>
            <div class="p-4">
                @if($errors->any())
                <div class="alert alert-danger-custom mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('transaksi-masuk.store') }}" method="POST">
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
                                        [{{ $b->kode_barang }}] {{ $b->nama_barang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Info stok -->
                        <div class="col-12" id="info-stok" style="display:none;">
                            <div style="background:#f0fdf4;border:1px solid #86efac;border-radius:10px;padding:12px 16px;">
                                <span style="font-size:12px;color:#16a34a;font-weight:600;">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Stok saat ini: <strong id="stok-display">-</strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                            <input type="number" name="mutasi_tambah" id="mutasi_tambah" class="form-control"
                                   value="{{ old('mutasi_tambah') }}" min="0.01" step="0.01"
                                   placeholder="0" required oninput="hitungSaldo()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Saldo Akhir (Estimasi)</label>
                            <input type="text" id="estimasi_saldo" class="form-control" disabled style="background:#f8fafc;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waktu Masuk <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="waktu_masuk" class="form-control"
                                   value="{{ old('waktu_masuk', now()->format('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sumber / Pemasok</label>
                            <input type="text" name="sumber" class="form-control" value="{{ old('sumber') }}"
                                   placeholder="Nama pemasok / sumber barang">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"
                                      placeholder="Keterangan tambahan">{{ old('keterangan') }}</textarea>
                        </div>
                        <div class="col-12 d-flex gap-2 justify-content-end border-top pt-3 mt-2">
                            <a href="{{ route('transaksi-masuk.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-hijau">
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
    const jumlah = parseFloat(document.getElementById('mutasi_tambah').value) || 0;
    const saldoAkhir = currentSaldo + jumlah;
    document.getElementById('estimasi_saldo').value = saldoAkhir.toLocaleString('id-ID');
}
// Trigger on load if old value exists
document.addEventListener('DOMContentLoaded', loadBarangInfo);
</script>
@endpush

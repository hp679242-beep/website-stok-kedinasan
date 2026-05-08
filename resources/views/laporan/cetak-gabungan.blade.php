<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Gabungan Persediaan - Dinas Ketahanan Pangan & Peternakan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            color: #1e293b;
            background: #fff;
            padding: 20px 30px;
        }
        .kop {
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 4px double #c9a227;
            padding-bottom: 12px;
            margin-bottom: 6px;
        }
        .kop .logo { font-size: 40px; }
        .kop .instansi h1 { font-size: 16px; font-weight: 800; color: #1a4d2e; letter-spacing: -0.3px; }
        .kop .instansi p { font-size: 11px; color: #475569; margin-top: 2px; }
        .judul-laporan { text-align: center; margin: 16px 0 6px; }
        .judul-laporan h2 { font-size: 15px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #92400e; }
        .judul-laporan p { font-size: 11px; color: #475569; margin-top: 3px; }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        thead th {
            background: linear-gradient(135deg, #1a4d2e, #2d7a4f);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 9px 10px;
            text-align: left;
            border: 1px solid #145a35;
        }
        tbody td { padding: 8px 10px; border: 1px solid #e2e8f0; font-size: 11px; vertical-align: middle; }
        tbody tr:nth-child(even) { background: #f8fdf9; }
        tfoot td { padding: 9px 10px; background: #fff8e1; font-weight: 700; border: 2px solid #c9a227; font-size: 12px; }
        .kode { font-family: 'JetBrains Mono', monospace; font-size: 10px; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; }
        .plus { color: #16a34a; font-weight: 700; }
        .minus { color: #dc2626; font-weight: 700; }
        .saldo { font-family: 'JetBrains Mono', monospace; font-weight: 700; font-size: 12px; }
        .footer-sign { margin-top: 30px; display: flex; justify-content: space-between; }
        .sign-box { text-align: center; min-width: 180px; }
        .sign-box p { font-size: 11px; margin-bottom: 50px; }
        .sign-box .name { font-weight: 700; border-top: 1px solid #1e293b; padding-top: 4px; font-size: 11px; }
        .print-btn {
            position: fixed; top: 16px; right: 16px;
            background: #c9a227; color: #1a4d2e; border: none;
            padding: 8px 20px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;
        }
        .summary-strip {
            display: flex; gap: 16px; margin: 12px 0;
            padding: 10px 14px;
            background: #f0fdf4;
            border-radius: 8px;
            font-size: 11px;
        }
        .summary-strip span { font-weight: 600; }
        @media print { .print-btn { display: none; } body { padding: 10px 20px; } }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨️ Cetak</button>

    <div class="kop">
        <div class="logo">🌾</div>
        <div class="instansi">
            <h1>DINAS KETAHANAN PANGAN DAN PETERNAKAN</h1>
            <p>Sistem Informasi Manajemen Barang (SIMBA)</p>
            <p>Jl. Contoh No. 1, Kota, Provinsi | Telp. (021) 000-0000</p>
        </div>
    </div>

    <div class="judul-laporan">
        <h2>Laporan Gabungan Persediaan Barang</h2>
        <p>
            Periode: {{ \Carbon\Carbon::parse($request->dari_tanggal)->format('d F Y') }}
            s/d {{ \Carbon\Carbon::parse($request->sampai_tanggal)->format('d F Y') }}
        </p>
        <p style="font-size:10px; color:#94a3b8;">Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>
    </div>
    <hr class="divider">

    <!-- Ringkasan singkat -->
    <div class="summary-strip">
        <div>Total Jenis Barang: <span>{{ $ringkasan->count() }}</span></div>
        <div style="color:#16a34a;">Total Mutasi Masuk: <span>+{{ number_format($ringkasan->sum('mutasi_tambah'), 0) }}</span></div>
        <div style="color:#dc2626;">Total Mutasi Keluar: <span>-{{ number_format($ringkasan->sum('mutasi_kurang'), 0) }}</span></div>
        <div>Total Saldo Akhir: <span>{{ number_format($ringkasan->sum('saldo_akhir'), 0) }}</span></div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="11%">Kode Barang</th>
                <th width="28%">Nama Barang</th>
                <th width="7%">Satuan</th>
                <th width="12%">Saldo Awal</th>
                <th width="13%">Mutasi Tambah</th>
                <th width="13%">Mutasi Kurang</th>
                <th width="11%">Saldo Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ringkasan as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><span class="kode">{{ $r['barang']->kode_barang }}</span></td>
                <td>{{ $r['barang']->nama_barang }}</td>
                <td>{{ $r['barang']->satuan }}</td>
                <td style="text-align:right;">{{ number_format($r['saldo_awal'], 0) }}</td>
                <td style="text-align:right;">
                    @if($r['mutasi_tambah'] > 0)
                        <span class="plus">+{{ number_format($r['mutasi_tambah'], 0) }}</span>
                    @else
                        <span style="color:#94a3b8;">0</span>
                    @endif
                </td>
                <td style="text-align:right;">
                    @if($r['mutasi_kurang'] > 0)
                        <span class="minus">-{{ number_format($r['mutasi_kurang'], 0) }}</span>
                    @else
                        <span style="color:#94a3b8;">0</span>
                    @endif
                </td>
                <td style="text-align:right;"><span class="saldo">{{ number_format($r['saldo_akhir'], 0) }}</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center; padding:20px; color:#94a3b8;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
        @if($ringkasan->count() > 0)
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right; font-weight:800;">TOTAL KESELURUHAN:</td>
                <td style="text-align:right;">{{ number_format($ringkasan->sum('saldo_awal'), 0) }}</td>
                <td style="text-align:right; color:#16a34a;">+{{ number_format($ringkasan->sum('mutasi_tambah'), 0) }}</td>
                <td style="text-align:right; color:#dc2626;">-{{ number_format($ringkasan->sum('mutasi_kurang'), 0) }}</td>
                <td style="text-align:right; font-size:13px;">{{ number_format($ringkasan->sum('saldo_akhir'), 0) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer-sign">
        <div class="sign-box">
            <p>Dibuat Oleh,</p>
            <div class="name">{{ auth()->user()->name }}</div>
            <div style="font-size:10px;color:#64748b;">Administrator</div>
        </div>
        <div class="sign-box">
            <p>Mengetahui,<br>Kepala Dinas</p>
            <div class="name">(.................................)</div>
            <div style="font-size:10px;color:#64748b;">NIP. .........................</div>
        </div>
    </div>
</body>
</html>

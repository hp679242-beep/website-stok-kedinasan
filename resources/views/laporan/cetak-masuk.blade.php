<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Masuk - Dinas Ketahanan Pangan & Peternakan</title>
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
            border-bottom: 3px solid #1a4d2e;
            padding-bottom: 12px;
            margin-bottom: 6px;
        }
        .kop .logo {
            font-size: 40px;
        }
        .kop .instansi h1 {
            font-size: 16px;
            font-weight: 800;
            color: #1a4d2e;
            letter-spacing: -0.3px;
        }
        .kop .instansi p {
            font-size: 11px;
            color: #475569;
            margin-top: 2px;
        }
        .judul-laporan {
            text-align: center;
            margin: 16px 0 6px;
        }
        .judul-laporan h2 {
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #1a4d2e;
        }
        .judul-laporan p {
            font-size: 11px;
            color: #475569;
            margin-top: 3px;
        }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 10px 0; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        thead th {
            background: #1a4d2e;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #145a35;
        }
        tbody td {
            padding: 7px 10px;
            border: 1px solid #e2e8f0;
            font-size: 11px;
            vertical-align: middle;
        }
        tbody tr:nth-child(even) { background: #f8fdf9; }
        tfoot td {
            padding: 8px 10px;
            background: #e8f5ee;
            font-weight: 700;
            border: 1px solid #c8e6c9;
            font-size: 12px;
        }
        .no-trx {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            color: #16a34a;
            font-weight: 600;
        }
        .kode {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
        }
        .mutasi-plus { color: #16a34a; font-weight: 700; }
        .footer-sign {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .sign-box {
            text-align: center;
            min-width: 180px;
        }
        .sign-box p { font-size: 11px; margin-bottom: 50px; }
        .sign-box .name { font-weight: 700; border-top: 1px solid #1e293b; padding-top: 4px; font-size: 11px; }
        .print-btn {
            position: fixed;
            top: 16px; right: 16px;
            background: #1a4d2e;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        @media print {
            .print-btn { display: none; }
            body { padding: 10px 20px; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨️ Cetak</button>

    <!-- KOP SURAT -->
    <div class="kop">
        <div class="logo">🌾</div>
        <div class="instansi">
            <h1>DINAS KETAHANAN PANGAN DAN PETERNAKAN</h1>
            <p>Sistem Informasi Manajemen Barang (SIMBA)</p>
            <p>Jl. Contoh No. 1, Kota, Provinsi | Telp. (021) 000-0000</p>
        </div>
    </div>

    <!-- JUDUL -->
    <div class="judul-laporan">
        <h2>Laporan Barang Masuk</h2>
        <p>
            Periode: {{ \Carbon\Carbon::parse($request->dari_tanggal)->format('d F Y') }}
            s/d {{ \Carbon\Carbon::parse($request->sampai_tanggal)->format('d F Y') }}
            @if($selectedBarang) &nbsp;|&nbsp; Barang: {{ $selectedBarang->nama_barang }} @endif
        </p>
        <p style="font-size:10px; color:#94a3b8;">Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>
    </div>
    <hr class="divider">

    <!-- TABEL -->
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="13%">No. Transaksi</th>
                <th width="9%">Kode</th>
                <th width="20%">Nama Barang</th>
                <th width="6%">Satuan</th>
                <th width="9%">Saldo Awal</th>
                <th width="10%">Mutasi Tambah</th>
                <th width="9%">Saldo Akhir</th>
                <th width="10%">Sumber</th>
                <th width="10%">Waktu Masuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><span class="no-trx">{{ $t->no_transaksi }}</span></td>
                <td><span class="kode">{{ $t->barang->kode_barang }}</span></td>
                <td>{{ $t->barang->nama_barang }}</td>
                <td>{{ $t->barang->satuan }}</td>
                <td style="text-align:right;">{{ number_format($t->saldo_awal, 0) }}</td>
                <td style="text-align:right;"><span class="mutasi-plus">+{{ number_format($t->mutasi_tambah, 0) }}</span></td>
                <td style="text-align:right; font-weight:700;">{{ number_format($t->saldo_akhir, 0) }}</td>
                <td>{{ $t->sumber ?? '-' }}</td>
                <td>{{ $t->waktu_masuk->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align:center; padding:20px; color:#94a3b8;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
        @if($transaksis->count() > 0)
        <tfoot>
            <tr>
                <td colspan="5" style="text-align:right;">TOTAL MUTASI MASUK:</td>
                <td></td>
                <td style="text-align:right; color:#16a34a;">+{{ number_format($totalMutasi, 0) }}</td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- TANDA TANGAN -->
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

    <script>
        // Auto print on load
        window.onload = function() {
            // Small delay for fonts to load
            setTimeout(() => { /* optional: window.print(); */ }, 500);
        };
    </script>
</body>
</html>

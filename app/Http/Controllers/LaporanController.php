<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use App\Exports\LaporanMasukExport;
use App\Exports\LaporanKeluarExport;
use App\Exports\LaporanGabunganExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN BARANG MASUK
    |--------------------------------------------------------------------------
    */
    public function masuk(Request $request)
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        // Saat pertama kali halaman dibuka
        if (
            !$request->filled('dari_tanggal') ||
            !$request->filled('sampai_tanggal')
        ) {
            return view('laporan.masuk', [
                'transaksis'     => collect(),
                'totalMutasi'    => 0,
                'barangs'        => $barangs,
                'selectedBarang' => null,
            ]);
        }

        // Validasi
        $request->validate([
            'dari_tanggal'   => 'required|date',
            'sampai_tanggal' => 'required|date|after_or_equal:dari_tanggal',
        ]);

        // Query transaksi masuk
        $query = TransaksiMasuk::with(['barang', 'user'])
            ->whereDate('waktu_masuk', '>=', $request->dari_tanggal)
            ->whereDate('waktu_masuk', '<=', $request->sampai_tanggal);

        // Filter barang
        if ($request->filled('barang_id')) {
            $query->where('barang_id', $request->barang_id);
        }

        $transaksis = $query->orderBy('waktu_masuk', 'asc')->get();

        $totalMutasi = $transaksis->sum('mutasi_tambah');

        $selectedBarang = null;

        if ($request->filled('barang_id')) {
            $selectedBarang = Barang::find($request->barang_id);
        }

        // Export Excel
        if ($request->has('export_excel')) {

            $filename =
                'Laporan-Masuk-' .
                date('Ymd', strtotime($request->dari_tanggal)) .
                '-sd-' .
                date('Ymd', strtotime($request->sampai_tanggal)) .
                '.xlsx';

            return Excel::download(
                new LaporanMasukExport(
                    $request->dari_tanggal,
                    $request->sampai_tanggal,
                    $request->barang_id
                ),
                $filename
            );
        }

        // Cetak PDF / Print
        if ($request->has('cetak')) {

            return view('laporan.cetak-masuk', compact(
                'transaksis',
                'totalMutasi',
                'selectedBarang'
            ));
        }

        return view('laporan.masuk', compact(
            'transaksis',
            'totalMutasi',
            'barangs',
            'selectedBarang'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN BARANG KELUAR
    |--------------------------------------------------------------------------
    */
    public function keluar(Request $request)
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        // Saat pertama kali halaman dibuka
        if (
            !$request->filled('dari_tanggal') ||
            !$request->filled('sampai_tanggal')
        ) {
            return view('laporan.keluar', [
                'transaksis'     => collect(),
                'totalMutasi'    => 0,
                'barangs'        => $barangs,
                'selectedBarang' => null,
            ]);
        }

        // Validasi
        $request->validate([
            'dari_tanggal'   => 'required|date',
            'sampai_tanggal' => 'required|date|after_or_equal:dari_tanggal',
        ]);

        // Query transaksi keluar
        $query = TransaksiKeluar::with(['barang', 'user'])
            ->whereDate('waktu_keluar', '>=', $request->dari_tanggal)
            ->whereDate('waktu_keluar', '<=', $request->sampai_tanggal);

        // Filter barang
        if ($request->filled('barang_id')) {
            $query->where('barang_id', $request->barang_id);
        }

        $transaksis = $query->orderBy('waktu_keluar', 'asc')->get();

        $totalMutasi = $transaksis->sum('mutasi_kurang');

        $selectedBarang = null;

        if ($request->filled('barang_id')) {
            $selectedBarang = Barang::find($request->barang_id);
        }

        // Export Excel
        if ($request->has('export_excel')) {

            $filename =
                'Laporan-Keluar-' .
                date('Ymd', strtotime($request->dari_tanggal)) .
                '-sd-' .
                date('Ymd', strtotime($request->sampai_tanggal)) .
                '.xlsx';

            return Excel::download(
                new LaporanKeluarExport(
                    $request->dari_tanggal,
                    $request->sampai_tanggal,
                    $request->barang_id
                ),
                $filename
            );
        }

        // Cetak
        if ($request->has('cetak')) {

            return view('laporan.cetak-keluar', compact(
                'transaksis',
                'totalMutasi',
                'selectedBarang'
            ));
        }

        return view('laporan.keluar', compact(
            'transaksis',
            'totalMutasi',
            'barangs',
            'selectedBarang'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN GABUNGAN
    |--------------------------------------------------------------------------
    */
    public function gabungan(Request $request)
    {
        // Saat pertama buka halaman
        if (
            !$request->filled('dari_tanggal') ||
            !$request->filled('sampai_tanggal')
        ) {
            return view('laporan.gabungan', [
                'ringkasan' => collect(),
            ]);
        }

        // Validasi
        $request->validate([
            'dari_tanggal'   => 'required|date',
            'sampai_tanggal' => 'required|date|after_or_equal:dari_tanggal',
        ]);

        $barangs = Barang::with([

            'transaksiMasuk' => function ($q) use ($request) {
                $q->whereDate('waktu_masuk', '>=', $request->dari_tanggal)
                  ->whereDate('waktu_masuk', '<=', $request->sampai_tanggal);
            },

            'transaksiKeluar' => function ($q) use ($request) {
                $q->whereDate('waktu_keluar', '>=', $request->dari_tanggal)
                  ->whereDate('waktu_keluar', '<=', $request->sampai_tanggal);
            }

        ])->orderBy('kode_barang')->get();

        $ringkasan = $barangs->map(function ($barang) {

            return [
                'barang'          => $barang,
                'saldo_awal'      => $barang->saldo_awal,
                'mutasi_tambah'   => $barang->transaksiMasuk->sum('mutasi_tambah'),
                'mutasi_kurang'   => $barang->transaksiKeluar->sum('mutasi_kurang'),
                'saldo_akhir'     => $barang->saldo_akhir,
            ];
        });

        // Export Excel
        if ($request->has('export_excel')) {

            $filename =
                'Laporan-Gabungan-' .
                date('Ymd', strtotime($request->dari_tanggal)) .
                '-sd-' .
                date('Ymd', strtotime($request->sampai_tanggal)) .
                '.xlsx';

            return Excel::download(
                new LaporanGabunganExport(
                    $request->dari_tanggal,
                    $request->sampai_tanggal
                ),
                $filename
            );
        }

        // Cetak
        if ($request->has('cetak')) {

            return view('laporan.cetak-gabungan', compact(
                'ringkasan'
            ));
        }

        return view('laporan.gabungan', compact(
            'ringkasan'
        ));
    }
}
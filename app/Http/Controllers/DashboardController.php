<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang        = Barang::count();
        $totalMasukHariIni  = TransaksiMasuk::whereDate('waktu_masuk', today())->count();
        $totalKeluarHariIni = TransaksiKeluar::whereDate('waktu_keluar', today())->count();
        $totalNilaiStok     = Barang::sum('saldo_akhir');

        $transaksiTerbaru = TransaksiMasuk::with('barang', 'user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($t) {
                $t->jenis = 'masuk';
                return $t;
            });

        $transaksiKeluarTerbaru = TransaksiKeluar::with('barang', 'user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($t) {
                $t->jenis = 'keluar';
                return $t;
            });

        $semuaTransaksi = $transaksiTerbaru->concat($transaksiKeluarTerbaru)
            ->sortByDesc('created_at')
            ->take(10);

        // Data grafik bulanan
        $bulanLabels = [];
        $dataMasuk   = [];
        $dataKeluar  = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan         = now()->subMonths($i);
            $bulanLabels[] = $bulan->translatedFormat('M Y');
            $dataMasuk[]   = TransaksiMasuk::whereYear('waktu_masuk', $bulan->year)
                ->whereMonth('waktu_masuk', $bulan->month)
                ->sum('mutasi_tambah');
            $dataKeluar[] = TransaksiKeluar::whereYear('waktu_keluar', $bulan->year)
                ->whereMonth('waktu_keluar', $bulan->month)
                ->sum('mutasi_kurang');
        }

        return view('dashboard', compact(
            'totalBarang',
            'totalMasukHariIni',
            'totalKeluarHariIni',
            'totalNilaiStok',
            'semuaTransaksi',
            'bulanLabels',
            'dataMasuk',
            'dataKeluar'
        ));
    }
}

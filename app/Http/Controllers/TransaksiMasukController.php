<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiMasuk::with('barang', 'user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_transaksi', 'like', "%{$search}%")
                  ->orWhereHas('barang', fn($b) => $b->where('nama_barang', 'like', "%{$search}%")
                      ->orWhere('kode_barang', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('waktu_masuk', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('waktu_masuk', '<=', $request->sampai_tanggal);
        }

        $transaksis = $query->orderBy('waktu_masuk', 'desc')->paginate(10)->withQueryString();

        return view('transaksi.masuk.index', compact('transaksis'));
    }

    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('transaksi.masuk.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'    => 'required|exists:barangs,id',
            'mutasi_tambah'=> 'required|numeric|min:0.01',
            'sumber'       => 'nullable|max:255',
            'keterangan'   => 'nullable|max:500',
            'waktu_masuk'  => 'required|date',
        ], [
            'barang_id.required'     => 'Barang wajib dipilih.',
            'barang_id.exists'       => 'Barang tidak ditemukan.',
            'mutasi_tambah.required' => 'Jumlah mutasi tambah wajib diisi.',
            'mutasi_tambah.numeric'  => 'Jumlah harus berupa angka.',
            'mutasi_tambah.min'      => 'Jumlah harus lebih dari 0.',
            'waktu_masuk.required'   => 'Waktu masuk wajib diisi.',
        ]);

        DB::transaction(function () use ($request) {
            $barang     = Barang::lockForUpdate()->findOrFail($request->barang_id);
            $saldoAwal  = $barang->saldo_akhir;
            $saldoAkhir = $saldoAwal + $request->mutasi_tambah;

            TransaksiMasuk::create([
                'no_transaksi'  => TransaksiMasuk::generateNoTransaksi(),
                'barang_id'     => $barang->id,
                'saldo_awal'    => $saldoAwal,
                'mutasi_tambah' => $request->mutasi_tambah,
                'saldo_akhir'   => $saldoAkhir,
                'sumber'        => $request->sumber,
                'keterangan'    => $request->keterangan,
                'waktu_masuk'   => $request->waktu_masuk,
                'user_id'       => Auth::id(),
            ]);

            $barang->update(['saldo_akhir' => $saldoAkhir]);
        });

        return redirect()->route('transaksi-masuk.index')->with('success', 'Transaksi masuk berhasil disimpan.');
    }

    public function show(TransaksiMasuk $transaksiMasuk)
    {
        $transaksiMasuk->load('barang', 'user');
        return view('transaksi.masuk.show', compact('transaksiMasuk'));
    }

    public function destroy(TransaksiMasuk $transaksiMasuk)
    {
        DB::transaction(function () use ($transaksiMasuk) {
            $barang     = Barang::lockForUpdate()->findOrFail($transaksiMasuk->barang_id);
            $saldoBaru  = $barang->saldo_akhir - $transaksiMasuk->mutasi_tambah;

            if ($saldoBaru < 0) {
                throw new \Exception('Saldo tidak mencukupi untuk membatalkan transaksi ini.');
            }

            $barang->update(['saldo_akhir' => $saldoBaru]);
            $transaksiMasuk->delete();
        });

        return redirect()->route('transaksi-masuk.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}

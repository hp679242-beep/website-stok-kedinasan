<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiKeluar::with('barang', 'user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_transaksi', 'like', "%{$search}%")
                  ->orWhereHas('barang', fn($b) => $b->where('nama_barang', 'like', "%{$search}%")
                      ->orWhere('kode_barang', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('waktu_keluar', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('waktu_keluar', '<=', $request->sampai_tanggal);
        }

        $transaksis = $query->orderBy('waktu_keluar', 'desc')->paginate(10)->withQueryString();

        return view('transaksi.keluar.index', compact('transaksis'));
    }

    public function create()
    {
        $barangs = Barang::where('saldo_akhir', '>', 0)->orderBy('nama_barang')->get();
        return view('transaksi.keluar.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'    => 'required|exists:barangs,id',
            'mutasi_kurang'=> 'required|numeric|min:0.01',
            'tujuan'       => 'nullable|max:255',
            'keterangan'   => 'nullable|max:500',
            'waktu_keluar' => 'required|date',
        ], [
            'barang_id.required'     => 'Barang wajib dipilih.',
            'mutasi_kurang.required' => 'Jumlah mutasi kurang wajib diisi.',
            'mutasi_kurang.numeric'  => 'Jumlah harus berupa angka.',
            'mutasi_kurang.min'      => 'Jumlah harus lebih dari 0.',
            'waktu_keluar.required'  => 'Waktu keluar wajib diisi.',
        ]);

        DB::transaction(function () use ($request) {
            $barang = Barang::lockForUpdate()->findOrFail($request->barang_id);

            if ($barang->saldo_akhir < $request->mutasi_kurang) {
                throw new \Illuminate\Validation\ValidationException(
                    validator([], []),
                    back()->withErrors(['mutasi_kurang' => 'Stok tidak mencukupi. Saldo saat ini: ' . $barang->saldo_akhir . ' ' . $barang->satuan])
                );
            }

            $saldoAwal  = $barang->saldo_akhir;
            $saldoAkhir = $saldoAwal - $request->mutasi_kurang;

            TransaksiKeluar::create([
                'no_transaksi'  => TransaksiKeluar::generateNoTransaksi(),
                'barang_id'     => $barang->id,
                'saldo_awal'    => $saldoAwal,
                'mutasi_kurang' => $request->mutasi_kurang,
                'saldo_akhir'   => $saldoAkhir,
                'tujuan'        => $request->tujuan,
                'keterangan'    => $request->keterangan,
                'waktu_keluar'  => $request->waktu_keluar,
                'user_id'       => Auth::id(),
            ]);

            $barang->update(['saldo_akhir' => $saldoAkhir]);
        });

        return redirect()->route('transaksi-keluar.index')->with('success', 'Transaksi keluar berhasil disimpan.');
    }

    public function show(TransaksiKeluar $transaksiKeluar)
    {
        $transaksiKeluar->load('barang', 'user');
        return view('transaksi.keluar.show', compact('transaksiKeluar'));
    }

    public function destroy(TransaksiKeluar $transaksiKeluar)
    {
        DB::transaction(function () use ($transaksiKeluar) {
            $barang    = Barang::lockForUpdate()->findOrFail($transaksiKeluar->barang_id);
            $saldoBaru = $barang->saldo_akhir + $transaksiKeluar->mutasi_kurang;
            $barang->update(['saldo_akhir' => $saldoBaru]);
            $transaksiKeluar->delete();
        });

        return redirect()->route('transaksi-keluar.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}

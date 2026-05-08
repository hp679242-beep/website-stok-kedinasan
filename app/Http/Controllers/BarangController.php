<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                  ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        $barangs = $query->orderBy('kode_barang')->paginate(10)->withQueryString();

        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang|max:50',
            'nama_barang' => 'required|max:255',
            'satuan'      => 'required|max:50',
            'saldo_awal'  => 'required|numeric|min:0',
            'keterangan'  => 'nullable|max:500',
        ], [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique'   => 'Kode barang sudah digunakan.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'satuan.required'      => 'Satuan wajib diisi.',
            'saldo_awal.required'  => 'Saldo awal wajib diisi.',
            'saldo_awal.numeric'   => 'Saldo awal harus berupa angka.',
            'saldo_awal.min'       => 'Saldo awal tidak boleh negatif.',
        ]);

        Barang::create([
            'kode_barang' => strtoupper($request->kode_barang),
            'nama_barang' => $request->nama_barang,
            'satuan'      => $request->satuan,
            'saldo_awal'  => $request->saldo_awal,
            'saldo_akhir' => $request->saldo_awal,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id . '|max:50',
            'nama_barang' => 'required|max:255',
            'satuan'      => 'required|max:50',
            'saldo_awal'  => 'required|numeric|min:0',
            'keterangan'  => 'nullable|max:500',
        ]);

        // Hitung ulang saldo akhir berdasarkan mutasi
        $totalMasuk  = $barang->transaksiMasuk()->sum('mutasi_tambah');
        $totalKeluar = $barang->transaksiKeluar()->sum('mutasi_kurang');
        $saldoAkhir  = $request->saldo_awal + $totalMasuk - $totalKeluar;

        $barang->update([
            'kode_barang' => strtoupper($request->kode_barang),
            'nama_barang' => $request->nama_barang,
            'satuan'      => $request->satuan,
            'saldo_awal'  => $request->saldo_awal,
            'saldo_akhir' => $saldoAkhir,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->transaksiMasuk()->count() > 0 || $barang->transaksiKeluar()->count() > 0) {
            return back()->with('error', 'Barang tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function show(Barang $barang)
    {
        $transaksiMasuk  = $barang->transaksiMasuk()->with('user')->orderBy('waktu_masuk', 'desc')->get();
        $transaksiKeluar = $barang->transaksiKeluar()->with('user')->orderBy('waktu_keluar', 'desc')->get();
        return view('barang.show', compact('barang', 'transaksiMasuk', 'transaksiKeluar'));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'satuan',
        'saldo_awal',
        'saldo_akhir',
        'keterangan',
    ];

    public function transaksiMasuk()
    {
        return $this->hasMany(TransaksiMasuk::class);
    }

    public function transaksiKeluar()
    {
        return $this->hasMany(TransaksiKeluar::class);
    }

    public function getTotalMutasiTambahAttribute()
    {
        return $this->transaksiMasuk()->sum('mutasi_tambah');
    }

    public function getTotalMutasiKurangAttribute()
    {
        return $this->transaksiKeluar()->sum('mutasi_kurang');
    }
}

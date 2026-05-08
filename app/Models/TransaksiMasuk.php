<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransaksiMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_transaksi',
        'barang_id',
        'saldo_awal',
        'mutasi_tambah',
        'saldo_akhir',
        'sumber',
        'keterangan',
        'waktu_masuk',
        'user_id',
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateNoTransaksi()
    {
        $prefix = 'TM-' . date('Ymd');
        $last = self::where('no_transaksi', 'like', $prefix . '%')
            ->orderBy('no_transaksi', 'desc')
            ->first();

        if ($last) {
            $lastNumber = (int) substr($last->no_transaksi, -4);
            return $prefix . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }

        return $prefix . '-0001';
    }
}

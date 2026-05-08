<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@disnakpan.go.id',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Sample barang
        $barangs = [
            ['kode_barang' => 'BRG-001', 'nama_barang' => 'Pakan Ternak Sapi',      'satuan' => 'kg',    'saldo_awal' => 500],
            ['kode_barang' => 'BRG-002', 'nama_barang' => 'Vaksin PMK',              'satuan' => 'vial',  'saldo_awal' => 100],
            ['kode_barang' => 'BRG-003', 'nama_barang' => 'Obat Cacing Ternak',      'satuan' => 'botol', 'saldo_awal' => 50],
            ['kode_barang' => 'BRG-004', 'nama_barang' => 'Benih Jagung Hibrida',    'satuan' => 'kg',    'saldo_awal' => 200],
            ['kode_barang' => 'BRG-005', 'nama_barang' => 'Pupuk Organik',           'satuan' => 'sak',   'saldo_awal' => 300],
            ['kode_barang' => 'BRG-006', 'nama_barang' => 'Vitamin Ternak',          'satuan' => 'botol', 'saldo_awal' => 75],
            ['kode_barang' => 'BRG-007', 'nama_barang' => 'Alat Suntik Veteriner',   'satuan' => 'unit',  'saldo_awal' => 20],
            ['kode_barang' => 'BRG-008', 'nama_barang' => 'Kantong Plastik Pakan',   'satuan' => 'pak',   'saldo_awal' => 150],
        ];

        foreach ($barangs as $b) {
            Barang::create([
                'kode_barang' => $b['kode_barang'],
                'nama_barang' => $b['nama_barang'],
                'satuan'      => $b['satuan'],
                'saldo_awal'  => $b['saldo_awal'],
                'saldo_akhir' => $b['saldo_awal'],
            ]);
        }
    }
}

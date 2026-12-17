<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Gamemaker', 'email' => 'admin@sintik.test',
            'password' => Hash::make('password123'), 'role' => 'admin']);
        User::create(['name' => 'Warga Distrik', 'email' => 'user@sintik.test',
            'password' => Hash::make('password123'), 'role' => 'user']);

        $d1 = Lokasi::create([
        'nama' => 'Distrik 1',
        'gedung' => 'Gedung Rektorat Universitas Andalas',
        'penanggung_jawab' => 'Pengelola TI Rektorat',
        ]);
        $d2 = Lokasi::create([
        'nama' => 'Distrik 2',
        'gedung' => 'Gedung Fakultas Teknologi Informasi',
        'penanggung_jawab' => 'Pengelola TI Fakultas',
        ]);
        $d3 = Lokasi::create([
        'nama' => 'Distrik 3',
        'gedung' => 'Gedung Perpustakaan Universitas Andalas',
        'penanggung_jawab' => 'Pengelola TI Perpustakaan',
        ]);


        $data = [
            ['TRB-D2-001', 'Server Rack Dell', 'server', '2019-03-10', 'baik', $d2->id],
            ['TRB-D2-002', 'Switch Cisco 24 Port', 'switch', '2021-06-01', 'baik', $d2->id],
            ['TRB-D2-003', 'UPS APC 1500VA', 'ups', '2020-11-30', 'baik', $d2->id],
            ['TRB-D3-001', 'Access Point Ubiquiti', 'access_point', '2022-01-15', 'baik', $d3->id],
            ['TRB-D3-002', 'Switch TP-Link 8 Port', 'switch', '2023-02-20', 'baik', $d3->id],
            ['TRB-D1-001', 'PC Lab 01', 'pc', '2018-08-20', 'perlu_servis', $d1->id],
            ['TRB-D1-002', 'Proyektor Epson', 'proyektor', '2017-05-05', 'rusak', $d1->id],
            ['TRB-D1-003', 'PC Lab 02', 'pc', '2024-07-01', 'baik', $d1->id],
        ];
        foreach ($data as [$kode, $nama, $kat, $tgl, $kondisi, $lok]) {
            Aset::create(['kode' => $kode, 'nama' => $nama, 'kategori' => $kat,
                'tanggal_beli' => $tgl, 'kondisi' => $kondisi, 'lokasi_id' => $lok, 'status' => 'aktif']);
        }

        Aset::rapikanSemua();
    }
}
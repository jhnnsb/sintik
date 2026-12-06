<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $asets = Aset::with(['lokasi', 'laporans'])->where('status', 'aktif')->get();

        $total = $asets->count();
        $kritis = $asets->filter(fn ($a) => $a->skor < 50)->count();
        $gugur = Aset::where('status', 'gugur')->count();
        $terbuka = Laporan::where('status', '!=', 'selamat')->count();

        $perKategori = $asets->groupBy('kategori')->map->count();

        $peringkat = $asets->groupBy('lokasi_id')->map(fn ($g) => [
        'nama' => $g->first()->lokasi->nama,
        'jumlah' => $g->count(),
        'rata' => round($g->avg('skor')),
        ])->sortByDesc('rata')->values();
        
        return view('dashboard', compact('total', 'kritis', 'gugur', 'terbuka', 'perKategori', 'peringkat'));
    }
}

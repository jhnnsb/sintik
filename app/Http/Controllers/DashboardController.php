<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Laporan;
use App\Models\Lokasi;

class DashboardController extends Controller
{
    public function index()
        {
        $admin = auth()->user()->isAdmin();
        $asets = Aset::with(['lokasi', 'laporans'])->where('status', 'aktif')->get();
        $aktif = $asets->count();
        $gugur = Aset::where('status', 'gugur')->count();
        $juara = $asets->filter(fn ($a) => $a->skor >= 80)->count();
        $kritis = $asets->filter(fn ($a) => $a->skor < 50)->count();
        $arsip = Laporan::count();
        $menunggu = Laporan::where('ditinjau', false)
        ->whereHas('pelapor', fn ($q) => $q->where('role', '!=', 'admin'))
        ->count();
        $perKategori = $asets->groupBy('kategori')->map->count();
        $peringkat = $asets->groupBy('lokasi_id')->map(fn ($g) => [
        'nama' => $g->first()->lokasi->nama,
        'jumlah' => $g->count(),
        'rata' => round($g->avg('skor')),
        ])->sortByDesc('rata')->values();
        $aktivitas = $this->aktivitasTerbaru($admin);
        return view('dashboard', compact(
        'aktif', 'gugur', 'juara', 'kritis', 'arsip', 'menunggu',
        'perKategori', 'peringkat', 'aktivitas'
        ));
        }

        // Gabungan kejadian terbaru dari beberapa tabel (5 terbaru)
        private function aktivitasTerbaru(bool $admin)
        {
        $daftar = collect();
        foreach (Aset::with('lokasi')->latest()->take(5)->get() as $a) {
        $daftar->push([
        'jenis' => 'tribut',
        'teks' => "Tribut {$a->kode} ({$a->nama}) didaftarkan di {$a->lokasi->nama}.",
        'waktu' => $a->created_at,
        ]);
        }
        $laporan = Laporan::with(['aset', 'pelapor'])->latest();
        if (! $admin) {
        $laporan->where('user_id', auth()->id()); // user hanya melihat laporannya sendiri
        }
        foreach ($laporan->take(5)->get() as $l) {
        $siapa = $admin ? $l->pelapor->name : 'Anda';
        $daftar->push([
        'jenis' => 'laporan',
        'teks' => "Laporan {$l->jenis} untuk {$l->aset->kode} dikirim oleh {$siapa}.",
        'waktu' => $l->created_at,
        ]);
        }
        
        if ($admin) {
        $ditinjau = Laporan::with('aset')->whereNotNull('ditinjau_pada')
        ->orderByDesc('ditinjau_pada')->take(5)->get();
        foreach ($ditinjau as $l) {
        $daftar->push([
        'jenis' => 'tinjau',
        'teks' => "Laporan untuk {$l->aset->kode} ditandai sudah ditinjau.",
        'waktu' => $l->ditinjau_pada,
        ]);
        }
        }
        foreach (Lokasi::orderByDesc('updated_at')->take(3)->get() as $d) {
        $daftar->push([
        'jenis' => 'distrik',
        'teks' => "Data {$d->nama} ({$d->gedung}) diperbarui.",
        'waktu' => $d->updated_at,
        ]);
        }
        return $daftar
        ->filter(fn ($x) => $x['waktu'] !== null)
        ->sortByDesc(fn ($x) => $x['waktu']->timestamp)
        ->take(5)
        ->values();
        }
}

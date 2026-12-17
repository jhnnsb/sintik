<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    private array $aturan = [
    'nama' => 'required|max:100',
    'gedung' => 'required|max:100',
    'penanggung_jawab' => 'nullable|max:100',
    ];
    public function index()
    {
    $lokasis = Lokasi::withCount('asets')->orderBy('nama')->get();
    return view('lokasi.index', compact('lokasis'));
    }
    public function create()
    {
    return view('lokasi.create');
    }
    public function store(Request $request)
    {
    Lokasi::create($request->validate($this->aturan));
    return redirect()->route('lokasi.index')->with('success', 'Distrik baru berhasil dibuka.');
    }
    public function edit(Lokasi $lokasi)
    {
    return view('lokasi.edit', compact('lokasi'));
    }
    public function update(Request $request, Lokasi $lokasi)
    {
    $lokasi->update($request->validate($this->aturan));
    \App\Models\Aset::rapikanSemua();
    return redirect()->route('lokasi.index')->with('success', 'Distrik diperbarui.');
    }
    public function destroy(Lokasi $lokasi)
    {
    if ($lokasi->asets()->exists()) {
    return back()->withErrors(['hapus' => 'Distrik masih punya tribut.']);
    }
    $lokasi->delete();
    return redirect()->route('lokasi.index')->with('success', 'Distrik dihapus.');
    }
}

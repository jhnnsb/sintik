<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function boleh(Laporan $laporan): void
    {
        $u = auth()->user();
        abort_unless(
            $u->isAdmin() || ($laporan->user_id === $u->id && $laporan->status === 'dilaporkan'),
            403
        );
    }

    public function index()
    {
        $query = Laporan::with(['aset', 'pelapor'])->latest();
        if (! auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }
        return view('laporan.index', ['laporans' => $query->get()]);
    }

    public function create()
    {
        $asets = Aset::where('status', 'aktif')->orderBy('nama')->get();
        return view('laporan.create', compact('asets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'aset_id' => 'required|exists:asets,id',
            'jenis' => 'required|in:kerusakan,servis,penggantian',
            'deskripsi' => 'required|min:10',
        ]);
        $data['user_id'] = auth()->id();
        $data['status'] = 'dilaporkan';
        Laporan::create($data);
        
        if ($data['jenis'] === 'kerusakan') {
        Aset::where('id', $data['aset_id'])
            ->where('kondisi', 'baik')
            ->update(['kondisi' =>'perlu_servis']);
        }
        return redirect()->route('laporan.index')->with('success', 'Sinyal bantuan terkirim.');
    }

    public function edit(Laporan $laporan)
    {
        $this->boleh($laporan);
        return view('laporan.edit', compact('laporan'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $this->boleh($laporan);

        if (auth()->user()->isAdmin()) {
            $data = $request->validate([
                'deskripsi' => 'required|min:10',
                'status' => 'required|in:dilaporkan,bertarung,selamat',
                'biaya' => 'nullable|integer|min:0',
                'tanggal_servis' => 'nullable|date',
                'tanggal_selesai_servis' =>'required_if:status,selamat|nullable|date|after_or_equal:tanggal_servis',
            ]);
        } else {
            $data = $request->validate(['deskripsi' => 'required|min:10']);
        }
        $laporan->update($data);

        if (($data['status'] ?? null) === 'selamat') {
            $laporan->aset->update(['kondisi' => 'baik']);
        }
        return redirect()->route('laporan.index')->with('success', 'Log arena diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        $this->boleh($laporan);
        $laporan->delete();
        return redirect()->route('laporan.index')->with('success', 'Log arena dihapus.');
    }

    // Admin menandai laporan sudah ditinjau (tersimpan di database)
    public function tinjau(Laporan $laporan)
    {
        if ($laporan->pelapor->isAdmin()) {
            return back()->with('success', 'Laporan dari admin tidak perlu ditinjau.');
        }

        $laporan->update([
        'ditinjau' => true,
        'ditinjau_pada' => now(),
        ]);

        return back()->with('success', 'Laporan ditandai sudah ditinjau.');
    }
}


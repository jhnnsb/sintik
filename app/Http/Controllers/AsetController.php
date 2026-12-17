<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class AsetController extends Controller
{
   private function aturan(): array
   {
      return [
            'nama' => 'required|max:150',
            'kategori' => ['required', Rule::in(Aset::KATEGORI)],
            'spesifikasi' => 'nullable|max:1000',
            'tanggal_beli' => 'required|date|before_or_equal:today',
            'kondisi' => 'required|in:baik,perlu_servis,rusak',
            'status' => 'required|in:aktif,gugur',
            'lokasi_id' => 'required|exists:lokasis,id',
            ];
   }

   // Nomor berikutnya untuk pasangan kategori + distrik
   private function nomorBerikutnya(string $kategori, int $lokasiId): int
   {
      return (int) Aset::where('kategori', $kategori)
         ->where('lokasi_id', $lokasiId)
         ->max('nomor') + 1;
   }
 
   public function index(Request $request)
   {
      $asets = Aset::with(['lokasi', 'laporans'])
         ->when($request->q, function ($query, $q) {
            $query->where(function ($w) use ($q) {
               $w->where('nama', 'like', "%$q%")->orWhere('kode', 'like', "%$q%");
            });
         })
         ->latest()->get();
   
      return view('aset.index', compact('asets'));
   }

   public function create()
   {
         return view('aset.create', ['lokasis' => Lokasi::orderBy('nama')->get()]);
   }
 
   public function store(Request $request)
   {
      $data = $request->validate($this->aturan());
 
      DB::transaction(function () use ($data) {
         $lokasiId = (int) $data['lokasi_id'];
         $nomor = $this->nomorBerikutnya($data['kategori'], $lokasiId);
 
         $data['nomor'] = $nomor;
         $data['kode'] = Aset::buatKode($data['kategori'], $lokasiId, $nomor);
         Aset::create($data);
      });
 
        return redirect()->route('aset.index')->with('success', 'Tribut baru terdaftar.');
   }

   public function edit(Aset $aset)
   {
      return view('aset.edit', ['aset' => $aset, 'lokasis' => Lokasi::orderBy('nama')->get()]);
   }
 
   public function update(Request $request, Aset $aset)
   {
         $data = $request->validate($this->aturan());
      
         DB::transaction(function () use ($data, $aset) {
            $kategoriLama = $aset->kategori;
            $lokasiLama = (int) $aset->lokasi_id;
            $nomorLama = (int) $aset->nomor;
            $lokasiBaru = (int) $data['lokasi_id'];
            
            $pindah = $kategoriLama !== $data['kategori'] || $lokasiLama !== $lokasiBaru;
            
            if ($pindah) {
               // masuk ke urutan paling belakang di kelompok baru
               $nomor = $this->nomorBerikutnya($data['kategori'], $lokasiBaru);
               $data['nomor'] = $nomor;
               $data['kode'] = Aset::buatKode($data['kategori'], $lokasiBaru, $nomor);
            }

            $aset->update($data);

            if ($pindah) {
               // rapikan kelompok lama
               Aset::rapikanNomor($kategoriLama, $lokasiLama, $nomorLama);
            }
      });
 
      return redirect()->route('aset.index')->with('success', 'Tribut diperbarui.');
   }
 
   public function destroy(Aset $aset)
   {
         DB::transaction(function () use ($aset) {
            $kategori = $aset->kategori;
            $lokasiId = (int) $aset->lokasi_id;
            $nomor = (int) $aset->nomor;
            
            $aset->delete();
            Aset::rapikanNomor($kategori, $lokasiId, $nomor);
         });
 
         return redirect()->route('aset.index')->with('success', 'Tribut dihapus dan nomor dirapikan.');
   }
 
   // Halaman publik hasil pindai QR. Dicari lewat ID (stabil), bukan lewat kode.
   public function kartu(Aset $aset)
   {
      $aset->load(['lokasi', 'laporans']);
      $writer = new Writer(new ImageRenderer(new RendererStyle(180), new SvgImageBackEnd()));
      $svg = $writer->writeString(route('aset.kartu', $aset));
      $svg = preg_replace('/^<\?xml.*?\?>\s*/', '', $svg);
      
      return view('aset.kartu', compact('aset', 'svg'));
   }
}
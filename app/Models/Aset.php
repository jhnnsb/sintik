<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Aset extends Model
{
    protected $table = 'asets';

    public const KATEGORI = ['server', 'switch', 'access_point', 'pc', 'ups', 'proyektor'];
    
    // Kode kategori untuk Kode Tribut. Ubah di sini jika ada yang ingin diganti.
    public const KODE_KATEGORI = [
        'server' => 'SVR',
        'switch' => 'SWC',
        'access_point' => 'ACP',
        'pc' => 'PC',
        'ups' => 'UPS',
        'proyektor' => 'PRY',
    ];

    protected $fillable = ['kode', 'nomor', 'nama', 'kategori', 'spesifikasi', 'tanggal_beli', 'kondisi', 'status', 'lokasi_id'];
    
    protected $casts = ['tanggal_beli' => 'date'];
 
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }

    // Peluang Bertahan 0-100 (dihitung otomatis)
    public function getSkorAttribute(): int
    {
        $umur = now()->year - $this->tanggal_beli->year;
        $skor = 100 - ($umur * 8);
        if ($this->kondisi === 'perlu_servis') $skor -= 20;
        if ($this->kondisi === 'rusak') $skor -= 50;
        
        $terakhir = $this->laporans->where('status', 'selamat')->max('updated_at');
        $acuan = $terakhir ?? $this->tanggal_beli;
        if ($acuan->diffInDays(now()) > 180) $skor -= 15;
        
        return max(0, min(100, $skor));
    }

    public function getLabelSkorAttribute(): string
    {
        if ($this->skor >= 80) return 'Juara';
        if ($this->skor >= 50) return 'Bertahan';
        return 'Kritis';
    }

    // ===== Kode Tribut otomatis =====
 
    // Contoh hasil: SRV-D2-001
    public static function buatKode(string $kategori, int $lokasiId, int $nomor): string
    {
        $lokasi = Lokasi::findOrFail($lokasiId);
        $urut = str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
        
        return self::KODE_KATEGORI[$kategori].'-'.$lokasi->kode_distrik.'-'.$urut;
    }

    // Setelah sebuah tribut keluar dari kelompok (dihapus/pindah), semua nomor di
    // atasnya turun satu. Diproses dari kecil ke besar agar kode tidak bentrok.
    public static function rapikanNomor(string $kategori, int $lokasiId, int $dariNomor): void
    {
        $daftar = self::where('kategori', $kategori)
            ->where('lokasi_id', $lokasiId)
            ->where('nomor', '>', $dariNomor)
            ->orderBy('nomor')
            ->get();

        foreach ($daftar as $item) {
            $nomorBaru = $item->nomor - 1;
            $item->update([
                'nomor' => $nomorBaru,
                'kode' => self::buatKode($kategori, $lokasiId, $nomorBaru),
            ]);
        }
    }

    // Menomori ulang SEMUA tribut (urut berdasarkan ID) per kategori + distrik.
    // Dipakai sekali untuk data lama, dan saat nama distrik diubah.
    public static function rapikanSemua(): void
    {
        DB::transaction(function () {
            self::query()->update(['kode' => DB::raw("CONCAT('TMP-', id)")]);
 
            $kelompok = self::orderBy('id')->get()
                ->groupBy(fn ($a) => $a->kategori.'|'.$a->lokasi_id);
 
            foreach ($kelompok as $daftar) {
                foreach ($daftar->values() as $i => $item) {
                    $nomor = $i + 1;
                    $item->update([
                        'nomor' => $nomor,
                        'kode' => self::buatKode($item->kategori, $item->lokasi_id, $nomor),
                    ]);
                }
            }
        });
    }
}
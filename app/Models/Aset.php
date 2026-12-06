<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    protected $table = 'asets';
    
    public const KATEGORI = ['server', 'switch', 'access_point', 'pc', 'ups', 'proyektor'];

    protected $fillable = ['kode', 'nama', 'kategori', 'spesifikasi', 'tanggal_beli', 'kondisi', 'status', 'lokasi_id'];

    protected $casts = ['tanggal_beli' => 'date'];

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }
    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }

    // Peluang Bertahan 0-100 (tidak disimpan, dihitung setiap dipanggil)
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
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
 protected $table = 'lokasis';
 protected $fillable = ['nama', 'gedung', 'penanggung_jawab'];

 public function asets()
 {
     return $this->hasMany(Aset::class);
 }
 
 // "Distrik 2" -> "D2". Jika nama tidak berisi angka, dipakai ID distrik.
 public function getKodeDistrikAttribute(): string
 {
     preg_match('/\d+/', $this->nama, $cocok);
     
     return 'D'.($cocok[0] ?? $this->id);
 }
}
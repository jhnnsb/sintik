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
}
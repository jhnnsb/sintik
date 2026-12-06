<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporans';
    protected $casts = ['tanggal_servis' => 'date'];
    protected $fillable = ['aset_id', 'user_id', 'jenis', 'deskripsi', 'status', 'biaya', 'tanggal_servis'];

    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporans';

    protected $fillable = [
        'aset_id', 'user_id', 'jenis', 'deskripsi', 'status',
        'biaya', 'tanggal_servis', 'tanggal_selesai_servis', 'ditinjau', 'ditinjau_pada', 'ditinjau_oleh', 'ditinjau_keterangan', 'ditinjau_status',
    ];

    protected $casts = [
        'tanggal_servis' => 'date',
        'tanggal_selesai_servis' => 'date',
        'ditinjau' => 'boolean',
        'ditinjau_pada' => 'datetime',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

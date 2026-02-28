<?php

namespace Presensi\Pegawai\Models;

use Winter\Storm\Database\Model;
use Carbon\Carbon;

class Presensi extends Model
{
    protected $table = 'presensi_presensi';

    protected $fillable = ['pegawai_id', 'tipe', 'waktu'];

    protected $dates = ['waktu'];
    public $timestamps = false;
    public $belongsTo = [
        'pegawai' => [
            'Presensi\Pegawai\Models\Pegawai',
            'key' => 'pegawai_id'
        ]
    ];

    // Scope untuk hari ini
    public function scopeHariIni($query)
    {
        return $query->whereDate('waktu', Carbon::today());
    }
}
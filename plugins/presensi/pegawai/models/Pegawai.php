<?php

namespace Presensi\Pegawai\Models;

use Winter\Storm\Database\Model;

class Pegawai extends Model
{
    protected $table = 'presensi_pegawai';

    protected $fillable = ['nama', 'email', 'password'];
    public $timestamps = false;
    public $hasMany = [
        'presensi' => [
            'Presensi\Pegawai\Models\Presensi',
            'key' => 'pegawai_id'
        ]
    ];

    // Hash password otomatis kalau ada
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}
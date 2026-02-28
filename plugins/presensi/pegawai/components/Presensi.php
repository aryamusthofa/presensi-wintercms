<?php

namespace Presensi\Pegawai\Components;

use Cms\Classes\ComponentBase;
use Presensi\Pegawai\Models\Pegawai;

class Presensi extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Presensi Component',
            'description' => 'Komponen untuk presensi pegawai'
        ];
    }

    public function onRun()
    {
        $this->page['pegawai'] = Pegawai::find(auth()->user()->id);  // Sesuaikan
    }
}
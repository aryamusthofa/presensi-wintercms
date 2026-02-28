<?php

namespace Presensi\Pegawai\Controllers;

use Backend\Classes\Controller;
use Presensi\Pegawai\Models\Pegawai;
use Presensi\Pegawai\Models\Presensi as PresensiModel;
use Flash;
use Carbon\Carbon;

class Pegawaipresensi extends Controller
{
    public $implement = [];

    public function index()
    {
        $this->pageTitle = 'Presensi Pegawai';
        $this->vars['pegawai'] = Pegawai::find(1);  // John Doe ID 1
    }

    public function onMasuk()
    {
        $pegawai = Pegawai::find(1);

        $sudahMasuk = PresensiModel::where('pegawai_id', $pegawai->id)
            ->where('tipe', 'masuk')
            ->whereDate('waktu', Carbon::today())
            ->exists();

        if ($sudahMasuk) {
            Flash::warning('Anda sudah presensi masuk hari ini.');
            return;
        }

        PresensiModel::create([
            'pegawai_id' => $pegawai->id,
            'tipe' => 'masuk',
            'waktu' => Carbon::now()
        ]);

        Flash::success('Presensi masuk berhasil pada ' . Carbon::now()->format('H:i:s'));
    }

    public function onPulang()
    {
        $pegawai = Pegawai::find(1);

        $belumMasuk = PresensiModel::where('pegawai_id', $pegawai->id)
            ->where('tipe', 'masuk')
            ->whereDate('waktu', Carbon::today())
            ->doesntExist();

        if ($belumMasuk) {
            Flash::error('Anda belum presensi masuk hari ini.');
            return;
        }

        $sudahPulang = PresensiModel::where('pegawai_id', $pegawai->id)
            ->where('tipe', 'pulang')
            ->whereDate('waktu', Carbon::today())
            ->exists();

        if ($sudahPulang) {
            Flash::warning('Anda sudah presensi pulang hari ini.');
            return;
        }

        PresensiModel::create([
            'pegawai_id' => $pegawai->id,
            'tipe' => 'pulang',
            'waktu' => Carbon::now()
        ]);

        Flash::success('Presensi pulang berhasil pada ' . Carbon::now()->format('H:i:s'));
    }
}
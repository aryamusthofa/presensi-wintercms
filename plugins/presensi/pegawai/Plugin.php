<?php

namespace Presensi\Pegawai;

use System\Classes\PluginBase;
use Backend\Facades\Backend;
use Backend\Models\UserRole;

class Plugin extends PluginBase
{
    public function pluginDetails(): array
    {
        return [
            'name'        => 'presensi.pegawai::lang.plugin.name',
            'description' => 'presensi.pegawai::lang.plugin.description',
            'author'      => 'Presensi',
            'icon'        => 'icon-leaf'
        ];
    }

    public function register(): void
    {
        // Daftarkan komponen jika perlu
    }

    public function boot(): void
    {
        // Boot permissions, navigation, dll. hanya jika diperlukan
    }

    public function registerComponents(): array
    {
        return [
            'Presensi\Pegawai\Components\Presensi' => 'presensi',  // Namespace full
        ];
    }

    public function registerPermissions(): array
    {
        return [
            'presensi.pegawai.access_presensi' => [
                'tab' => 'presensi.pegawai::lang.plugin.name',
                'label' => 'Access Presensi Pegawai',
                'roles' => [UserRole::CODE_DEVELOPER, UserRole::CODE_PUBLISHER],
            ],
        ];
    }

    public function registerNavigation(): array
    {
        return [
            'presensi' => [
                'label'       => 'Presensi Pegawai',
                'url' => Backend::url('presensi/pegawai/pegawaipresensi'),  // Nama class baru, huruf kecil
                'icon'        => 'icon-clock-o',
                'permissions' => ['presensi.pegawai.*'],
                'order'       => 500,
            ],
        ];
    }
}
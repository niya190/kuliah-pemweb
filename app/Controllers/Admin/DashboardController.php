<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use App\Models\DosenModel;
use App\Models\MataKuliahModel;
use App\Models\RuanganModel;
use App\Models\JadwalModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $mMhs = new MahasiswaModel();
        $mDos = new DosenModel();
        $mMk  = new MataKuliahModel();
        $mRu  = new RuanganModel();
        $mJd  = new JadwalModel();

        $data = [
            'title' => 'Dashboard Admin',
            'count_mahasiswa' => $mMhs->countAllResults(false),
            'count_dosen'     => $mDos->countAllResults(false),
            'count_matkul'    => $mMk->countAllResults(false),
            'count_ruangan'   => $mRu->countAllResults(false),
            'count_jadwal'    => $mJd->countAllResults(false),
        ];

        echo view('layout/header', $data);
        echo view('dashboard/admin', $data);
        echo view('layout/footer');
    }
}

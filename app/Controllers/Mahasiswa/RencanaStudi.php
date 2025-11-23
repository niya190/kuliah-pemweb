<?php
namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;

class RencanaStudi extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Rencana Studi Mahasiswa',
            'user' => [
                'nama' => session()->get('nama_user'),
                'role' => session()->get('role')
            ]
        ];
        
        return view('mahasiswa/rencana_studi', $data);
    }
    
    public function create()
    {
        return "Halaman Tambah Rencana Studi - Coming Soon";
    }
}
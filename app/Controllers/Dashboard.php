<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $role = session()->get('role');
        $data = [
            'title' => 'Dashboard ' . ucfirst($role),
            'user' => [
                'nama' => session()->get('nama_user'),
                'role' => $role,
                'username' => session()->get('username')
            ]
        ];

        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/mahasiswa');
            case 'mahasiswa':
                return redirect()->to('/mahasiswa/rencana-studi');
            case 'dosen':
                return redirect()->to('/dosen/jadwal');
            default:
                return view('dashboard/default', $data);
        }
    }
}
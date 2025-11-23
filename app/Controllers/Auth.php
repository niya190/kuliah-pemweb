<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function __construct()
    {
        helper(['url', 'form']);
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        
        $data = [
            'title' => 'Login - SIPALITE'
        ];
        return view('auth/login', $data);
    }

    public function attemptLogin()
    {

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        if (empty($username) || empty($password)) {
            return redirect()->to('/login')->with('error', 'Username dan password harus diisi');
        }
        
        $userModel = new UserModel();
        $user = $userModel->getUserByUsername($username);
        
        
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $sessionData = [
                    'id_user' => $user['id_user'],
                    'username' => $user['username'],
                    'nama_user' => $user['nama_user'],
                    'role' => $user['role'],
                    'kode_peran' => $user['kode_peran'],
                    'logged_in' => true
                ];
                
                session()->set($sessionData);
                
                return $this->redirectByRole($user['role']);
            }
        }
        
        return redirect()->to('/login')->with('error', 'Username atau password salah');
    }

    private function redirectByRole($role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/mahasiswa');
            case 'mahasiswa':
                return redirect()->to('/mahasiswa/rencana-studi');
            case 'dosen':
                return redirect()->to('/dosen/jadwal');
            default:
                return redirect()->to('/dashboard');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
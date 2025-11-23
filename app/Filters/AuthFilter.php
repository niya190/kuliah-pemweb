<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah user sudah login
        if (!session()->get('isLoggedIn')) {
            // Jika belum login, redirect ke halaman login
            return redirect()->to('/login');
        }

        // Cek apakah ada argumen role yang dibutuhkan (misal: ['admin'])
        if (!empty($arguments)) {
            $userRole = session()->get('role');
            // Jika role user tidak ada di dalam list role yang diizinkan
            if (!in_array($userRole, $arguments)) {
                // Redirect ke halaman utama atau tampilkan error 'access denied'
                // Untuk keamanan, lebih baik redirect ke halaman yang tidak memberikan informasi
                return redirect()->to('/'); 
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu melakukan apa-apa setelah request
    }
}
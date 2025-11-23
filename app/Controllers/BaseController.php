<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class BaseController extends Controller
{
    protected $session;
    
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->session = \Config\Services::session();
    }
    
    protected function checkAuth($allowedRoles = [])
    {
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        if (!empty($allowedRoles) && !in_array($this->session->get('role'), $allowedRoles)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
}
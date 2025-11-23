<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        helper(['form', 'url']);
    }

    // LIST
    public function index()
    {
        $data = [
            'title' => 'Manajemen Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->orderBy('nim','ASC')->findAll()
        ];

        echo view('layout/header', $data);
        echo view('admin/mahasiswa/index', $data);
        echo view('layout/footer');
    }

    // SHOW CREATE FORM
    public function create()
    {
        $data = [
            'title' => 'Tambah Mahasiswa',
            'validation' => \Config\Services::validation()
        ];

        echo view('layout/header', $data);
        echo view('admin/mahasiswa/create', $data);
        echo view('layout/footer');
    }

    // PROCESS CREATE
    public function store()
    {
        // validation rules
        $rules = [
            'nim'  => 'required|alpha_numeric|max_length[20]|is_unique[mahasiswa.nim]',
            'nama' => 'required|min_length[3]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $save = [
            'nim'  => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama')
        ];

        if ($this->mahasiswaModel->save($save)) {
            return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan');
    }

    // SHOW EDIT FORM
    public function edit($nim = null)
    {
        if (!$nim) return redirect()->to('/admin/mahasiswa')->with('error','NIM tidak valid');

        $m = $this->mahasiswaModel->find($nim);
        if (!$m) throw new \CodeIgniter\Exceptions\PageNotFoundException("Mahasiswa tidak ditemukan: $nim");

        $data = [
            'title' => 'Edit Mahasiswa',
            'mahasiswa' => $m,
            'validation' => \Config\Services::validation()
        ];

        echo view('layout/header', $data);
        echo view('admin/mahasiswa/edit', $data);
        echo view('layout/footer');
    }

    // PROCESS UPDATE
    public function update($nim = null)
    {
        if (!$nim) return redirect()->to('/admin/mahasiswa')->with('error','NIM tidak valid');

        // jika ubah nim tidak diperbolehkan — kita hanya update nama
        $rules = [
            'nama' => 'required|min_length[3]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->mahasiswaModel->update($nim, [
            'nama' => $this->request->getPost('nama')
        ]);

        return redirect()->to('/admin/mahasiswa')->with('success', 'Data mahasiswa diupdate');
    }

    // DELETE
    public function delete($nim = null)
    {
        if ($nim) {
            $this->mahasiswaModel->delete($nim);
            return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa dihapus');
        }
        return redirect()->to('/admin/mahasiswa')->with('error','NIM tidak valid');
    }
}

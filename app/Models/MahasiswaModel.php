<?php
namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim';
    protected $allowedFields = ['nim', 'nama'];
    protected $useAutoIncrement = false;
    
    public function getMahasiswaByNim($nim)
    {
        return $this->where('nim', $nim)->first();
    }
}
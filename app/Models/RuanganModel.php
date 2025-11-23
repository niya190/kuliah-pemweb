<?php
namespace App\Models;

use CodeIgniter\Model;

class RuanganModel extends Model
{
    protected $table = 'ruangan';
    protected $primaryKey = 'id_ruangan';
    public    $returnType = 'array';
    protected $allowedFields = ['nama_ruangan'];
    protected $useTimestamps = false;
}

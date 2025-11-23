<?php
namespace App\Models;

use CodeIgniter\Model;

class NilaiMutuModel extends Model
{
    protected $table = 'nilai_mutu';
    protected $primaryKey = 'nilai_huruf';
    protected $allowedFields = ['nilai_huruf', 'nilai_mutu'];
    
    public function getNilaiHurufByAngka($nilai_angka)
    {
        if ($nilai_angka >= 85) return 'A';
        if ($nilai_angka >= 80) return 'A-';
        if ($nilai_angka >= 75) return 'B+';
        if ($nilai_angka >= 70) return 'B';
        if ($nilai_angka >= 65) return 'B-';
        if ($nilai_angka >= 60) return 'C+';
        if ($nilai_angka >= 55) return 'C';
        if ($nilai_angka >= 50) return 'D';
        return 'E';
    }
}
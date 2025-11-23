<?php
namespace App\Models;

use CodeIgniter\Model;

class RencanaStudiModel extends Model
{
    protected $table = 'rencana_studi';
    protected $primaryKey = 'id_rencana_studi';
    public    $returnType = 'array';
    protected $allowedFields = ['nim', 'id_jadwal', 'nilai_angka', 'nilai_huruf'];
    protected $useTimestamps = false;

    public function getRencanaStudiByMahasiswa($nim)
    {
        return $this->select('rencana_studi.*, jadwal.nama_kelas, mata_kuliah.nama_mata_kuliah, mata_kuliah.sks, dosen.nama as nama_dosen')
                    ->join('jadwal', 'jadwal.id_jadwal = rencana_studi.id_jadwal')
                    ->join('mata_kuliah', 'mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah')
                    ->join('dosen', 'dosen.nidn = jadwal.nidn')
                    ->where('rencana_studi.nim', $nim)
                    ->findAll();
    }

    public function calculateIPK($nim)
    {
        $result = $this->select('SUM(mata_kuliah.sks * nilai_mutu.nilai_mutu) as total_mutu, SUM(mata_kuliah.sks) as total_sks')
                      ->join('jadwal', 'jadwal.id_jadwal = rencana_studi.id_jadwal')
                      ->join('mata_kuliah', 'mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah')
                      ->join('nilai_mutu', 'nilai_mutu.nilai_huruf = rencana_studi.nilai_huruf')
                      ->where('rencana_studi.nim', $nim)
                      ->where('rencana_studi.nilai_huruf IS NOT NULL')
                      ->first();

        if (!empty($result) && $result['total_sks'] > 0) {
            return (float)$result['total_mutu'] / (float)$result['total_sks'];
        }

        return 0.0;
    }
}

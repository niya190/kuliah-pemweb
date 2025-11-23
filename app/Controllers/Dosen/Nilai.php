<?php
namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\JadwalModel;
use App\Models\RencanaStudiModel;
use App\Models\NilaiMutuModel;

class Nilai extends BaseController
{
    protected $jadwalModel;
    protected $rencanaModel;
    protected $nilaiMutuModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
        $this->rencanaModel = new RencanaStudiModel();
        $this->nilaiMutuModel = new NilaiMutuModel();
        helper(['form','url']);
    }

    // tampilkan jadwal dosen yang sedang login
    public function index()
    {
        $nidn = session()->get('nidn'); // di-set saat login via kode_peran
        $jadwals = $this->jadwalModel->getJadwalByDosen($nidn);

        echo view('layout/header', ['title'=>'Jadwal Mengajar']);
        echo view('dosen/jadwal_index', ['jadwals'=>$jadwals]);
        echo view('layout/footer');
    }

    // daftar mahasiswa di 1 jadwal -> form isi nilai
    public function daftarMahasiswa($id_jadwal = null)
    {
        if (!$id_jadwal) return redirect()->back()->with('error','Jadwal tidak valid');

        $rencana = $this->rencanaModel->select('rencana_studi.*, mahasiswa.nama as nama_mahasiswa, mata_kuliah.sks, mata_kuliah.nama_mata_kuliah')
                        ->join('mahasiswa','mahasiswa.nim = rencana_studi.nim')
                        ->join('jadwal','jadwal.id_jadwal = rencana_studi.id_jadwal')
                        ->join('mata_kuliah','mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah')
                        ->where('rencana_studi.id_jadwal', $id_jadwal)
                        ->findAll();

        $nilaimap = $this->nilaiMutuModel->findAll();

        echo view('layout/header', ['title'=>'Input Nilai']);
        echo view('dosen/daftar_mahasiswa', ['rencana'=>$rencana, 'nilaimap'=>$nilaimap, 'id_jadwal'=>$id_jadwal]);
        echo view('layout/footer');
    }

    // simpan nilai (batch)
    public function simpanNilai()
    {
        $post = $this->request->getPost();
        // post contains arrays id_rencana_studi[], nilai_angka[], nilai_huruf[]
        if (!isset($post['id_rencana_studi'])) {
            return redirect()->back()->with('error','Tidak ada data yang dikirim');
        }

        foreach ($post['id_rencana_studi'] as $i => $idrs) {
            $data = [
                'nilai_angka' => $post['nilai_angka'][$i] ?? null,
                'nilai_huruf' => $post['nilai_huruf'][$i] ?? null
            ];
            $this->rencanaModel->update($idrs, $data);
        }

        return redirect()->back()->with('success','Nilai berhasil disimpan');
    }
}

<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Siswa extends BaseController
{
    public function index()
    {
        //
    }
    public function profile()
    {
        return view('profile');
    }
    public function dataSiswa($nama, $tempat_lahir, $tanggal_lahir, $alamat, $no_hp, $jenis_kelamin, $pendidikan)
    {
        echo "Nama : " . $nama . "<br>";
        echo "Tempat Lahir : " . $tempat_lahir . "<br>";
        echo "Tanggal Lahir : " . $tanggal_lahir . "<br>";
        echo "Alamat : " . $alamat . "<br>";
        echo "No HP : " . $no_hp . "<br>";
        echo "Jenis Kelamin : " . $jenis_kelamin . "<br>";
        echo "Pendidikan : " . $pendidikan . "<br>";
    }
    
}

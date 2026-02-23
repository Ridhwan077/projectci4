<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Modul extends BaseController
{
    public function index()
    {
        return view('form_modul');
    }

    public function save()
    {
        $rules = [
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama wajib diisi'
                ]
            ],
            'tempatLahir' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tempat Lahir wajib diisi'
                ]
            ],
            'tanggalLahir' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal Lahir wajib diisi'
                ]
            ],
            'alamat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Alamat wajib diisi'
                ]
            ],
            'noHp' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No HP wajib diisi'
                ]
            ],
            'jenisKelamin' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jenis Kelamin wajib diisi'
                ]
            ],
            'pendidikan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Pendidikan wajib diisi'
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }

        // simulasi sukses
        session()->setFlashdata('success', 'Data Anda Tersimpan');
        return redirect()->to(site_url('modul'));
    }
}

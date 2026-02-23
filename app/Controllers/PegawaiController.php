<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Pegawai;

class PegawaiController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new Pegawai();
        $this->helpers = ['form', 'url', 'session'];
    }

    public function index()
    {
        $data = [
            'result' => $this->model->orderBy('nip', 'asc')->paginate(10),
            'pager'  => $this->model->pager,
            'title'  => 'Pegawai List'
        ];

        return view('pegawai/list', $data);
    }

    public function add()
    {
        $data = [
            'title'      => 'Add Record Pegawai',
            'validation' => \Config\Services::validation()
        ];

        return view('pegawai/add', $data);
    }

    public function store()
    {
        if (!$this->validate([
            'nip'           => 'required|min_length[5]|max_length[10]|is_unique[pegawai.nip]',
            'nama_pegawai'  => 'required',
            'tempat_lahir'  => 'required',
            'tanggal_lahir' => 'required|valid_date',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
            'pendidikan'    => 'required',
            'alamat'        => 'required',
            'telp'          => 'required'
        ])) {
            return redirect()->to('/pegawai/add')->withInput();
        }

        $pegawai = [
            'nip'           => $this->request->getPost('nip'),
            'nama_pegawai'  => $this->request->getPost('nama_pegawai'),
            'tempat_lahir'  => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'pendidikan'    => $this->request->getPost('pendidikan'),
            'alamat'        => $this->request->getPost('alamat'),
            'telp'          => $this->request->getPost('telp'),
        ];

        if ($this->model->save($pegawai)) {
            session()->setFlashdata('success', 'Record has been added successfully.');
            return redirect()->to(base_url('pegawai'));
        } else {
            session()->setFlashdata('error', 'Some problems occurred, please try again.');
            return redirect()->back();
        }
    }

    public function show($id)
    {
        $pegawai = $this->model->find($id);
        if (empty($pegawai)) {
            session()->setFlashdata('error', 'Record not found');
            return redirect()->back();
        }
        $data = [
            'title'  => 'View Pegawai',
            'result' => $pegawai
        ];
        return view('pegawai/view', $data);
    }

    public function edit($id)
    {
        $pegawai = $this->model->find($id);
        if (empty($pegawai)) {
            session()->setFlashdata('error', 'Record not found');
            return redirect()->to('/pegawai');
        }

        $data = [
            'title'      => 'Edit Pegawai',
            'result'     => $pegawai,
            'validation' => \Config\Services::validation()
        ];
        return view('pegawai/edit', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'nip'           => "required|min_length[5]|max_length[10]|is_unique[pegawai.nip,id_pegawai,$id]",
            'nama_pegawai'  => 'required',
            'tempat_lahir'  => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'pendidikan'    => 'required',
            'alamat'        => 'required',
            'telp'          => 'required'
        ])) {
            session()->setFlashdata('error', 'Validation failed. Please check the error messages below.');
            return redirect()->back()->withInput();
        }

        $pegawai = [
            'id_pegawai'    => $id,
            'nip'           => $this->request->getPost('nip'),
            'nama_pegawai'  => $this->request->getPost('nama_pegawai'),
            'tempat_lahir'  => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'pendidikan'    => $this->request->getPost('pendidikan'),
            'alamat'        => $this->request->getPost('alamat'),
            'telp'          => $this->request->getPost('telp')
        ];

        // Using save() is often more robust as it handles both insert and update based on primary key
        if ($this->model->save($pegawai)) {
            session()->setFlashdata('success', 'Record has been updated successfully');
            return redirect()->to(base_url('pegawai'));
        } else {
            session()->setFlashdata('error', 'Database update failed. Please try again.');
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        if (empty($id)) {
            return redirect()->to(base_url('pegawai'));
        }

        if ($this->model->delete($id)) {
            session()->setFlashdata('success', 'Record has been removed successfully.');
        } else {
            session()->setFlashdata('error', 'Some problems occurred, please try again.');
        }
        return redirect()->to(base_url('pegawai'));
    }
}
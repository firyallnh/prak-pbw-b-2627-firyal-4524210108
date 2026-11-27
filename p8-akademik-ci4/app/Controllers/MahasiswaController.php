<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();
        $data['mahasiswa'] = $model->findAll();

        return view('mahasiswa/index', $data);
    }

    public function create()
    {
        return view('mahasiswa/create');
    }

    public function store()
    {
        $rules = [
            'nim'      => 'required|numeric',
            'nama'     => 'required',
            'email'    => 'required|valid_email',
            'prodi'    => 'required',
            'angkatan' => 'required|numeric',
            'ipk'      => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]',
        ];

        if (!$this->validate($rules)) {
            return view('mahasiswa/create', [
                'validation' => $this->validator
            ]);
        }

        $model = new MahasiswaModel();

        $data = [
            'nim'      => $this->request->getPost('nim'),
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'prodi'    => $this->request->getPost('prodi'),
            'angkatan' => $this->request->getPost('angkatan'),
            'ipk'      => $this->request->getPost('ipk'),
        ];

        $model->insert($data);

        return redirect()->to('/mahasiswa');
    }

    public function edit($id)
    {
        $model = new MahasiswaModel();
        $data['mahasiswa'] = $model->find($id);

        if (!$data['mahasiswa']) {
            return redirect()->to('/mahasiswa');
        }

        return view('mahasiswa/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nim'      => 'required|numeric',
            'nama'     => 'required',
            'email'    => 'required|valid_email',
            'prodi'    => 'required',
            'angkatan' => 'required|numeric',
            'ipk'      => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]',
        ];

        if (!$this->validate($rules)) {
            $model = new MahasiswaModel();
            $data['mahasiswa'] = $model->find($id);
            $data['validation'] = $this->validator;

            return view('mahasiswa/edit', $data);
        }

        $model = new MahasiswaModel();

        $data = [
            'nim'      => $this->request->getPost('nim'),
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'prodi'    => $this->request->getPost('prodi'),
            'angkatan' => $this->request->getPost('angkatan'),
            'ipk'      => $this->request->getPost('ipk'),
        ];

        $model->update($id, $data);

        return redirect()->to('/mahasiswa');
    }

    public function delete($id)
    {
        $model = new MahasiswaModel();
        $model->delete($id);

        return redirect()->to('/mahasiswa');
    }
}

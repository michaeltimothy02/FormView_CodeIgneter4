<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class FormMahasiswa extends BaseController
{
    // nampilin form
    public function index()
    {
        return view('form');
    }

    // nerima data dari form (POST)
    public function submit()
    {
        $data = [
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'kelas'         => $this->request->getPost('kelas'),
        ];

        return view('result', $data);
    }
}

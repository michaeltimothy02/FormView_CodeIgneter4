<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Mahasiswa extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Daftar Mahasiswa',
            'items' => [
                [
                    'nama' => 'Sharleen',
                    'nim' => '20231001',
                    'jurusan' => 'Sistem Informasi'
                ],
                [
                    'nama' => 'Levi',
                    'nim' => '20231002',
                    'jurusan' => 'Teknik Informatika'
                ],
                [
                    'nama' => 'Avilla',
                    'nim' => '20231003',
                    'jurusan' => 'Manajemen Informatika'
                ]
            ]
        ];

        return view('mahasiswa_view', $data);
    }
}

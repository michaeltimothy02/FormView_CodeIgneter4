<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class CardBerita extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Berita Terbaru',
            'berita' => [
                [
                    'judul' => 'Vanilla Chrome Nail',
                    'deskripsi' => 'Tren kuku dengan sentuhan chrome yang elegan dan modern.',
                    'penulis' => 'Jane Cooper',
                    'gambar' => 'nail.jpg'
                ],
                [
                    'judul' => 'Billie Eilish on Hate',
                    'deskripsi' => 'Wawancara eksklusif tentang ketenaran dan tekanan publik.',
                    'penulis' => 'Alex Black',
                    'gambar' => 'billie.jpg'
                ],
                [
                    'judul' => 'Training that Slows Aging',
                    'deskripsi' => 'Latihan ringan yang membantu menjaga tubuh tetap bugar.',
                    'penulis' => 'Andy Smith',
                    'gambar' => 'training.jpg'
                ]
            ]
        ];

        return view('CardBerita_view', $data);
    }
}

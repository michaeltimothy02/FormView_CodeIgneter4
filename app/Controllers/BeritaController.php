<?php
// app/Http/Controllers/BeritaController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BeritaController extends BaseController
{
    public function detail($id)
    {
        // contoh data dummy
        $berita = [
            'id' => $id,
            'judul' => 'Judul Berita',
            'isi' => 'Isi detail berita'
        ];

        return view('berita.detail', compact('berita'));
    }
}

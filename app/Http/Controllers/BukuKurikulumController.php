<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuKurikulumController extends Controller
{
    public function index () {
        $data = array(
            "title"         => "Buku Kurikulum FTI",
            "menuProdiCpl"  => "active",
        );


        return view('prodi/fti/buku-kurikulum/index', $data);
    }
    public function create()
    {
        $data = [
            'title'      => 'Tambah Data Buku Kurikulum FTI',
            'menuCplFti' => 'active',
        ];
        return view('prodi/fti/buku-kurikulum/create', $data);
    }
}

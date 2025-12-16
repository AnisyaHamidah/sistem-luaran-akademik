<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PeninjauanKurikulumController extends Controller
{
    public function index () {
        $data = array(
            "title"             => "Peninjauan Kurikulum Prodi FTI",
            "menupencapaian"    => "active",
        );


        return view('prodi/fti/peninjauan-kurikulum/index', $data);
    }
    public function create()
    {
        $data = [
            'title'          => 'Tambah Data Peninjauan Kurikulum Prodi FTI',
            'menupencapaian' => 'active',
        ];
        return view('prodi/fti/peninjauan-kurikulum/create', $data);
    }
}

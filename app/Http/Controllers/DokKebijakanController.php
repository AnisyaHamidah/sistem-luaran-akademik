<?php

namespace App\Http\Controllers;

use App\Models\DokKebijakan;
use Illuminate\Http\Request;

class DokKebijakanController extends Controller
{
    public function index () {
        $data = array(
            "title" => "Validasi Dokumen Kebijakan",
            "menuDokKebijakan" => "active",
        );


        return view('admin/dok-kebijakan/index', $data);
    }
    public function validateDokumen()
    {
        // Halaman detail dokumen
        return view('admin/dok-kebijakan/validate', [
            'title' => 'Validasi Peninjauan Kurikulum"'
        ]);
    }

}

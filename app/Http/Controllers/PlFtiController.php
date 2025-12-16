<?php

namespace App\Http\Controllers;

use App\Models\PlFti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlFtiController extends Controller
{
    public function index()
{
    $data = [
        'title'      => 'Profil Lulusan LAM-INFOKOM1',
        'menuCplFti' => 'active',
        'items'      => PlFti::all()
    ];
    return view('prodi.fti.profil-kelulusan.index', $data);
}

public function create()
{
    return view('prodi.fti.profil-kelulusan.create', [
        'title' => 'Tambah Data Profil Lulusan'
    ]);
}

public function store(Request $request)
{
    $request->validate([
        'kode_pl' => 'required',
        'profil_lulusan' => 'required',
        'aspek' => 'required',
        'profesi' => 'required',
        'level_kkni' => 'required',
    ]);

    PlFti::create($request->all());
    return redirect()->route('prodi-fti')->with('success', 'Data berhasil ditambahkan!');
}

public function edit($id)
{
    $item = PlFti::findOrFail($id);
    return view('prodi.fti.profil-kelulusan.edit', [
        'title' => 'Profil Lulusan',
        'item' => $item
    ]);
}

public function update(Request $request, $id)
{
    $item = PlFti::findOrFail($id);
    $item->update($request->all());
    return redirect()->route('prodi-fti')->with('success', 'Data berhasil diupdate!');
}

public function destroy($id)
    {
        $item = PlFti::findOrFail($id);
        $item->delete();

        return redirect()->route('prodi-fti')->with('success', 'Data berhasil dihapus!');
    }
}

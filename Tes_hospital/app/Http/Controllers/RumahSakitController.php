<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    public function index()
    {
        $data = RumahSakit::all();
        return view('rumahsakit.index', compact('data'));
    }

    public function create()
    {
        return view('rumahsakit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'email' => 'required|email',
            'telepon' => 'required',
        ]);

        RumahSakit::create($request->all());
        return redirect()->route('rumah-sakit.index')->with('success', 'Data berhasil ditambahkan!');
    }

public function edit($id)
{
    $rumahsakit = RumahSakit::findOrFail($id);
    return view('rumahsakit.edit', compact('rumahsakit'));
}

public function update(Request $request, $id)
{
    // Ambil data 
    $rumahsakit = RumahSakit::findOrFail($id);

    // Update field
    $rumahsakit->nama = $request->nama;
    $rumahsakit->alamat = $request->alamat;
    $rumahsakit->email = $request->email;
    $rumahsakit->telepon = $request->telepon;

    // Simpan
    $rumahsakit->save();

    // kembali dengan pesan sukses
    return redirect()->route('rumah-sakit.index')->with('success', 'Data berhasil diupdate!');
}

 public function destroy($id)
{
    $rumahsakit = RumahSakit::findOrFail($id);
    $rumahsakit->delete();

    return response()->json(['success' => true]);
}

}

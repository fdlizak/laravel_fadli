<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        // filter berdasarkan rumah sakit (ajax dropdown)
        $rumahSakitId = $request->get('rumah_sakit_id');

        $query = Pasien::with('rumahSakit');
        if ($rumahSakitId) {
            $query->where('rumah_sakit_id', $rumahSakitId);
        }

        $data = $query->get();
        $rumahsakit = RumahSakit::all();

        return view('pasien.index', compact('data', 'rumahsakit', 'rumahSakitId'));
    }

    public function create()
    {
        $rumahsakit = RumahSakit::all();
        return view('pasien.create', compact('rumahsakit'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_telpon' => 'required',
            'rumah_sakit_id' => 'required|exists:rumah_sakit,id',
        ]);

        Pasien::create($request->all());
        return redirect()->route('pasien.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Pasien $pasien)
    {
        $rumahsakit = RumahSakit::all();
        return view('pasien.edit', compact('pasien', 'rumahsakit'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_telpon' => 'required',
            'rumah_sakit_id' => 'required|exists:rumah_sakit,id',
        ]);

        $pasien->update($request->all());
        return redirect()->route('pasien.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return response()->json(['success' => true]); // AJAX
    }
}

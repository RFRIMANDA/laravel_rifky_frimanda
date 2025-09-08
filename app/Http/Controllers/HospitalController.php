<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function index(Request $request)
    {
        $query = Hospital::query();

        if ($request->ajax() && $request->has('search')) {
            $query->where('nama_rumah_sakit', 'like', '%' . $request->search . '%');
            $hospitals = $query->get();
            return response()->json($hospitals);
        }

        $hospitals = $query->paginate(10); 
        return view('hospital.index', compact('hospitals'));
    }

    public function create()
    {
        return view('hospital.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required|string|max:200',
            'alamat'            => 'required|string|max:255',
            'email'             => 'required|email|unique:hospital,email',
            'telepon'           => 'required|string|max:20',
        ]);

        Hospital::create($request->all());
        return redirect()->route('hospital.index')->with('success', 'Data Rumah Sakit berhasil ditambahkan');
    }

    public function edit($id)
    {
        $hospital = Hospital::findOrFail($id);
        return view('hospital.edit', compact('hospital'));
    }

    public function update(Request $request, $id)
    {
        $hospital = Hospital::findOrFail($id);

        $request->validate([
            'nama_rumah_sakit' => 'required|string|max:200',
            'alamat'            => 'required|string|max:255',
            'email'             => 'required|email|unique:hospital,email,' . $id,
            'telepon'           => 'required|string|max:20',
        ]);

        $hospital->update($request->all());
        return redirect()->route('hospital.index')->with('success', 'Data Rumah Sakit berhasil diupdate');
    }

    public function destroy($id)
    {
        $hospital = Hospital::findOrFail($id);
        $hospital->delete();

        return response()->json(['success' => true, 'message' => 'Data Rumah Sakit berhasil dihapus']);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Hospital;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $hospitals = Hospital::all(); 
        $query = Patient::with('rumahSakit');

        if ($request->ajax() && $request->has('hospital_id')) {
            if ($request->hospital_id != '') {
                $query->where('hospital_id', $request->hospital_id);
            }
            $patients = $query->get();
            return response()->json($patients);
        }

        $patients = $query->paginate(10);
        return view('patient.index', compact('patients', 'hospitals'));
    }

    public function create()
    {
        $hospitals = Hospital::all();
        return view('patient.create', compact('hospitals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:200',
            'alamat'      => 'required|string|max:255',
            'no_telpon'   => 'required|string|max:20',
            'hospital_id' => 'required|exists:hospital,id',
        ]);

        Patient::create($request->all());
        return redirect()->route('patient.index')->with('success', 'Data Pasien berhasil ditambahkan');
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        $hospitals = Hospital::all();
        return view('patient.edit', compact('patient', 'hospitals'));
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $request->validate([
            'nama_pasien' => 'required|string|max:200',
            'alamat'      => 'required|string|max:255',
            'no_telpon'   => 'required|string|max:20',
            'hospital_id' => 'required|exists:hospital,id',
        ]);

        $patient->update($request->all());
        return redirect()->route('patient.index')->with('success', 'Data Pasien berhasil diupdate');
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return response()->json(['success' => true, 'message' => 'Data Pasien berhasil dihapus']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::latest()->get();

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'specialist' => 'required',
            'phone' => 'required',
            'schedule' => 'required',
        ]);

        Doctor::create($request->all());

        return redirect('/doctors')
            ->with('success', 'Data dokter berhasil ditambahkan');
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required',
            'specialist' => 'required',
            'phone' => 'required',
            'schedule' => 'required',
        ]);

        $doctor->update($request->all());

        return redirect('/doctors')
            ->with('success', 'Data dokter berhasil diupdate');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect('/doctors')
            ->with('success', 'Data dokter berhasil dihapus');
    }
}
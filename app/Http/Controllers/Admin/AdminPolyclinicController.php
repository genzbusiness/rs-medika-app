<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Polyclinic;

class AdminPolyclinicController extends Controller
{
    public function index()
    {
        $polyclinics = Polyclinic::withCount('doctors')->orderBy('name')->get();
        return view('admin.polyclinics.index', compact('polyclinics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:polyclinics,code',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
        ], [
            'name.required' => 'Nama poliklinik wajib diisi.',
            'code.required' => 'Kode poliklinik (misal: POL-ANK) wajib diisi.',
            'code.unique' => 'Kode poliklinik ini sudah terdaftar di database kami.',
        ]);

        Polyclinic::create([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'icon' => $request->icon ?? 'fa-stethoscope',
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.polyclinics.index')->with('success', 'Poliklinik baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $polyclinic = Polyclinic::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:polyclinics,code,' . $id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
        ]);

        $polyclinic->update([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'icon' => $request->icon ?? 'fa-stethoscope',
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.polyclinics.index')->with('success', "Poliklinik {$polyclinic->name} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $polyclinic = Polyclinic::findOrFail($id);
        $polyclinicName = $polyclinic->name;
        $polyclinic->delete();

        return redirect()->route('admin.polyclinics.index')->with('success', "Poliklinik {$polyclinicName} berhasil dihapus.");
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Polyclinic;
use App\Models\DoctorSchedule;

class AdminDoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with(['polyclinic', 'schedules'])->orderBy('name')->get();
        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $polyclinics = Polyclinic::where('is_active', true)->get();
        return view('admin.doctors.create', compact('polyclinics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'polyclinic_id' => 'required|exists:polyclinics,id',
            'name' => 'required|string|max:255',
            'sip_number' => 'required|string|unique:doctors,sip_number',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:Aktif,Cuti,Non-Aktif',
            'days' => 'nullable|array',
            'start_times' => 'nullable|array',
            'end_times' => 'nullable|array',
            'quotas' => 'nullable|array',
        ], [
            'polyclinic_id.required' => 'Poliklinik tempat dokter bertugas wajib dipilih.',
            'polyclinic_id.exists' => 'Poliklinik yang dipilih tidak terdaftar di database kami.',
            'name.required' => 'Nama lengkap dan gelar dokter wajib diisi.',
            'sip_number.required' => 'Nomor SIP dokter wajib diisi.',
            'sip_number.unique' => 'Nomor SIP ini sudah terdaftar di database kami untuk dokter lain.',
            'specialization.required' => 'Spesialisasi dokter wajib diisi.',
        ]);

        $doctor = Doctor::create([
            'polyclinic_id' => $request->polyclinic_id,
            'name' => $request->name,
            'sip_number' => $request->sip_number,
            'specialization' => $request->specialization,
            'phone' => $request->phone,
            'status' => $request->status,
        ]);

        // Process Schedules
        if ($request->has('days')) {
            foreach ($request->days as $index => $day) {
                if (!empty($day) && !empty($request->start_times[$index]) && !empty($request->end_times[$index])) {
                    DoctorSchedule::create([
                        'doctor_id' => $doctor->id,
                        'day_of_week' => $day,
                        'start_time' => $request->start_times[$index],
                        'end_time' => $request->end_times[$index],
                        'max_quota' => $request->quotas[$index] ?? 20,
                    ]);
                }
            }
        }

        return redirect()->route('admin.doctors.index')->with('success', "Data dokter {$doctor->name} berhasil ditambahkan!");
    }

    public function edit($id)
    {
        $doctor = Doctor::with('schedules')->findOrFail($id);
        $polyclinics = Polyclinic::where('is_active', true)->get();
        return view('admin.doctors.edit', compact('doctor', 'polyclinics'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $request->validate([
            'polyclinic_id' => 'required|exists:polyclinics,id',
            'name' => 'required|string|max:255',
            'sip_number' => 'required|string|unique:doctors,sip_number,' . $id,
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:Aktif,Cuti,Non-Aktif',
        ], [
            'polyclinic_id.required' => 'Poliklinik tempat dokter bertugas wajib dipilih.',
            'polyclinic_id.exists' => 'Poliklinik yang dipilih tidak terdaftar di database kami.',
            'name.required' => 'Nama lengkap dan gelar dokter wajib diisi.',
            'sip_number.required' => 'Nomor SIP dokter wajib diisi.',
            'sip_number.unique' => 'Nomor SIP ini sudah terdaftar di database kami untuk dokter lain.',
            'specialization.required' => 'Spesialisasi dokter wajib diisi.',
        ]);

        $doctor->update($request->only([
            'polyclinic_id', 'name', 'sip_number', 'specialization', 'phone', 'status'
        ]));

        // Sync Schedules
        DoctorSchedule::where('doctor_id', $doctor->id)->delete();
        if ($request->has('days')) {
            foreach ($request->days as $index => $day) {
                if (!empty($day) && !empty($request->start_times[$index]) && !empty($request->end_times[$index])) {
                    DoctorSchedule::create([
                        'doctor_id' => $doctor->id,
                        'day_of_week' => $day,
                        'start_time' => $request->start_times[$index],
                        'end_time' => $request->end_times[$index],
                        'max_quota' => $request->quotas[$index] ?? 20,
                    ]);
                }
            }
        }

        return redirect()->route('admin.doctors.index')->with('success', "Data dokter {$doctor->name} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctorName = $doctor->name;
        $doctor->delete();

        return redirect()->route('admin.doctors.index')->with('success', "Dokter {$doctorName} berhasil dihapus.");
    }
}

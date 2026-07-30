<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PatientRegistration;
use App\Models\Polyclinic;
use Carbon\Carbon;

class AdminPatientController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->get('date', Carbon::today()->format('Y-m-d'));
        $selectedPolyclinic = $request->get('polyclinic_id');
        $selectedStatus = $request->get('status');

        $polyclinics = Polyclinic::where('is_active', true)->get();

        $query = PatientRegistration::with(['user', 'polyclinic', 'doctor']);

        if ($selectedDate) {
            $query->whereDate('visit_date', $selectedDate);
        }

        if ($selectedPolyclinic) {
            $query->where('polyclinic_id', $selectedPolyclinic);
        }

        if ($selectedStatus) {
            $query->where('status', $selectedStatus);
        }

        $registrations = $query->orderBy('queue_number', 'asc')->get();

        return view('admin.queue.index', compact(
            'registrations',
            'polyclinics',
            'selectedDate',
            'selectedPolyclinic',
            'selectedStatus'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diperiksa,Selesai,Dibatalkan',
            'notes' => 'nullable|string',
        ]);

        $registration = PatientRegistration::findOrFail($id);
        $registration->update([
            'status' => $request->status,
            'notes' => $request->notes ?? $registration->notes,
        ]);

        return redirect()->back()->with('success', "Status antrean #{$registration->queue_number} ({$registration->user->name}) berhasil diperbarui menjadi {$request->status}.");
    }
}

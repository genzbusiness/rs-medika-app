<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Polyclinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\PatientRegistration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PatientRegistrationController extends Controller
{
    // Form Pendaftaran Pasien
    public function create()
    {
        $polyclinics = Polyclinic::where('is_active', true)->with('doctors')->get();
        return view('patient.register', compact('polyclinics'));
    }

    // Process Registration
    public function store(Request $request)
    {
        $request->validate([
            'polyclinic_id' => 'required|exists:polyclinics,id',
            'doctor_id' => 'required|exists:doctors,id',
            'visit_date' => 'required|date|after_or_equal:today',
            'complaint' => 'required|string|min:5',
            'payment_method' => 'required|in:BPJS,Umum/Mandiri,Asuransi Swasta',
        ], [
            'polyclinic_id.required' => 'Silakan pilih Poliklinik tujuan Anda.',
            'polyclinic_id.exists' => 'Poliklinik yang Anda pilih tidak terdaftar di database kami.',
            'doctor_id.required' => 'Silakan pilih Dokter Spesialis yang ingin Anda tuju.',
            'doctor_id.exists' => 'Data Dokter yang Anda pilih tidak terdaftar di database kami.',
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh tanggal yang sudah lewat.',
            'complaint.required' => 'Mohon jelaskan keluhan medis yang Anda alami.',
            'complaint.min' => 'Penjelasan keluhan medis minimal harus 5 karakter.',
            'payment_method.required' => 'Silakan pilih metode pembayaran / penjamin Anda.',
        ]);

        $doctor = Doctor::findOrFail($request->doctor_id);
        $visitDate = Carbon::parse($request->visit_date);
        
        // Convert day to Indonesian day string
        $daysInIndonesian = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        $dayName = $daysInIndonesian[$visitDate->format('l')] ?? 'Senin';

        // Check if doctor practices on that day
        $schedule = DoctorSchedule::where('doctor_id', $doctor->id)
            ->where('day_of_week', $dayName)
            ->first();

        if (!$schedule) {
            return back()->withInput()->withErrors([
                'visit_date' => "Dokter {$doctor->name} tidak memiliki jadwal praktik pada hari {$dayName}.",
            ]);
        }

        // Count existing registrations for this doctor on this date
        $existingCount = PatientRegistration::where('doctor_id', $doctor->id)
            ->whereDate('visit_date', $visitDate)
            ->where('status', '!=', 'Dibatalkan')
            ->count();

        if ($existingCount >= $schedule->max_quota) {
            return back()->withInput()->withErrors([
                'visit_date' => "Kuota pendaftaran untuk {$doctor->name} pada tanggal " . $visitDate->format('d/m/Y') . " sudah penuh ({$schedule->max_quota} pasien).",
            ]);
        }

        $queueNumber = $existingCount + 1;
        $registrationNumber = 'REG-' . date('Ymd') . '-' . str_pad(rand(100, 999), 4, '0', STR_PAD_LEFT);

        $registration = PatientRegistration::create([
            'registration_number' => $registrationNumber,
            'user_id' => Auth::id(),
            'polyclinic_id' => $request->polyclinic_id,
            'doctor_id' => $request->doctor_id,
            'visit_date' => $request->visit_date,
            'queue_number' => $queueNumber,
            'complaint' => $request->complaint,
            'payment_method' => $request->payment_method,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('patient.ticket', $registration->id)->with('success', 'Pendaftaran berobat berhasil! Silakan simpan / cetak tiket pendaftaran Anda.');
    }

    // View Ticket / Proof of Registration
    public function showTicket($id)
    {
        $registration = PatientRegistration::with(['user', 'polyclinic', 'doctor'])->findOrFail($id);

        // Security check: only owner or admin can view ticket
        if (Auth::user()->isPatient() && $registration->user_id !== Auth::id()) {
            abort(403);
        }

        return view('patient.ticket', compact('registration'));
    }

    // Patient History
    public function history()
    {
        $registrations = PatientRegistration::with(['polyclinic', 'doctor'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('patient.history', compact('registrations'));
    }
}

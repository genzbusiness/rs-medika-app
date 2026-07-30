<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Polyclinic;
use App\Models\DoctorSchedule;
use App\Models\PatientRegistration;
use Carbon\Carbon;

class DoctorScheduleController extends Controller
{
    public function index(Request $request)
    {
        $selectedPolyclinic = $request->get('polyclinic_id');
        $selectedDay = $request->get('day');

        $polyclinics = Polyclinic::where('is_active', true)->get();

        $doctorsQuery = Doctor::with(['polyclinic', 'schedules'])
            ->where('status', 'Aktif');

        if ($selectedPolyclinic) {
            $doctorsQuery->where('polyclinic_id', $selectedPolyclinic);
        }

        $doctors = $doctorsQuery->get();

        // Calculate quota availability for today
        $today = Carbon::today()->format('Y-m-d');
        $daysInIndonesian = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        $todayName = $daysInIndonesian[Carbon::today()->format('l')];

        foreach ($doctors as $doc) {
            foreach ($doc->schedules as $sched) {
                if ($sched->day_of_week === $todayName) {
                    $bookedCount = PatientRegistration::where('doctor_id', $doc->id)
                        ->whereDate('visit_date', $today)
                        ->where('status', '!=', 'Dibatalkan')
                        ->count();
                    $sched->booked_today = $bookedCount;
                    $sched->remaining_quota = max(0, $sched->max_quota - $bookedCount);
                }
            }
        }

        return view('schedule.index', compact('doctors', 'polyclinics', 'selectedPolyclinic', 'selectedDay', 'todayName'));
    }
}

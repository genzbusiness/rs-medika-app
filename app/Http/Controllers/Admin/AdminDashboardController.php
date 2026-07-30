<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PatientRegistration;
use App\Models\Doctor;
use App\Models\Polyclinic;
use App\Models\InpatientRoom;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->format('Y-m-d');

        $totalRegistrationsToday = PatientRegistration::whereDate('visit_date', $today)->count();
        $waitingToday = PatientRegistration::whereDate('visit_date', $today)->where('status', 'Menunggu')->count();
        $examiningToday = PatientRegistration::whereDate('visit_date', $today)->where('status', 'Diperiksa')->count();
        $completedToday = PatientRegistration::whereDate('visit_date', $today)->where('status', 'Selesai')->count();

        $totalDoctors = Doctor::where('status', 'Aktif')->count();
        $totalPolyclinics = Polyclinic::where('is_active', true)->count();
        $totalPatients = User::where('role', 'patient')->count();

        $totalBeds = InpatientRoom::sum('total_beds');
        $occupiedBeds = InpatientRoom::sum('occupied_beds');
        $availableBeds = max(0, $totalBeds - $occupiedBeds);

        // Recent pendaftaran hari ini
        $recentRegistrations = PatientRegistration::with(['user', 'polyclinic', 'doctor'])
            ->whereDate('visit_date', $today)
            ->orderBy('queue_number', 'asc')
            ->take(10)
            ->get();

        // Registrations per polyclinic today
        $polyclinicStats = Polyclinic::withCount(['registrations' => function ($query) use ($today) {
            $query->whereDate('visit_date', $today);
        }])->get();

        return view('admin.dashboard', compact(
            'totalRegistrationsToday',
            'waitingToday',
            'examiningToday',
            'completedToday',
            'totalDoctors',
            'totalPolyclinics',
            'totalPatients',
            'totalBeds',
            'occupiedBeds',
            'availableBeds',
            'recentRegistrations',
            'polyclinicStats'
        ));
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\InpatientRoomController;
use App\Http\Controllers\PatientRegistrationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDoctorController;
use App\Http\Controllers\Admin\AdminPolyclinicController;
use App\Http\Controllers\Admin\AdminPatientController;
use App\Http\Controllers\Admin\AdminRoomController;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Polyclinic;
use App\Models\Doctor;
use App\Models\InpatientRoom;

// 1. Halaman Utama / Public Landing Page
Route::get('/', function () {
    $polyclinics = Polyclinic::where('is_active', true)->take(6)->get();
    $totalDoctors = Doctor::where('status', 'Aktif')->count();
    $totalRooms = InpatientRoom::count();
    $availableBeds = max(0, InpatientRoom::sum('total_beds') - InpatientRoom::sum('occupied_beds'));

    return view('welcome', compact('polyclinics', 'totalDoctors', 'totalRooms', 'availableBeds'));
})->name('home');

// 2. Public Info Routes
Route::get('/jadwal-dokter', [DoctorScheduleController::class, 'index'])->name('schedule.index');
Route::get('/kamar-rawat-inap', [InpatientRoomController::class, 'index'])->name('rooms.index');

// 3. User Dashboard Redirection
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('patient.register');
})->middleware(['auth', 'verified'])->name('dashboard');

// 4. Patient Routes (Membutuhkan Login Pasien / Auth)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pendaftaran Pasien
    Route::get('/pendaftaran-online', [PatientRegistrationController::class, 'create'])->name('patient.register');
    Route::post('/pendaftaran-online', [PatientRegistrationController::class, 'store'])->name('patient.register.store');
    Route::get('/tiket/{id}', [PatientRegistrationController::class, 'showTicket'])->name('patient.ticket');
    Route::get('/riwayat-berobat', [PatientRegistrationController::class, 'history'])->name('patient.history');
});

// 5. Admin / Petugas RS Routes
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Antrean & Status Pasien
    Route::get('/antrean', [AdminPatientController::class, 'index'])->name('queue.index');
    Route::post('/antrean/{id}/status', [AdminPatientController::class, 'updateStatus'])->name('queue.update-status');

    // CRUD Dokter & Jadwal
    Route::resource('doctors', AdminDoctorController::class);

    // CRUD Poliklinik
    Route::resource('polyclinics', AdminPolyclinicController::class);

    // CRUD Kamar Rawat Inap
    Route::resource('rooms', AdminRoomController::class);
});

require __DIR__.'/auth.php';

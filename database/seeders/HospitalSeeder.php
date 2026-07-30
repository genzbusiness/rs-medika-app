<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Polyclinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\InpatientRoom;
use App\Models\PatientRegistration;
use Carbon\Carbon;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@medika.com'],
            [
                'name' => 'Dr. Hendra Wijaya (Admin RS)',
                'role' => 'admin',
                'nik' => '3171012304850001',
                'phone' => '081299887766',
                'address' => 'Jl. Kesehatan Raya No. 45, Jakarta',
                'gender' => 'L',
                'birth_date' => '1985-04-12',
                'password' => Hash::make('password'),
            ]
        );

        $patient = User::firstOrCreate(
            ['email' => 'pasien@medika.com'],
            [
                'name' => 'Budi Santoso',
                'role' => 'patient',
                'nik' => '3273021508920003',
                'phone' => '085711223344',
                'address' => 'Jl. Mawar Indah No. 12, Bandung',
                'gender' => 'L',
                'birth_date' => '1992-08-15',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Seed Polyclinics
        $polyclinics = [
            [
                'name' => 'Poli Penyakit Dalam',
                'code' => 'POL-PDL',
                'description' => 'Pelayanan diagnosa & penanganan penyakit organ dalam secara menyeluruh.',
                'icon' => 'fa-stethoscope',
                'is_active' => true,
            ],
            [
                'name' => 'Poli Anak (Pediatri)',
                'code' => 'POL-ANK',
                'description' => 'Perawatan kesehatan bayi, anak-anak, dan remaja.',
                'icon' => 'fa-baby',
                'is_active' => true,
            ],
            [
                'name' => 'Poli Gigi & Mulut',
                'code' => 'POL-GGI',
                'description' => 'Pemeriksaan kesehatan gigi, perawatan akar, konsultasi behel & bedah mulut.',
                'icon' => 'fa-tooth',
                'is_active' => true,
            ],
            [
                'name' => 'Poli Kebidanan & Kandungan (Obgyn)',
                'code' => 'POL-KBD',
                'description' => 'Pemeriksaan kehamilan, persalinan, USG 4D, dan penyakit reproduksi wanita.',
                'icon' => 'fa-female',
                'is_active' => true,
            ],
            [
                'name' => 'Poli Mata',
                'code' => 'POL-MTA',
                'description' => 'Pemeriksaan refraksi, katarak, glaukoma, dan bedah mata.',
                'icon' => 'fa-eye',
                'is_active' => true,
            ],
            [
                'name' => 'Poli Jantung & Pembuluh Darah',
                'code' => 'POL-JTG',
                'description' => 'Pemeriksaan EKG, Echocardiography, dan penanganan penyakit kardiovaskular.',
                'icon' => 'fa-heartbeat',
                'is_active' => true,
            ],
        ];

        $poliModels = [];
        foreach ($polyclinics as $polyData) {
            $poliModels[$polyData['code']] = Polyclinic::create($polyData);
        }

        // 3. Seed Doctors
        $doctors = [
            [
                'polyclinic_id' => $poliModels['POL-PDL']->id,
                'name' => 'dr. Ahmad Pratama, Sp.PD',
                'sip_number' => 'SIP-449/2021/PDL',
                'specialization' => 'Spesialis Penyakit Dalam',
                'phone' => '081388776655',
                'status' => 'Aktif',
                'schedules' => [
                    ['day' => 'Senin', 'start' => '08:00', 'end' => '12:00', 'quota' => 20],
                    ['day' => 'Rabu', 'start' => '08:00', 'end' => '12:00', 'quota' => 20],
                    ['day' => 'Jumat', 'start' => '13:00', 'end' => '17:00', 'quota' => 15],
                ]
            ],
            [
                'polyclinic_id' => $poliModels['POL-ANK']->id,
                'name' => 'dr. Citra Lestari, Sp.A',
                'sip_number' => 'SIP-512/2022/ANK',
                'specialization' => 'Spesialis Anak',
                'phone' => '081244556677',
                'status' => 'Aktif',
                'schedules' => [
                    ['day' => 'Selasa', 'start' => '09:00', 'end' => '13:00', 'quota' => 15],
                    ['day' => 'Kamis', 'start' => '09:00', 'end' => '13:00', 'quota' => 15],
                    ['day' => 'Sabtu', 'start' => '08:00', 'end' => '12:00', 'quota' => 10],
                ]
            ],
            [
                'polyclinic_id' => $poliModels['POL-GGI']->id,
                'name' => 'drg. Maya Rosita, Sp.KG',
                'sip_number' => 'SIP-301/2020/GGI',
                'specialization' => 'Spesialis Konservasi Gigi',
                'phone' => '081511223399',
                'status' => 'Aktif',
                'schedules' => [
                    ['day' => 'Senin', 'start' => '13:00', 'end' => '16:00', 'quota' => 12],
                    ['day' => 'Selasa', 'start' => '13:00', 'end' => '16:00', 'quota' => 12],
                    ['day' => 'Kamis', 'start' => '13:00', 'end' => '16:00', 'quota' => 12],
                ]
            ],
            [
                'polyclinic_id' => $poliModels['POL-KBD']->id,
                'name' => 'dr. Rizky Naufal, Sp.OG',
                'sip_number' => 'SIP-678/2023/KBD',
                'specialization' => 'Spesialis Obgyn',
                'phone' => '081977665544',
                'status' => 'Aktif',
                'schedules' => [
                    ['day' => 'Senin', 'start' => '09:00', 'end' => '14:00', 'quota' => 18],
                    ['day' => 'Rabu', 'start' => '14:00', 'end' => '18:00', 'quota' => 18],
                    ['day' => 'Jumat', 'start' => '08:00', 'end' => '12:00', 'quota' => 18],
                ]
            ],
            [
                'polyclinic_id' => $poliModels['POL-MTA']->id,
                'name' => 'dr. Sinta Dewi, Sp.M',
                'sip_number' => 'SIP-120/2019/MTA',
                'specialization' => 'Spesialis Mata',
                'phone' => '085211443322',
                'status' => 'Aktif',
                'schedules' => [
                    ['day' => 'Selasa', 'start' => '08:00', 'end' => '12:00', 'quota' => 15],
                    ['day' => 'Jumat', 'start' => '08:00', 'end' => '12:00', 'quota' => 15],
                ]
            ],
            [
                'polyclinic_id' => $poliModels['POL-JTG']->id,
                'name' => 'dr. Budi Kusuma, Sp.JP',
                'sip_number' => 'SIP-882/2022/JTG',
                'specialization' => 'Spesialis Jantung & Pembuluh Darah',
                'phone' => '081199001122',
                'status' => 'Aktif',
                'schedules' => [
                    ['day' => 'Senin', 'start' => '10:00', 'end' => '14:00', 'quota' => 10],
                    ['day' => 'Kamis', 'start' => '10:00', 'end' => '14:00', 'quota' => 10],
                ]
            ],
        ];

        $createdDoctors = [];
        foreach ($doctors as $docData) {
            $schedules = $docData['schedules'];
            unset($docData['schedules']);

            $doctor = Doctor::create($docData);
            $createdDoctors[] = $doctor;

            foreach ($schedules as $sched) {
                DoctorSchedule::create([
                    'doctor_id' => $doctor->id,
                    'day_of_week' => $sched['day'],
                    'start_time' => $sched['start'],
                    'end_time' => $sched['end'],
                    'max_quota' => $sched['quota'],
                ]);
            }
        }

        // 4. Seed Inpatient Rooms
        $rooms = [
            [
                'room_name' => 'Ruang President Suite (VVIP 01)',
                'room_class' => 'VVIP',
                'total_beds' => 1,
                'occupied_beds' => 0,
                'price_per_night' => 2500000.00,
                'status' => 'Tersedia',
                'description' => 'Fasilitas: Smart TV 55", AC Central, Sofabed, Kamar Mandi Dalam Air Hangat, Kulkas, Dining Table & Free Wifi.',
            ],
            [
                'room_name' => 'Ruang Executive (VIP 101)',
                'room_class' => 'VIP',
                'total_beds' => 1,
                'occupied_beds' => 1,
                'price_per_night' => 1500000.00,
                'status' => 'Penuh',
                'description' => 'Fasilitas: TV 43", AC, Kursi Penunggu, Kamar Mandi Dalam, Wifi.',
            ],
            [
                'room_name' => 'Ruang Mawar Kelas 1 (Room 201)',
                'room_class' => 'Kelas 1',
                'total_beds' => 2,
                'occupied_beds' => 1,
                'price_per_night' => 800000.00,
                'status' => 'Tersedia',
                'description' => 'Fasilitas: 2 Tempat Tidur, AC, TV 32", Kamar Mandi Dalam, Tirai Pembatas.',
            ],
            [
                'room_name' => 'Ruang Melati Kelas 2 (Room 301)',
                'room_class' => 'Kelas 2',
                'total_beds' => 4,
                'occupied_beds' => 2,
                'price_per_night' => 450000.00,
                'status' => 'Tersedia',
                'description' => 'Fasilitas: 4 Tempat Tidur, AC, TV Bersama, Kamar Mandi Dalam.',
            ],
            [
                'room_name' => 'Ruang Anggrek Kelas 3 (Room 401)',
                'room_class' => 'Kelas 3',
                'total_beds' => 6,
                'occupied_beds' => 5,
                'price_per_night' => 200000.00,
                'status' => 'Tersedia',
                'description' => 'Fasilitas BPJS / Kelas 3: 6 Tempat Tidur, Kipas Angin/AC, Kamar Mandi Luar/Dalam.',
            ],
        ];

        foreach ($rooms as $room) {
            InpatientRoom::create($room);
        }

        // 5. Seed Initial Registrations
        $today = Carbon::today()->format('Y-m-d');
        PatientRegistration::create([
            'registration_number' => 'REG-' . date('Ymd') . '-0001',
            'user_id' => $patient->id,
            'polyclinic_id' => $poliModels['POL-PDL']->id,
            'doctor_id' => $createdDoctors[0]->id,
            'visit_date' => $today,
            'queue_number' => 1,
            'complaint' => 'Demam tinggi selama 3 hari disertai mual dan pusing.',
            'payment_method' => 'BPJS',
            'status' => 'Menunggu',
            'notes' => 'Pasien mendaftar secara online via aplikasi.',
        ]);
    }
}

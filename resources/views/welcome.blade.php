<x-app-layout>
    <!-- Hero Section -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Hero Left Content -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-teal-50 border border-teal-200/80 text-teal-800 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                        <span>Sistem Informasi Layanan Rumah Sakit Terpadu</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Layanan Kesehatan Terpercaya & <span class="text-teal-600">Pendaftaran Online Cepat</span>
                    </h1>

                    <p class="text-base text-slate-600 max-w-2xl font-normal leading-relaxed">
                        Nikmati kemudahan pendaftaran kunjungan poliklinik secara mandiri. Pantau jadwal praktik dokter spesialis dan ketersediaan tempat tidur rawat inap secara real-time.
                    </p>

                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3">
                        @auth
                            <a href="{{ route('patient.register') }}" class="w-full sm:w-auto px-6 py-3.5 bg-teal-600 text-white font-semibold rounded-xl shadow-sm hover:bg-teal-700 transition flex items-center justify-center space-x-2 text-sm">
                                <i class="fa-solid fa-calendar-plus"></i>
                                <span>Daftar Kunjungan Berobat</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="w-full sm:w-auto px-6 py-3.5 bg-teal-600 text-white font-semibold rounded-xl shadow-sm hover:bg-teal-700 transition flex items-center justify-center space-x-2 text-sm">
                                <i class="fa-solid fa-user-plus"></i>
                                <span>Daftar Akun Pasien</span>
                            </a>
                            <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3.5 bg-slate-100 border border-slate-200 text-slate-700 hover:bg-slate-200 font-semibold rounded-xl transition flex items-center justify-center space-x-2 text-sm">
                                <i class="fa-solid fa-right-to-bracket"></i>
                                <span>Masuk ke Akun</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Quick Metrics -->
                    <div class="grid grid-cols-3 gap-6 pt-8 border-t border-slate-100">
                        <div>
                            <p class="text-2xl lg:text-3xl font-extrabold text-slate-900">{{ $totalDoctors }}</p>
                            <p class="text-xs text-slate-500 font-medium">Dokter Spesialis</p>
                        </div>
                        <div>
                            <p class="text-2xl lg:text-3xl font-extrabold text-teal-600">{{ count($polyclinics) }}+</p>
                            <p class="text-xs text-slate-500 font-medium">Poliklinik Medis</p>
                        </div>
                        <div>
                            <p class="text-2xl lg:text-3xl font-extrabold text-slate-900">{{ $availableBeds }}</p>
                            <p class="text-xs text-slate-500 font-medium">Bed Rawat Inap</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Feature Cards -->
                <div class="lg:col-span-5">
                    <div class="bg-slate-50/80 border border-slate-200/80 rounded-3xl p-6 space-y-4 shadow-sm">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-200/60">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Akses Layanan Utama</span>
                            <span class="text-xs font-semibold text-teal-600">RS Medika Online</span>
                        </div>

                        <!-- Card 1: Registration -->
                        <a href="{{ route('patient.register') }}" class="block p-4 rounded-2xl bg-white border border-slate-200/80 hover:border-teal-400 hover:shadow-md transition duration-200 group">
                            <div class="flex items-center space-x-4">
                                <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                                    <i class="fa-solid fa-file-pen text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm group-hover:text-teal-600 transition-colors">Pendaftaran Poliklinik</h3>
                                    <p class="text-xs text-slate-500">Pilih poli, dokter & tanggal kunjungan instan</p>
                                </div>
                            </div>
                        </a>

                        <!-- Card 2: Schedules -->
                        <a href="{{ route('schedule.index') }}" class="block p-4 rounded-2xl bg-white border border-slate-200/80 hover:border-teal-400 hover:shadow-md transition duration-200 group">
                            <div class="flex items-center space-x-4">
                                <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                                    <i class="fa-solid fa-user-doctor text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm group-hover:text-sky-600 transition-colors">Jadwal Praktik Dokter</h3>
                                    <p class="text-xs text-slate-500">Cek kuota antrean & jam praktik harian</p>
                                </div>
                            </div>
                        </a>

                        <!-- Card 3: Bed Availability -->
                        <a href="{{ route('rooms.index') }}" class="block p-4 rounded-2xl bg-white border border-slate-200/80 hover:border-teal-400 hover:shadow-md transition duration-200 group">
                            <div class="flex items-center space-x-4">
                                <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                    <i class="fa-solid fa-bed text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm group-hover:text-indigo-600 transition-colors">Kamar Rawat Inap</h3>
                                    <p class="text-xs text-slate-500">Ketersediaan tempat tidur VVIP hingga Kelas 3</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Polyclinics Section -->
    <div class="py-16 bg-slate-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-12 space-y-2">
                <span class="text-teal-600 font-semibold text-xs uppercase tracking-widest">Layanan Spesialis</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Poliklinik Medis RS Medika</h2>
                <p class="text-slate-500 text-xs sm:text-sm">Pelayanan kesehatan komprehensif dengan dokter spesialis berpengalaman.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($polyclinics as $poli)
                    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="w-11 h-11 rounded-xl bg-slate-100 text-teal-600 flex items-center justify-center mb-4 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                                <i class="fa-solid {{ $poli->icon }} text-lg"></i>
                            </div>
                            <h3 class="font-bold text-slate-900 text-base mb-2 group-hover:text-teal-600 transition-colors">{{ $poli->name }}</h3>
                            <p class="text-slate-500 text-xs leading-relaxed mb-4">{{ $poli->description }}</p>
                        </div>
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-400 font-mono text-[11px]">{{ $poli->code }}</span>
                            <a href="{{ route('patient.register', ['polyclinic_id' => $poli->id]) }}" class="text-teal-600 hover:text-teal-700 font-semibold flex items-center space-x-1">
                                <span>Pilih Poli</span>
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>

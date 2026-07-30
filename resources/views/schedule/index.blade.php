<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    Jadwal Praktik Dokter & Sisa Kuota Pasien
                </h2>
                <p class="text-slate-500 text-xs mt-1">Cek jadwal praktik harian dokter spesialis dan sisa kuota antrean hari <span class="text-teal-600 font-bold">{{ $todayName }}</span>.</p>
            </div>
            @auth
                <a href="{{ route('patient.register') }}" class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl shadow-sm transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-plus"></i>
                    <span>Daftar Kunjungan</span>
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Filter Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <form method="GET" action="{{ route('schedule.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Filter Poliklinik</label>
                    <select name="polyclinic_id" class="w-full bg-slate-50 border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-2.5">
                        <option value="">-- Semua Poliklinik --</option>
                        @foreach($polyclinics as $poli)
                            <option value="{{ $poli->id }}" {{ $selectedPolyclinic == $poli->id ? 'selected' : '' }}>{{ $poli->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-filter text-teal-400"></i>
                        <span>Terapkan Filter</span>
                    </button>
                </div>

                @if($selectedPolyclinic)
                    <div>
                        <a href="{{ route('schedule.index') }}" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-xs rounded-xl transition flex items-center justify-center space-x-2">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Reset Filter</span>
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- Doctors Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($doctors as $doc)
                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm hover:shadow-md transition space-y-4 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 font-bold text-xl">
                                <i class="fa-solid fa-user-doctor"></i>
                            </div>
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700 text-[10px] font-bold border border-teal-200/60 mb-1">
                                    {{ $doc->polyclinic->name }}
                                </span>
                                <h3 class="font-bold text-slate-900 text-base leading-snug">{{ $doc->name }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $doc->specialization }}</p>
                                <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $doc->sip_number }}</p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 space-y-2.5">
                            <h4 class="text-xs font-semibold text-slate-700">Jadwal Praktik Mingguan:</h4>
                            
                            @forelse($doc->schedules as $sched)
                                <div class="p-3 rounded-xl {{ $sched->day_of_week === $todayName ? 'bg-teal-50/60 border border-teal-200/80' : 'bg-slate-50/70 border border-slate-200/60' }} flex items-center justify-between text-xs">
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <span class="font-bold text-slate-800">{{ $sched->day_of_week }}</span>
                                            @if($sched->day_of_week === $todayName)
                                                <span class="px-1.5 py-0.5 rounded bg-teal-600 text-white text-[9px] font-extrabold">HARI INI</span>
                                            @endif
                                        </div>
                                        <p class="text-slate-500 text-[11px] mt-0.5"><i class="fa-regular fa-clock me-1 text-teal-600"></i>{{ substr($sched->start_time, 0, 5) }} - {{ substr($sched->end_time, 0, 5) }} WIB</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-slate-400 text-[10px]">Kuota:</span>
                                        <p class="font-bold {{ isset($sched->remaining_quota) && $sched->remaining_quota == 0 ? 'text-rose-600' : 'text-teal-700' }}">
                                            {{ $sched->remaining_quota ?? $sched->max_quota }} / {{ $sched->max_quota }} Tersedia
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 italic">Belum ada jadwal yang diatur.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('patient.register', ['polyclinic_id' => $doc->polyclinic_id, 'doctor_id' => $doc->id]) }}" class="w-full py-2.5 bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200/80 font-semibold text-xs rounded-xl transition flex items-center justify-center space-x-2">
                            <span>Pilih Dokter Ini</span>
                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white border border-slate-200/80 rounded-2xl p-12 text-center">
                    <i class="fa-solid fa-user-doctor text-4xl text-slate-300 mb-3"></i>
                    <p class="text-slate-500 font-medium">Tidak ada dokter ditemukan untuk kriteria filter ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>

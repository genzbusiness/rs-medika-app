<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    Dashboard Petugas & Admin Rumah Sakit
                </h2>
                <p class="text-slate-500 text-xs mt-1">Ringkasan pendaftaran pasien, antrean poliklinik, dan ketersediaan kamar inap hari ini.</p>
            </div>
            <a href="{{ route('admin.queue.index') }}" class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl shadow-sm transition flex items-center justify-center space-x-2">
                <i class="fa-solid fa-list-check"></i>
                <span>Kelola Antrean Pasien</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Top Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 text-xl font-bold">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Pasien Hari Ini</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $totalRegistrationsToday }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 text-xl font-bold">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Menunggu</p>
                    <p class="text-2xl font-extrabold text-amber-700 mt-0.5">{{ $waitingToday }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 text-xl font-bold">
                    <i class="fa-solid fa-stethoscope"></i>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Sedang Diperiksa</p>
                    <p class="text-2xl font-extrabold text-sky-700 mt-0.5">{{ $examiningToday }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 text-xl font-bold">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Selesai Berobat</p>
                    <p class="text-2xl font-extrabold text-emerald-700 mt-0.5">{{ $completedToday }}</p>
                </div>
            </div>
        </div>

        <!-- System Overview Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Polyclinic Breakdown -->
            <div class="lg:col-span-4 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4">
                <h3 class="font-bold text-sm text-slate-900">Pasien Terdaftar Per Poli (Hari Ini)</h3>
                <div class="space-y-3">
                    @foreach($polyclinicStats as $poly)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60 flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-3">
                                <i class="fa-solid {{ $poly->icon }} text-teal-600 text-base"></i>
                                <div>
                                    <p class="font-bold text-slate-900">{{ $poly->name }}</p>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $poly->code }}</span>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full font-bold bg-teal-50 text-teal-800 border border-teal-200/60">
                                {{ $poly->registrations_count }} Pasien
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Registrations Table -->
            <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-sm text-slate-900">Antrean Pasien Terbaru Hari Ini</h3>
                    <a href="{{ route('admin.queue.index') }}" class="text-xs text-teal-600 font-bold hover:underline">Lihat Semua →</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-700">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200/80">
                            <tr>
                                <th class="px-4 py-3 text-center">No. Antrean</th>
                                <th class="px-4 py-3">Pasien</th>
                                <th class="px-4 py-3">Poli & Dokter</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentRegistrations as $reg)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-4 py-3 text-center font-extrabold text-teal-700 text-sm">
                                        #{{ str_pad($reg->queue_number, 2, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">
                                        {{ $reg->user->name }}
                                        <span class="block text-[10px] text-slate-400 font-normal">{{ $reg->payment_method }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">
                                        {{ $reg->polyclinic->name }}
                                        <span class="block text-[10px] text-slate-400">{{ $reg->doctor->name }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @php
                                            $badgeClass = match($reg->status) {
                                                'Menunggu' => 'bg-amber-50 text-amber-800 border-amber-200/80',
                                                'Diperiksa' => 'bg-sky-50 text-sky-800 border-sky-200/80',
                                                'Selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200/80',
                                                'Dibatalkan' => 'bg-rose-50 text-rose-800 border-rose-200/80',
                                                default => 'bg-slate-100 text-slate-600',
                                            };
                                        @endphp
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">
                                            {{ $reg->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada pendaftaran pasien hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

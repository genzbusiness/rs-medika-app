<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    Manajemen Dokter & Jadwal Praktik
                </h2>
                <p class="text-slate-500 text-xs mt-1">Kelola data dokter spesialis, NIP/SIP, poliklinik, dan kuota antrean harian.</p>
            </div>
            <a href="{{ route('admin.doctors.create') }}" class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl shadow-sm transition flex items-center space-x-2">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Dokter Baru</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-slate-200/80 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-900">Daftar Dokter Terdaftar</h3>
                <span class="text-xs text-slate-500">Total: <strong class="text-teal-700 font-bold">{{ count($doctors) }}</strong> Dokter</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200/80">
                        <tr>
                            <th class="px-6 py-4">Dokter & Spesialisasi</th>
                            <th class="px-6 py-4">Poliklinik</th>
                            <th class="px-6 py-4">No. SIP</th>
                            <th class="px-6 py-4">Jadwal Praktik</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($doctors as $doc)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4 space-y-0.5">
                                    <div class="font-bold text-slate-900 text-sm">{{ $doc->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $doc->specialization }}</div>
                                    <div class="text-[10px] text-slate-400">HP: {{ $doc->phone ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-teal-700">
                                    {{ $doc->polyclinic->name }}
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-600">
                                    {{ $doc->sip_number }}
                                </td>
                                <td class="px-6 py-4 space-y-1">
                                    @forelse($doc->schedules as $sched)
                                        <div class="text-[11px] text-slate-700 bg-slate-50 px-2 py-1 rounded-lg border border-slate-200 inline-block me-1 mb-1">
                                            <strong class="text-teal-700">{{ $sched->day_of_week }}:</strong> {{ substr($sched->start_time, 0, 5) }}-{{ substr($sched->end_time, 0, 5) }} (Max: {{ $sched->max_quota }})
                                        </div>
                                    @empty
                                        <span class="text-slate-400 italic">Belum ada jadwal</span>
                                    @endforelse
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-semibold {{ $doc->status === 'Aktif' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                        {{ $doc->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('admin.doctors.edit', $doc->id) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 font-semibold rounded-lg transition inline-flex items-center space-x-1">
                                            <i class="fa-solid fa-pen-to-square text-amber-600"></i>
                                            <span>Edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.doctors.destroy', $doc->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data dokter ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold rounded-lg transition inline-flex items-center space-x-1">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">Belum ada data dokter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

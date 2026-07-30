<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                Riwayat Berobat & Pendaftaran Saya
            </h2>
            <a href="{{ route('patient.register') }}" class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl shadow-sm transition flex items-center space-x-2">
                <i class="fa-solid fa-plus"></i>
                <span>Daftar Kunjungan Baru</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-slate-200/80 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-900">Daftar Riwayat Kunjungan Poliklinik</h3>
                <span class="text-xs text-slate-500">Total: <strong class="text-teal-700 font-bold">{{ count($registrations) }}</strong> Kunjungan</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200/80">
                        <tr>
                            <th class="px-6 py-4">No. Registrasi</th>
                            <th class="px-6 py-4">Tanggal Kunjungan</th>
                            <th class="px-6 py-4">Poliklinik & Dokter</th>
                            <th class="px-6 py-4 text-center">No. Antrean</th>
                            <th class="px-6 py-4">Penjamin</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($registrations as $reg)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4 font-mono font-bold text-teal-700">
                                    {{ $reg->registration_number }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $reg->visit_date->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 space-y-0.5">
                                    <div class="font-bold text-slate-900">{{ $reg->polyclinic->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $reg->doctor->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-lg bg-slate-100 font-extrabold text-sm text-slate-900 border border-slate-200">
                                        #{{ str_pad($reg->queue_number, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-600">
                                    {{ $reg->payment_method }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $badgeClass = match($reg->status) {
                                            'Menunggu' => 'bg-amber-50 text-amber-800 border-amber-200/80',
                                            'Diperiksa' => 'bg-sky-50 text-sky-800 border-sky-200/80',
                                            'Selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200/80',
                                            'Dibatalkan' => 'bg-rose-50 text-rose-800 border-rose-200/80',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-[11px] font-semibold border {{ $badgeClass }}">
                                        {{ $reg->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('patient.ticket', $reg->id) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 font-semibold rounded-lg transition inline-flex items-center space-x-1">
                                        <i class="fa-solid fa-ticket text-teal-600"></i>
                                        <span>Lihat Tiket</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    <i class="fa-solid fa-folder-open text-4xl mb-3"></i>
                                    <p class="font-medium text-slate-500">Belum ada riwayat pendaftaran berobat.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    Kelola Antrean & Status Pasien
                </h2>
                <p class="text-slate-500 text-xs mt-1">Update status antrean pasien secara real-time (Menunggu ➔ Diperiksa ➔ Selesai).</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Filter Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <form method="GET" action="{{ route('admin.queue.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Tanggal Kunjungan</label>
                    <input type="date" name="date" value="{{ $selectedDate }}" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-2.5">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Poliklinik</label>
                    <select name="polyclinic_id" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-2.5">
                        <option value="">-- Semua Poliklinik --</option>
                        @foreach($polyclinics as $poli)
                            <option value="{{ $poli->id }}" {{ $selectedPolyclinic == $poli->id ? 'selected' : '' }}>{{ $poli->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Status Antrean</label>
                    <select name="status" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-2.5">
                        <option value="">-- Semua Status --</option>
                        @foreach(['Menunggu', 'Diperiksa', 'Selesai', 'Dibatalkan'] as $st)
                            <option value="{{ $st }}" {{ $selectedStatus == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="w-full py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-filter"></i>
                        <span>Filter Antrean</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Queue Table -->
        <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-slate-200/80 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-900">Data Antrean Pasien ({{ \Carbon\Carbon::parse($selectedDate)->format('d F Y') }})</h3>
                <span class="text-xs text-slate-500">Total: <strong class="text-teal-700 font-bold">{{ count($registrations) }}</strong> Pasien</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200/80">
                        <tr>
                            <th class="px-4 py-3 text-center">No. Antrean</th>
                            <th class="px-4 py-3">No. Registrasi</th>
                            <th class="px-4 py-3">Pasien & NIK</th>
                            <th class="px-4 py-3">Poli & Dokter</th>
                            <th class="px-4 py-3">Keluhan</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Aksi Update Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($registrations as $reg)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-4 text-center">
                                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 font-extrabold text-base text-slate-900 border border-slate-200">
                                        #{{ str_pad($reg->queue_number, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 font-mono font-bold text-teal-700">
                                    {{ $reg->registration_number }}
                                </td>
                                <td class="px-4 py-4 space-y-0.5">
                                    <div class="font-bold text-slate-900 text-sm">{{ $reg->user->name }}</div>
                                    <div class="text-[11px] text-slate-500">NIK: {{ $reg->user->nik ?? '-' }} | HP: {{ $reg->user->phone ?? '-' }}</div>
                                    <span class="inline-block text-[10px] text-teal-700 font-semibold">{{ $reg->payment_method }}</span>
                                </td>
                                <td class="px-4 py-4 space-y-0.5">
                                    <div class="font-bold text-slate-900">{{ $reg->polyclinic->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $reg->doctor->name }}</div>
                                </td>
                                <td class="px-4 py-4 max-w-xs truncate text-slate-500" title="{{ $reg->complaint }}">
                                    {{ $reg->complaint }}
                                </td>
                                <td class="px-4 py-4 text-center">
                                    @php
                                        $badgeClass = match($reg->status) {
                                            'Menunggu' => 'bg-amber-50 text-amber-800 border-amber-200/80',
                                            'Diperiksa' => 'bg-sky-50 text-sky-800 border-sky-200/80',
                                            'Selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200/80',
                                            'Dibatalkan' => 'bg-rose-50 text-rose-800 border-rose-200/80',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                        {{ $reg->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-1.5">
                                        @if($reg->status !== 'Diperiksa')
                                            <form method="POST" action="{{ route('admin.queue.update-status', $reg->id) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="Diperiksa">
                                                <button type="submit" class="px-2.5 py-1 bg-sky-50 hover:bg-sky-100 text-sky-800 border border-sky-200 font-semibold text-[11px] rounded-lg transition" title="Diperiksa">
                                                    🩺 Diperiksa
                                                </button>
                                            </form>
                                        @endif

                                        @if($reg->status !== 'Selesai')
                                            <form method="POST" action="{{ route('admin.queue.update-status', $reg->id) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="Selesai">
                                                <button type="submit" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-semibold text-[11px] rounded-lg transition" title="Selesai">
                                                    ✅ Selesai
                                                </button>
                                            </form>
                                        @endif

                                        @if($reg->status !== 'Dibatalkan')
                                            <form method="POST" action="{{ route('admin.queue.update-status', $reg->id) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="Dibatalkan">
                                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membatalkan antrean ini?')" class="px-2 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold text-[11px] rounded-lg transition" title="Batalkan">
                                                    ❌
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    <i class="fa-solid fa-users-slash text-4xl mb-3"></i>
                                    <p class="font-medium text-slate-500">Tidak ada antrean pasien untuk tanggal & kriteria filter ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

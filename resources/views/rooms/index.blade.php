<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    Monitoring Kamar Rawat Inap (Bed Availability)
                </h2>
                <p class="text-slate-500 text-xs mt-1">Informasi ketersediaan tempat tidur berdasarkan kelas perawatan RS Medika Online.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-slate-100 text-teal-600 flex items-center justify-center shrink-0 text-xl font-bold">
                    <i class="fa-solid fa-bed"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Bed Kapasitas</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $totalBeds }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 text-xl font-bold">
                    <i class="fa-solid fa-bed-pulse"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tempat Tidur Terisi</p>
                    <p class="text-2xl font-extrabold text-rose-600 mt-0.5">{{ $occupiedBeds }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 text-xl font-bold">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Bed Kosong (Tersedia)</p>
                    <p class="text-2xl font-extrabold text-teal-600 mt-0.5">{{ $availableBeds }}</p>
                </div>
            </div>
        </div>

        <!-- Class Breakdown -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900 text-sm">Ringkasan Ketersediaan Per Kelas Kamar</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($classesSummary as $className => $data)
                    @php
                        $avail = max(0, $data['total'] - $data['occupied']);
                        $percent = $data['total'] > 0 ? round(($data['occupied'] / $data['total']) * 100) : 0;
                    @endphp
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60 space-y-2">
                        <span class="text-xs font-bold text-teal-700 uppercase tracking-wider">{{ $className }}</span>
                        <div class="flex items-baseline justify-between">
                            <span class="text-lg font-extrabold text-slate-900">{{ $avail }} <span class="text-xs font-normal text-slate-500">Kosong</span></span>
                            <span class="text-xs font-mono text-slate-400">{{ $data['occupied'] }}/{{ $data['total'] }}</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                            <div class="h-full bg-teal-600 rounded-full" style="width: {{ 100 - $percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Class Filter & Room Cards -->
        <div class="space-y-6">
            <div class="flex items-center space-x-2 overflow-x-auto pb-2">
                <a href="{{ route('rooms.index') }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition whitespace-nowrap {{ !$selectedClass ? 'bg-teal-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:text-slate-900' }}">
                    Semua Kelas
                </a>
                @foreach(['VVIP', 'VIP', 'Kelas 1', 'Kelas 2', 'Kelas 3'] as $cls)
                    <a href="{{ route('rooms.index', ['class' => $cls]) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition whitespace-nowrap {{ $selectedClass === $cls ? 'bg-teal-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:text-slate-900' }}">
                        {{ $cls }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($rooms as $room)
                    @php
                        $availBeds = max(0, $room->total_beds - $room->occupied_beds);
                    @endphp
                    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4 hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200/60">
                                {{ $room->room_class }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-lg text-xs font-semibold {{ $room->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($room->status === 'Penuh' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                {{ $room->status }}
                            </span>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-900 text-base leading-snug">{{ $room->room_name }}</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $room->description }}</p>
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60 space-y-2.5 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Total Tempat Tidur:</span>
                                <span class="font-semibold text-slate-800">{{ $room->total_beds }} Bed</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Tempat Tidur Terisi:</span>
                                <span class="font-semibold text-rose-600">{{ $room->occupied_beds }} Bed</span>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-200/60">
                                <span class="text-slate-700 font-semibold">Ketersediaan Bed:</span>
                                <span class="font-extrabold text-sm text-teal-700">{{ $availBeds }} Bed Kosong</span>
                            </div>
                        </div>

                        <div class="pt-2 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Tarif Per Malam:</span>
                            <span class="font-bold text-base text-slate-900">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-slate-200/80 rounded-2xl p-12 text-center">
                        <i class="fa-solid fa-bed text-4xl text-slate-300 mb-3"></i>
                        <p class="text-slate-500 font-medium">Tidak ada data kamar untuk kelas ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

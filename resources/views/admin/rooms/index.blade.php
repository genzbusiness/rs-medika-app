<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                Manajemen Kamar & Tempat Tidur Rawat Inap
            </h2>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Add Room Form -->
            <div class="lg:col-span-4 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm h-fit space-y-4">
                <h3 class="font-bold text-sm text-slate-900">Tambah Kamar Rawat Inap</h3>

                <form method="POST" action="{{ route('admin.rooms.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama Ruang / Kamar *</label>
                        <input type="text" name="room_name" required placeholder="Ruang Mawar 101" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Kelas Kamar *</label>
                        <select name="room_class" required class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                            <option value="VVIP">VVIP</option>
                            <option value="VIP">VIP</option>
                            <option value="Kelas 1">Kelas 1</option>
                            <option value="Kelas 2">Kelas 2</option>
                            <option value="Kelas 3">Kelas 3</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Total Bed *</label>
                            <input type="number" name="total_beds" required value="2" min="1" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Tarif/Malam (Rp) *</label>
                            <input type="number" name="price_per_night" required value="500000" min="0" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Fasilitas & Deskripsi</label>
                        <textarea name="description" rows="3" placeholder="Fasilitas AC, TV, Kamar Mandi Dalam..." class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                        Simpan Kamar Baru
                    </button>
                </form>
            </div>

            <!-- Rooms Management Table -->
            <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm">
                <div class="p-6 border-b border-slate-200/80 flex items-center justify-between">
                    <h3 class="font-bold text-sm text-slate-900">Daftar Kamar Rawat Inap & Keterisian Bed</h3>
                    <span class="text-xs text-slate-500">Total: <strong class="text-teal-700 font-bold">{{ count($rooms) }}</strong> Ruangan</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-700">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200/80">
                            <tr>
                                <th class="px-4 py-3">Nama Kamar & Kelas</th>
                                <th class="px-4 py-3 text-center">Bed Terisi / Total</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3">Tarif / Malam</th>
                                <th class="px-4 py-3 text-right">Update Keterisian Bed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($rooms as $room)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-4 py-4 space-y-0.5">
                                        <div class="font-bold text-slate-900 text-sm">{{ $room->room_name }}</div>
                                        <span class="inline-block text-[10px] font-bold text-teal-700 uppercase">{{ $room->room_class }}</span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="font-bold text-slate-900 text-sm">{{ $room->occupied_beds }}</span>
                                        <span class="text-slate-400">/ {{ $room->total_beds }} Bed</span>
                                        <div class="text-[10px] text-teal-700 font-semibold mt-0.5">
                                            {{ max(0, $room->total_beds - $room->occupied_beds) }} Kosong
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $room->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($room->status === 'Penuh' ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-amber-50 text-amber-800 border border-amber-200') }}">
                                            {{ $room->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 font-bold text-slate-900">
                                        Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        <form method="POST" action="{{ route('admin.rooms.update', $room->id) }}" class="flex items-center justify-end space-x-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="room_name" value="{{ $room->room_name }}">
                                            <input type="hidden" name="room_class" value="{{ $room->room_class }}">
                                            <input type="hidden" name="total_beds" value="{{ $room->total_beds }}">
                                            <input type="hidden" name="price_per_night" value="{{ $room->price_per_night }}">
                                            <input type="hidden" name="status" value="{{ $room->status }}">
                                            
                                            <input type="number" name="occupied_beds" value="{{ $room->occupied_beds }}" min="0" max="{{ $room->total_beds }}" class="w-16 bg-slate-50 border-slate-200 text-slate-900 text-xs rounded-lg p-1 text-center font-bold">
                                            <button type="submit" class="px-2.5 py-1 bg-teal-50 hover:bg-teal-100 text-teal-800 border border-teal-200 font-semibold rounded-lg transition" title="Update Bed">
                                                Update Bed
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada data kamar rawat inap.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

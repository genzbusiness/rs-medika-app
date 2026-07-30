<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                Manajemen Poliklinik
            </h2>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Add Polyclinic Form -->
            <div class="lg:col-span-5 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm h-fit space-y-4">
                <h3 class="font-bold text-sm text-slate-900">Tambah Poliklinik Baru</h3>

                <form method="POST" action="{{ route('admin.polyclinics.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama Poliklinik *</label>
                        <input type="text" name="name" required placeholder="Poli Penyakit Dalam" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Kode Poliklinik *</label>
                        <input type="text" name="code" required placeholder="POL-PDL" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Deskripsi / Layanan</label>
                        <textarea name="description" rows="3" placeholder="Deskripsi mengenai layanan poli..." class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Icon FontAwesome</label>
                        <input type="text" name="icon" placeholder="fa-stethoscope" value="fa-stethoscope" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                    </div>

                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="is_active" name="is_active" value="1" checked class="rounded bg-slate-50 border-slate-300 text-teal-600 focus:ring-teal-500">
                        <label for="is_active" class="text-xs text-slate-700 font-semibold">Aktifkan Poliklinik</label>
                    </div>

                    <button type="submit" class="w-full py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                        Tambah Poliklinik
                    </button>
                </form>
            </div>

            <!-- Polyclinics List Table -->
            <div class="lg:col-span-7 bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm">
                <div class="p-6 border-b border-slate-200/80 flex items-center justify-between">
                    <h3 class="font-bold text-sm text-slate-900">Daftar Poliklinik</h3>
                    <span class="text-xs text-slate-500">Total: <strong class="text-teal-700 font-bold">{{ count($polyclinics) }}</strong> Poli</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-700">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200/80">
                            <tr>
                                <th class="px-4 py-3">Poli</th>
                                <th class="px-4 py-3">Kode</th>
                                <th class="px-4 py-3 text-center">Jumlah Dokter</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($polyclinics as $poly)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-4 py-4 space-y-0.5">
                                        <div class="font-bold text-slate-900 text-sm flex items-center space-x-2">
                                            <i class="fa-solid {{ $poly->icon }} text-teal-600"></i>
                                            <span>{{ $poly->name }}</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 max-w-xs truncate">{{ $poly->description }}</p>
                                    </td>
                                    <td class="px-4 py-4 font-mono font-bold text-teal-700">
                                        {{ $poly->code }}
                                    </td>
                                    <td class="px-4 py-4 text-center font-bold text-slate-900">
                                        {{ $poly->doctors_count }} Dokter
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $poly->is_active ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $poly->is_active ? 'Aktif' : 'Non-Aktif' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        <form method="POST" action="{{ route('admin.polyclinics.destroy', $poly->id) }}" onsubmit="return confirm('Hapus poliklinik ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold rounded-lg transition">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada poliklinik.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

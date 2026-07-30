<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                Edit Data Dokter & Jadwal
            </h2>
            <a href="{{ route('admin.doctors.index') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200 transition">
                ← Kembali ke Daftar Dokter
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
            <form method="POST" action="{{ route('admin.doctors.update', $doctor->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama Dokter & Gelar *</label>
                        <input type="text" name="name" required value="{{ old('name', $doctor->name) }}" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Poliklinik *</label>
                        <select name="polyclinic_id" required class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                            @foreach($polyclinics as $poly)
                                <option value="{{ $poly->id }}" {{ old('polyclinic_id', $doctor->polyclinic_id) == $poly->id ? 'selected' : '' }}>{{ $poly->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nomor SIP *</label>
                        <input type="text" name="sip_number" required value="{{ old('sip_number', $doctor->sip_number) }}" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Spesialisasi *</label>
                        <input type="text" name="specialization" required value="{{ old('specialization', $doctor->specialization) }}" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">No. Telepon Dokter</label>
                        <input type="text" name="phone" value="{{ old('phone', $doctor->phone) }}" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Status *</label>
                        <select name="status" required class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 p-3">
                            <option value="Aktif" {{ $doctor->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Cuti" {{ $doctor->status === 'Cuti' ? 'selected' : '' }}>Cuti</option>
                            <option value="Non-Aktif" {{ $doctor->status === 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                    </div>
                </div>

                <!-- Schedule Repeater -->
                <div class="pt-6 border-t border-slate-100 space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="font-bold text-sm text-slate-900">Atur Jadwal Praktik Dokter</h4>
                        <button type="button" onclick="addScheduleRow()" class="px-3 py-1.5 bg-slate-100 border border-slate-200 text-teal-700 font-semibold text-xs rounded-lg hover:bg-slate-200 transition">
                            + Tambah Hari Praktik
                        </button>
                    </div>

                    <div id="scheduleContainer" class="space-y-3">
                        @forelse($doctor->schedules as $sched)
                            <div class="schedule-row grid grid-cols-1 sm:grid-cols-4 gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80 items-end">
                                <div>
                                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Hari</label>
                                    <select name="days[]" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                            <option value="{{ $day }}" {{ $sched->day_of_week === $day ? 'selected' : '' }}>{{ $day }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Jam Mulai</label>
                                    <input type="time" name="start_times[]" value="{{ substr($sched->start_time, 0, 5) }}" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Jam Selesai</label>
                                    <input type="time" name="end_times[]" value="{{ substr($sched->end_time, 0, 5) }}" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Kuota Pasien</label>
                                    <input type="number" name="quotas[]" value="{{ $sched->max_quota }}" min="1" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                                </div>
                            </div>
                        @empty
                            <div class="schedule-row grid grid-cols-1 sm:grid-cols-4 gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80 items-end">
                                <div>
                                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Hari</label>
                                    <select name="days[]" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                                        <option value="Senin">Senin</option>
                                        <option value="Selasa">Selasa</option>
                                        <option value="Rabu">Rabu</option>
                                        <option value="Kamis">Kamis</option>
                                        <option value="Jumat">Jumat</option>
                                        <option value="Sabtu">Sabtu</option>
                                        <option value="Minggu">Minggu</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Jam Mulai</label>
                                    <input type="time" name="start_times[]" value="08:00" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Jam Selesai</label>
                                    <input type="time" name="end_times[]" value="12:00" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Kuota Pasien</label>
                                    <input type="number" name="quotas[]" value="20" min="1" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <button type="submit" class="w-full py-3.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm rounded-xl shadow-sm transition">
                        Perbarui Data Dokter & Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function addScheduleRow() {
            const container = document.getElementById('scheduleContainer');
            const newRow = document.createElement('div');
            newRow.className = 'schedule-row grid grid-cols-1 sm:grid-cols-4 gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80 items-end';
            newRow.innerHTML = `
                <div>
                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Hari</label>
                    <select name="days[]" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Jam Mulai</label>
                    <input type="time" name="start_times[]" value="08:00" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                </div>
                <div>
                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Jam Selesai</label>
                    <input type="time" name="end_times[]" value="12:00" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                </div>
                <div>
                    <label class="block text-[10px] text-slate-500 font-semibold mb-1">Kuota Pasien</label>
                    <input type="number" name="quotas[]" value="20" min="1" class="w-full bg-white border-slate-200 text-slate-900 text-xs rounded-lg p-2">
                </div>
            `;
            container.appendChild(newRow);
        }
    </script>
</x-app-layout>

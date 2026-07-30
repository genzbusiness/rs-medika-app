<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
            Form Pendaftaran Kunjungan Poliklinik
        </h2>
        <p class="text-slate-500 text-xs mt-1">Isi formulir pendaftaran online untuk mendapatkan Nomor Antrean dan Tiket Berobat resmi.</p>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 space-y-1 text-xs">
                    <div class="flex items-center space-x-2 font-bold text-sm">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                        <span>Mohon Periksa Kembali Isian Form:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('patient.register.store') }}" class="space-y-6">
                @csrf

                <!-- Patient Profile Summary -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-base shrink-0">
                        <i class="fa-solid fa-user-injured"></i>
                    </div>
                    <div class="text-xs space-y-0.5">
                        <p class="text-slate-500">Identitas Pasien Terdaftar:</p>
                        <p class="font-bold text-slate-900 text-sm">{{ Auth::user()->name }} (NIK: {{ Auth::user()->nik ?? 'Belum diisi' }})</p>
                        <p class="text-slate-500">No. HP: <span class="text-slate-700">{{ Auth::user()->phone ?? '-' }}</span> | Email: <span class="text-slate-700">{{ Auth::user()->email }}</span></p>
                    </div>
                </div>

                <!-- Step 1: Select Polyclinic -->
                <div>
                    <label for="polyclinic_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        1. Pilih Poliklinik <span class="text-rose-500">*</span>
                    </label>
                    <select id="polyclinic_id" name="polyclinic_id" required onchange="filterDoctors()" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                        <option value="">-- Pilih Poliklinik --</option>
                        @foreach($polyclinics as $poli)
                            <option value="{{ $poli->id }}" {{ old('polyclinic_id', request('polyclinic_id')) == $poli->id ? 'selected' : '' }}>
                                {{ $poli->name }} ({{ $poli->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Step 2: Select Doctor -->
                <div>
                    <label for="doctor_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        2. Pilih Dokter Spesialis <span class="text-rose-500">*</span>
                    </label>
                    <select id="doctor_id" name="doctor_id" required class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                        <option value="">-- Silakan Pilih Poliklinik Terlebih Dahulu --</option>
                    </select>
                </div>

                <!-- Step 3: Visit Date & Payment Method -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="visit_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            3. Tanggal Kunjungan <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" id="visit_date" name="visit_date" min="{{ date('Y-m-d') }}" value="{{ old('visit_date', date('Y-m-d')) }}" required class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                    </div>

                    <div>
                        <label for="payment_method" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            4. Metode Pembayaran / Penjamin <span class="text-rose-500">*</span>
                        </label>
                        <select id="payment_method" name="payment_method" required class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                            <option value="BPJS" {{ old('payment_method') == 'BPJS' ? 'selected' : '' }}>BPJS Kesehatan</option>
                            <option value="Umum/Mandiri" {{ old('payment_method') == 'Umum/Mandiri' ? 'selected' : '' }}>Pasien Umum / Bayar Mandiri</option>
                            <option value="Asuransi Swasta" {{ old('payment_method') == 'Asuransi Swasta' ? 'selected' : '' }}>Asuransi Swasta</option>
                        </select>
                    </div>
                </div>

                <!-- Step 4: Complaint / Symptom Details -->
                <div>
                    <label for="complaint" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        5. Keluhan Medis Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="complaint" name="complaint" rows="3" required placeholder="Tuliskan keluhan medis yang dialami (misal: demam, mual, sakit kepala sejak kemarin)..." class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">{{ old('complaint') }}</textarea>
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-slate-100">
                    <button type="submit" class="w-full py-3.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm rounded-xl shadow-sm transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Kirim Pendaftaran & Dapatkan Tiket Antrean</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Doctor Filter JavaScript -->
    <script>
        const polyclinicsData = @json($polyclinics);
        const preselectedDoctorId = "{{ old('doctor_id', request('doctor_id')) }}";

        function filterDoctors() {
            const polyId = document.getElementById('polyclinic_id').value;
            const doctorSelect = document.getElementById('doctor_id');
            doctorSelect.innerHTML = '<option value="">-- Pilih Dokter --</option>';

            if (!polyId) return;

            const poly = polyclinicsData.find(p => p.id == polyId);
            if (poly && poly.doctors && poly.doctors.length > 0) {
                poly.doctors.forEach(doc => {
                    const opt = document.createElement('option');
                    opt.value = doc.id;
                    opt.textContent = `${doc.name} (${doc.specialization})`;
                    if (doc.id == preselectedDoctorId) {
                        opt.selected = true;
                    }
                    doctorSelect.appendChild(opt);
                });
            } else {
                const opt = document.createElement('option');
                opt.value = "";
                opt.textContent = "Belum ada dokter di poliklinik ini";
                doctorSelect.appendChild(opt);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (document.getElementById('polyclinic_id').value) {
                filterDoctors();
            }
        });
    </script>
</x-app-layout>

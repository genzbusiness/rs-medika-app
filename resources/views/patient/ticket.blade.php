<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                Tiket Pendaftaran Pasien
            </h2>
            <button onclick="window.print()" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl transition flex items-center space-x-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Tiket</span>
            </button>
        </div>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Ticket Container -->
        <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm relative">
            <!-- Top Header Accent -->
            <div class="bg-teal-600 p-6 text-white text-center space-y-1">
                <div class="flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-hospital-user text-xl"></i>
                    <span class="font-extrabold text-lg tracking-tight">RS MEDIKA ONLINE</span>
                </div>
                <p class="text-xs text-teal-100 font-medium">Bukti Pendaftaran & Tiket Nomor Antrean Poliklinik</p>
            </div>

            <div class="p-6 sm:p-8 space-y-6 text-slate-800">
                <!-- Queue Number Banner -->
                <div class="text-center p-6 rounded-2xl bg-slate-50 border border-slate-200/60 space-y-1">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Nomor Antrean Anda</span>
                    <div class="text-5xl font-extrabold text-teal-700 tracking-tight">
                        #{{ str_pad($registration->queue_number, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <p class="text-xs text-slate-500">Kode Pendaftaran: <span class="font-mono text-slate-900 font-bold">{{ $registration->registration_number }}</span></p>
                </div>

                <!-- Registration Details Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60 space-y-1">
                        <span class="text-slate-500 block font-medium">Nama Pasien:</span>
                        <p class="font-bold text-sm text-slate-900">{{ $registration->user->name }}</p>
                        <p class="text-slate-500">NIK: {{ $registration->user->nik ?? '-' }}</p>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60 space-y-1">
                        <span class="text-slate-500 block font-medium">Tanggal Kunjungan:</span>
                        <p class="font-bold text-sm text-teal-700">{{ $registration->visit_date->format('d F Y') }}</p>
                        <p class="text-slate-500">Penjamin: {{ $registration->payment_method }}</p>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60 space-y-1">
                        <span class="text-slate-500 block font-medium">Poliklinik Tujuan:</span>
                        <p class="font-bold text-sm text-slate-900">{{ $registration->polyclinic->name }}</p>
                        <p class="text-slate-500">Kode: {{ $registration->polyclinic->code }}</p>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60 space-y-1">
                        <span class="text-slate-500 block font-medium">Dokter Spesialis:</span>
                        <p class="font-bold text-sm text-slate-900">{{ $registration->doctor->name }}</p>
                        <p class="text-slate-500">{{ $registration->doctor->specialization }}</p>
                    </div>
                </div>

                <!-- Complaint -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60 space-y-1 text-xs">
                    <span class="text-slate-500 block font-medium">Keluhan Medis:</span>
                    <p class="text-slate-800 leading-relaxed">{{ $registration->complaint }}</p>
                </div>

                <!-- Status Badge & Date -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <div>
                        <span class="text-slate-500 block mb-1">Status Kunjungan:</span>
                        <span class="px-3 py-1 rounded-full font-bold bg-amber-50 text-amber-800 border border-amber-200">
                            {{ $registration->status }}
                        </span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-slate-400 block">Diterbitkan Pada:</span>
                        <span class="text-slate-600 font-mono text-[11px]">{{ $registration->created_at->format('d/m/Y H:i') }} WIB</span>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-teal-50 border border-teal-200/80 text-teal-800 text-xs flex items-center space-x-3">
                    <i class="fa-solid fa-circle-info text-teal-600 text-base shrink-0"></i>
                    <p>Harap tiba di poliklinik 15 menit sebelum jam praktik dokter dimulai dengan membawa Kartu Identitas / Kartu BPJS.</p>
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="p-6 bg-slate-50 border-t border-slate-200/80 flex flex-col sm:flex-row gap-3">
                <button onclick="window.print()" class="w-full py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Tiket Pendaftaran</span>
                </button>
                <a href="{{ route('patient.history') }}" class="w-full py-3 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Lihat Riwayat Berobat</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Print Stylesheet -->
    <style>
        @media print {
            body { background: white !important; color: black !important; }
            header, nav, footer, button, a { display: none !important; }
            .bg-white, .bg-slate-50 { background: white !important; color: black !important; border: 1px solid #ccc !important; }
        }
    </style>
</x-app-layout>

<section class="space-y-6">
    <header class="border-b border-slate-100 pb-4">
        <h2 class="text-base font-bold text-slate-900">
            Informasi Profil & Data Identitas Pasien
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            Perbarui data diri, NIK, nomor kontak, alamat, dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <!-- Name & Email -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                <x-input-error class="mt-1" :messages="$errors->get('name')" />
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email *</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                <x-input-error class="mt-1" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2 text-xs">
                        <span class="text-amber-700">Email Anda belum terverifikasi.</span>
                        <button form="send-verification" class="underline text-teal-600 hover:text-teal-700 font-semibold ms-1">
                            Klik di sini untuk mengirim ulang email verifikasi.
                        </button>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium text-xs text-emerald-700">
                                Tautan verifikasi baru telah dikirimkan ke alamat email Anda.
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- NIK & Phone -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="nik" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">NIK (Nomor Induk Kependudukan)</label>
                <input id="nik" name="nik" type="text" value="{{ old('nik', $user->nik) }}" placeholder="3273021508920003" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                <x-input-error class="mt-1" :messages="$errors->get('nik')" />
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">No. Telepon / WhatsApp</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="081234567890" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                <x-input-error class="mt-1" :messages="$errors->get('phone')" />
            </div>
        </div>

        <!-- Gender & Birth Date -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="gender" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Jenis Kelamin</label>
                <select id="gender" name="gender" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('gender', $user->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('gender', $user->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                <x-input-error class="mt-1" :messages="$errors->get('gender')" />
            </div>

            <div>
                <label for="birth_date" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Lahir</label>
                <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', optional($user->birth_date)->format('Y-m-d')) }}" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
                <x-input-error class="mt-1" :messages="$errors->get('birth_date')" />
            </div>
        </div>

        <!-- Address -->
        <div>
            <label for="address" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Tempat Tinggal</label>
            <textarea id="address" name="address" rows="2" placeholder="Jl. Mawar Indah No. 12, Bandung..." class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">{{ old('address', $user->address) }}</textarea>
            <x-input-error class="mt-1" :messages="$errors->get('address')" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                Simpan Perubahan Profil
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-xs text-emerald-700 font-bold"
                >✓ Berhasil disimpan!</p>
            @endif
        </div>
    </form>
</section>

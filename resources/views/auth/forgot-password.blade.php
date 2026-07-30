<x-guest-layout>
    <div class="space-y-2">
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Lupa Kata Sandi</h2>
        <p class="text-xs text-slate-500 leading-relaxed">
            Masukkan alamat email terdaftar Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi akun Anda.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4 pt-2">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email Terdaftar</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <button type="submit" class="w-full py-3.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm rounded-xl shadow-sm transition flex items-center justify-center space-x-2">
            <i class="fa-solid fa-paper-plane"></i>
            <span>Kirim Tautan Reset Password</span>
        </button>

        <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-600">
            Ingat kata sandi Anda? <a href="{{ route('login') }}" class="text-teal-600 font-bold hover:underline">Kembali ke Halaman Login</a>
        </div>
    </form>
</x-guest-layout>

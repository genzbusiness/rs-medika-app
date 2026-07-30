<x-guest-layout>
    <div class="space-y-2">
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Masuk ke Akun Saya</h2>
        <p class="text-xs text-slate-500">Silakan masukkan email dan kata sandi Anda untuk mendaftar berobat atau mengelola antrean.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4 pt-2">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Email Pasien / Petugas</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-teal-600 hover:text-teal-700 font-semibold" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500" name="remember">
                <span class="ms-2 text-xs font-medium text-slate-600">Ingat Saya</span>
            </label>
        </div>

        <button type="submit" class="w-full py-3.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm rounded-xl shadow-sm transition flex items-center justify-center space-x-2">
            <i class="fa-solid fa-right-to-bracket"></i>
            <span>Masuk Sekarang</span>
        </button>

        <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-600">
            Belum memiliki akun? <a href="{{ route('register') }}" class="text-teal-600 font-bold hover:underline">Daftar Akun Pasien Baru</a>
        </div>

        <!-- Demo Accounts Hint -->
        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-600 space-y-1">
            <p class="font-bold text-slate-700 text-xs">Akun Demo Pengujian:</p>
            <p>• <strong>Petugas RS/Admin</strong>: <code class="text-teal-700 bg-teal-50 px-1 py-0.5 rounded font-mono">admin@medika.com</code> (Pass: <code class="text-slate-700">password</code>)</p>
            <p>• <strong>Pasien Demo</strong>: <code class="text-teal-700 bg-teal-50 px-1 py-0.5 rounded font-mono">pasien@medika.com</code> (Pass: <code class="text-slate-700">password</code>)</p>
        </div>
    </form>
</x-guest-layout>

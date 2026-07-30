<x-guest-layout>
    <div class="space-y-2">
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Konfirmasi Kata Sandi</h2>
        <p class="text-xs text-slate-500 leading-relaxed">
            Ini adalah area aman aplikasi. Harap konfirmasikan kata sandi Anda sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4 pt-2">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi Anda</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-teal-500 focus:border-teal-500 p-3">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <button type="submit" class="w-full py-3.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm rounded-xl shadow-sm transition flex items-center justify-center space-x-2">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Konfirmasi</span>
        </button>
    </form>
</x-guest-layout>

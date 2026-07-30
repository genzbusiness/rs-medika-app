<section class="space-y-4">
    <header class="border-b border-slate-100 pb-4">
        <h2 class="text-base font-bold text-rose-700">
            Hapus Akun Pasien
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            Setelah akun Anda dihapus, seluruh data profil dan riwayat pendaftaran Anda akan dihapus secara permanen dari sistem.
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-4 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold text-xs rounded-xl transition"
    >
        Hapus Akun Permanen
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 space-y-4 bg-white rounded-2xl">
            @csrf
            @method('delete')

            <h2 class="text-base font-bold text-slate-900">
                Apakah Anda yakin ingin menghapus akun ini secara permanen?
            </h2>

            <p class="text-xs text-slate-500 leading-relaxed">
                Setelah akun Anda dihapus, seluruh data tidak dapat dikembalikan. Masukkan kata sandi Anda untuk mengonfirmasi tindakan ini.
            </p>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi Anda</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="••••••••"
                    class="w-full bg-slate-50 border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-rose-500 focus:border-rose-500 p-3"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition">
                    Batal
                </button>

                <button type="submit" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    Ya, Hapus Akun Saya
                </button>
            </div>
        </form>
    </x-modal>
</section>

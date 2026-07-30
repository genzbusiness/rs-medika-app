<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    Pengaturan Profil Saya
                </h2>
                <p class="text-slate-500 text-xs mt-1">Kelola data identitas pasien, kontak, kata sandi, dan informasi akun Anda.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Update Profile Information Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm">
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Update Password Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm">
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>

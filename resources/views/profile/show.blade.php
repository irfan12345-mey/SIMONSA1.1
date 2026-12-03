<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Profil & Pengaturan Akun') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Kelola informasi profil, tema tampilan, kata sandi, dan keamanan akun Anda.</p>
        </div>
    </x-slot>

    <div>
        <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto">
            @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                @livewire('profile.update-profile-information-form')

                <x-section-border />
            @endif

            {{-- BAGIAN PENGATURAN TEMA TAMPILAN --}}
            <div class="mt-10 sm:mt-0">
                <x-form-section submit="dummy">
                    <x-slot name="title">
                        {{ __('Tema Tampilan') }}
                    </x-slot>

                    <x-slot name="description">
                        {{ __('Ubah mode warna aplikasi sesuai preferensi Anda.') }}
                    </x-slot>

                    <x-slot name="form">
                        <x-theme-settings />
                    </x-slot>

                    <x-slot name="actions">
                    </x-slot>
                </x-form-section>
            </div>

            <x-section-border />

             <!-- Form Update Password -->
            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                <div class="mt-10 sm:mt-0">
                    @livewire('profile.update-password-form')
                </div>
                <x-section-border />
            @endif

            <!-- Form Delete Account -->
            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                <x-section-border />
                <div class="mt-10 sm:mt-0">
                    @livewire('profile.delete-user-form')
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

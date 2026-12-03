<header class="sticky top-0 before:absolute before:inset-0 before:backdrop-blur-md max-lg:before:bg-[#FAFBF9]/95 dark:max-lg:before:bg-[#19201c]/95 before:-z-10 z-30 print:hidden {{ $variant === 'v2' || $variant === 'v3' ? 'before:bg-[#FAFBF9] after:absolute after:h-px after:inset-x-0 after:top-full after:bg-[var(--card-border)] after:-z-10' : 'max-lg:shadow-xs lg:before:bg-[#F3F5F2]/90 dark:lg:before:bg-[#121714]/90' }} {{ $variant === 'v2' ? 'dark:before:bg-[#19201c]' : '' }} {{ $variant === 'v3' ? 'dark:before:bg-[#121714]' : '' }}">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 {{ $variant === 'v2' || $variant === 'v3' ? '' : 'lg:border-b border-[var(--card-border)]' }}">

            <!-- Header: Left side -->
            <div class="flex items-center gap-3">
                <!-- Hamburger button -->
                <button
                    class="text-[var(--text-secondary)] hover:text-[var(--text-primary)] lg:hidden"
                    @click.stop="sidebarOpen = !sidebarOpen"
                    aria-controls="sidebar"
                    :aria-expanded="sidebarOpen"
                >
                    <span class="sr-only">Buka sidebar</span>
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <rect x="4" y="5" width="16" height="2" />
                        <rect x="4" y="11" width="16" height="2" />
                        <rect x="4" y="17" width="16" height="2" />
                    </svg>
                </button>

                <!-- Role badge -->
                @php
                    $roleLabel = match(Auth::user()?->role) {
                        'admin' => 'Administrator',
                        'pemilik' => 'Pemilik Kebun',
                        'petugas' => 'Petugas Kebun',
                        default => 'Pengguna',
                    };
                @endphp
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border border-[var(--card-border)] dark:border-sawit-500/30 dark:!bg-sawit-500/20 dark:!text-sawit-200"
                      style="background-color: var(--role-badge-bg); color: var(--role-badge-text);">
                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                    {{ $roleLabel }}
                </span>

                <x-petugas.pemilik-switcher :compact="true" />
            </div>

            <!-- Header: Right side -->
            <div class="flex items-center space-x-3">
                <x-modal-search />
                <x-dropdown-notifications align="right" />
                <x-dropdown-help align="right" />
                <x-theme-toggle />

                <hr class="w-px h-6 bg-stone-200 dark:bg-stone-800 border-none" />

                <x-dropdown-profile align="right" />
            </div>

        </div>
    </div>
</header>

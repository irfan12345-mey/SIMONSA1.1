<div class="min-w-fit print:hidden">
    <!-- Sidebar backdrop (mobile only) -->
    <div
        class="fixed inset-0 bg-black/45 z-40 lg:hidden lg:z-auto transition-opacity duration-200"
        :class="sidebarOpen ? 'opacity-100' : 'opacity-0 pointer-events-none'"
        aria-hidden="true"
        x-cloak></div>

    <!-- Sidebar (Warna dinamis per role) -->
    <div
        id="sidebar"
        class="flex lg:flex! flex-col absolute z-40 left-0 top-0 lg:static lg:left-auto lg:top-auto lg:translate-x-0 h-[100dvh] overflow-y-scroll lg:overflow-y-auto no-scrollbar w-64 lg:w-20 lg:sidebar-expanded:!w-64 2xl:w-64! shrink-0 bg-[var(--role-sidebar-bg)] dark:bg-[var(--role-sidebar-dark-bg)] text-white/80 p-4 transition-all duration-200 ease-in-out border-r border-white/10"
        :class="sidebarOpen ? 'max-lg:translate-x-0' : 'max-lg:-translate-x-64'"
        @click.outside="sidebarOpen = false"
        @keydown.escape.window="sidebarOpen = false">

        <!-- Sidebar header -->
        <div class="flex items-center justify-between mb-8 pr-2 sm:px-1 pb-4 border-b border-white/12">
            <button class="lg:hidden text-white/70 hover:text-white" @click.stop="sidebarOpen = !sidebarOpen" aria-controls="sidebar" :aria-expanded="sidebarOpen">
                <span class="sr-only">Tutup sidebar</span>
                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.7 18.7l1.4-1.4L7.8 13H20v-2H7.8l4.3-4.3-1.4-1.4L4 12z" />
                </svg>
            </button>
            <!-- Logo SIMONSA -->
            @php
                $sidebarRoleSubtitle = match(auth()->user()?->role) {
                    'admin' => 'Panel Admin',
                    'pemilik' => 'Pemilik Kebun',
                    'petugas' => 'Petugas Kebun',
                    default => 'Perkebunan Sawit',
                };
            @endphp
            <a class="flex items-center gap-3 overflow-hidden" href="{{ route('dashboard') }}">
                <div class="w-9 h-9 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SIMONSA" class="w-6 h-6 object-contain" />
                </div>
                <div class="lg:hidden lg:sidebar-expanded:block 2xl:block truncate">
                    <div class="text-base font-bold tracking-wider text-white leading-tight">SIMONSA</div>
                    <div class="text-[11px] font-medium text-sawit-300 leading-tight">{{ $sidebarRoleSubtitle }}</div>
                </div>
            </a>
        </div>

        <!-- Links -->
        <div class="space-y-7">
            <!-- Menu Utama -->
            <div>
                <h3 class="text-[11px] uppercase tracking-wider text-white/45 font-semibold pl-3">
                    <span class="hidden lg:block lg:sidebar-expanded:hidden 2xl:hidden text-center w-6" aria-hidden="true">•••</span>
                    <span class="lg:hidden lg:sidebar-expanded:block 2xl:block">Menu Utama</span>
                </h3>
                <ul class="mt-3 space-y-1">
                    <!-- Dashboard -->
                    @php $isDashboard = request()->routeIs('dashboard'); @endphp
                    <li class="px-3 py-2 rounded-lg transition duration-150 {{ $isDashboard ? 'bg-sawit-600 text-white shadow-xs' : 'hover:bg-white/8 text-white/80 hover:text-white' }}">
                        <a class="block truncate transition duration-150" href="{{ route('dashboard') }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 shrink-0 {{ $isDashboard ? 'text-white' : 'text-white/60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">Dashboard</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>

                    <!-- Kelola Pengguna (Hanya Admin) -->
                    @if(auth()->user()?->role === 'admin')
                    @php $isPengguna = request()->routeIs('admin.pengguna.*'); @endphp
                    <li class="px-3 py-2 rounded-lg transition duration-150 {{ $isPengguna ? 'bg-sawit-600 text-white shadow-xs' : 'hover:bg-white/8 text-white/80 hover:text-white' }}">
                        <a class="block truncate transition duration-150" href="{{ route('admin.pengguna.index') }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 shrink-0 {{ $isPengguna ? 'text-white' : 'text-white/60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">Kelola Pengguna</span>
                            </div>
                        </a>
                    </li>
                    @endif

                    <!-- Data Kebun -->
                    @php $isKebun = request()->routeIs('kebun.*'); @endphp
                    <li class="px-3 py-2 rounded-lg transition duration-150 {{ $isKebun ? 'bg-sawit-600 text-white shadow-xs' : 'hover:bg-white/8 text-white/80 hover:text-white' }}">
                        <a class="block truncate transition duration-150" href="{{ route('kebun.index') }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 shrink-0 {{ $isKebun ? 'text-white' : 'text-white/60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                </svg>
                                <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">Data Kebun</span>
                            </div>
                        </a>
                    </li>

                    <!-- Persetujuan Petugas (Hanya Pemilik Kebun) -->
                    @if(auth()->user()?->role === 'pemilik')
                    @php
                        $isPemilikPetugas = request()->routeIs('pemilik.petugas.*');
                        $pendingWorkerCount = \App\Models\PetugasKebun::where('id_pemilik', auth()->user()->id_pengguna)
                            ->where('status', 'menunggu')
                            ->count();
                    @endphp
                    <li class="px-3 py-2 rounded-lg transition duration-150 {{ $isPemilikPetugas ? 'bg-sawit-600 text-white shadow-xs' : 'hover:bg-white/8 text-white/80 hover:text-white' }}">
                        <a class="block truncate transition duration-150" href="{{ route('pemilik.petugas.index') }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center truncate">
                                    <svg class="w-5 h-5 shrink-0 {{ $isPemilikPetugas ? 'text-white' : 'text-white/60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">Petugas Kebun</span>
                                </div>
                                @if($pendingWorkerCount > 0)
                                    <span class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-[11px] font-bold rounded-full bg-white/20 text-white lg:hidden lg:sidebar-expanded:inline-flex 2xl:inline-flex">
                                        {{ $pendingWorkerCount }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    </li>
                    @endif

                    <!-- Data Blok -->
                    @php $isBlok = request()->routeIs('blok.*'); @endphp
                    <li class="px-3 py-2 rounded-lg transition duration-150 {{ $isBlok ? 'bg-sawit-600 text-white shadow-xs' : 'hover:bg-white/8 text-white/80 hover:text-white' }}">
                        <a class="block truncate transition duration-150" href="{{ route('blok.index') }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 shrink-0 {{ $isBlok ? 'text-white' : 'text-white/60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">Data Blok</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Transaksi -->
            <div>
                <h3 class="text-xs uppercase text-gray-400 dark:text-gray-500 font-semibold pl-3">
                    <span class="hidden lg:block lg:sidebar-expanded:hidden 2xl:hidden text-center w-6" aria-hidden="true">•••</span>
                    <span class="lg:hidden lg:sidebar-expanded:block 2xl:block">Transaksi</span>
                </h3>
                <ul class="mt-3">
                    <!-- Hasil Panen -->
                    @php $isHasilPanen = request()->routeIs('hasil-panen.index', 'hasil-panen.create', 'hasil-panen.edit'); @endphp
                    <li class="px-3 py-2 rounded-lg transition duration-150 {{ $isHasilPanen ? 'bg-sawit-600 text-white shadow-xs' : 'hover:bg-white/8 text-white/80 hover:text-white' }}">
                        <a class="block truncate transition duration-150" href="{{ route('hasil-panen.index') }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 shrink-0 {{ $isHasilPanen ? 'text-white' : 'text-white/60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                                <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">Hasil Panen</span>
                            </div>
                        </a>
                    </li>

                    <!-- Laporan & Analisis -->
                    @php $isLaporan = request()->routeIs('hasil-panen.laporan'); @endphp
                    <li class="px-3 py-2 rounded-lg transition duration-150 {{ $isLaporan ? 'bg-sawit-600 text-white shadow-xs' : 'hover:bg-white/8 text-white/80 hover:text-white' }}">
                        <a class="block truncate transition duration-150" href="{{ route('hasil-panen.laporan') }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 shrink-0 {{ $isLaporan ? 'text-white' : 'text-white/60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">Laporan Panen</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Sistem (Khusus Admin) -->
            @if(auth()->user()->role === 'admin')
            <div>
                <h3 class="text-xs uppercase text-gray-400 dark:text-gray-500 font-semibold pl-3">
                    <span class="hidden lg:block lg:sidebar-expanded:hidden 2xl:hidden text-center w-6" aria-hidden="true">•••</span>
                    <span class="lg:hidden lg:sidebar-expanded:block 2xl:block">Sistem</span>
                </h3>
                <ul class="mt-3">
                    <!-- Kelola Pengguna -->
                    <li class="mb-1 last:mb-0">
                        <a class="block text-gray-500/90 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 truncate transition duration-150 @if(request()->routeIs('admin.pengguna.*')) text-gray-800 dark:text-gray-200 @endif" href="{{ route('admin.pengguna.index') }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center truncate">
                                    <svg class="w-3 h-3 shrink-0 fill-current text-gray-400 dark:text-gray-500 mr-2" viewBox="0 0 12 12">
                                        <path d="M6 0a6 6 0 1 1 0 12A6 6 0 0 1 6 0Zm0 2a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z" />
                                    </svg>
                                    <span class="text-sm font-medium">Kelola Pengguna</span>
                                </div>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
            @endif

            <!-- Akun -->
            <div>
                <h3 class="text-[11px] uppercase tracking-wider text-white/45 font-semibold pl-3">
                    <span class="hidden lg:block lg:sidebar-expanded:hidden 2xl:hidden text-center w-6" aria-hidden="true">•••</span>
                    <span class="lg:hidden lg:sidebar-expanded:block 2xl:block">Akun</span>
                </h3>
                <ul class="mt-3 space-y-1">
                    @php $isProfile = request()->routeIs('profile.*'); @endphp
                    <li class="px-3 py-2 rounded-lg transition duration-150 {{ $isProfile ? 'bg-sawit-600 text-white shadow-xs' : 'hover:bg-white/8 text-white/80 hover:text-white' }}">
                        <a class="block truncate transition duration-150" href="{{ route('profile.show') }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 shrink-0 {{ $isProfile ? 'text-white' : 'text-white/60' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">Profil & Tema</span>
                            </div>
                        </a>
                    </li>
                    <li class="px-3 py-2 rounded-lg transition duration-150 hover:bg-red-950/40">
                        <form method="POST" action="{{ route('logout') }}" x-data>
                            @csrf
                            <a class="block text-white/80 hover:text-red-200 transition truncate" href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 shrink-0 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span class="text-sm font-medium ml-3 lg:opacity-0 lg:sidebar-expanded:opacity-100 2xl:opacity-100 duration-200">Logout</span>
                                </div>
                            </a>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Expand / collapse button -->
        <div class="pt-3 hidden lg:inline-flex 2xl:hidden justify-end mt-auto">
            <div class="w-12 pl-4 pr-3 py-2">
                <button class="text-white/60 hover:text-white transition-colors" @click="sidebarExpanded = !sidebarExpanded">
                    <span class="sr-only">Expand / collapse sidebar</span>
                    <svg class="shrink-0 fill-current text-white/60 sidebar-expanded:rotate-180" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                        <path d="M15 16a1 1 0 0 1-1-1V1a1 1 0 1 1 2 0v14a1 1 0 0 1-1 1ZM8.586 7H1a1 1 0 1 0 0 2h7.586l-2.793 2.793a1 1 0 1 0 1.414 1.414l4.5-4.5A.997.997 0 0 0 12 8.01M11.924 7.617a.997.997 0 0 0-.217-.324l-4.5-4.5a1 1 0 0 0-1.414 1.414L8.586 7M12 7.99a.996.996 0 0 0-.076-.373Z" />
                    </svg>
                </button>
            </div>
        </div>

    </div>
</div>

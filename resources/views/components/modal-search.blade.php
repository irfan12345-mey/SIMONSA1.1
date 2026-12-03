<!-- Search button -->
<div x-data="{ searchOpen: false, query: '' }">
    <!-- Button -->
    <button
        class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 lg:hover:bg-gray-200 dark:hover:bg-gray-700/50 dark:lg:hover:bg-gray-800 rounded-full"
        :class="{ 'bg-gray-200 dark:bg-gray-800': searchOpen }"
        @click.prevent="searchOpen = true;if (searchOpen) $nextTick(()=>{$refs.searchInput.focus()});"
        aria-controls="search-modal"
    >
        <span class="sr-only">Cari Menu</span>
        <svg class="fill-current text-gray-500/80 dark:text-gray-400/80" width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
            <path d="M7 14c-3.86 0-7-3.14-7-7s3.14-7 7-7 7 3.14 7 7-3.14 7-7 7ZM7 2C4.243 2 2 4.243 2 7s2.243 5 5 5 5-2.243 5-5-2.243-5-5-5Z" />
            <path d="m13.314 11.9 2.393 2.393a.999.999 0 1 1-1.414 1.414L11.9 13.314a8.019 8.019 0 0 0 1.414-1.414Z" />
        </svg>
    </button>
    <!-- Modal backdrop -->
    <div
        class="fixed inset-0 bg-gray-900/30 z-50 transition-opacity"
        x-show="searchOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-out duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        aria-hidden="true"
        x-cloak
    ></div>
    <!-- Modal dialog -->
    <div
        id="search-modal"
        class="fixed inset-0 z-50 overflow-hidden flex items-start top-20 mb-4 justify-center px-4 sm:px-6"
        role="dialog"
        aria-modal="true"
        x-show="searchOpen"
        x-transition:enter="transition ease-in-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in-out duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        x-cloak
    >
        <div
            class="bg-white dark:bg-gray-800 border border-transparent dark:border-gray-700/60 overflow-auto max-w-2xl w-full max-h-full rounded-xl shadow-lg"
            @click.outside="searchOpen = false"
            @keydown.escape.window="searchOpen = false"
        >
            <!-- Search form -->
            <form class="border-b border-gray-200 dark:border-gray-700/60" @submit.prevent>
                <div class="relative">
                    <label for="modal-search" class="sr-only">Cari Menu</label>
                    <input id="modal-search" x-model="query" class="w-full dark:text-gray-300 bg-white dark:bg-gray-800 border-0 focus:ring-transparent placeholder-gray-400 dark:placeholder-gray-500 appearance-none py-3 pl-10 pr-4" type="search" placeholder="Cari halaman atau aksi cepat di SIMONSA…" x-ref="searchInput" />
                    <button class="absolute inset-0 right-auto group" type="button" aria-label="Search">
                        <svg class="shrink-0 fill-current text-gray-400 dark:text-gray-500 group-hover:text-gray-500 dark:group-hover:text-gray-400 ml-4 mr-2" width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 14c-3.86 0-7-3.14-7-7s3.14-7 7-7 7 3.14 7 7-3.14 7-7 7ZM7 2C4.243 2 2 4.243 2 7s2.243 5 5 5 5-2.243 5-5-2.243-5-5-5Z" />
                            <path d="m13.314 11.9 2.393 2.393a.999.999 0 1 1-1.414 1.414L11.9 13.314a8.019 8.019 0 0 0 1.414-1.414Z" />
                        </svg>
                    </button>
                </div>
            </form>
            <div class="py-4 px-2">
                <div class="mb-3 last:mb-0">
                    <div class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase px-2 mb-2">Navigasi Cepat</div>
                    <ul class="text-sm space-y-0.5">
                        <li x-show="'dashboard ringkasan'.includes(query.toLowerCase())">
                            <a class="flex items-center p-2 text-gray-800 dark:text-gray-100 hover:bg-stone-100 dark:hover:bg-stone-700/30 rounded-lg" href="{{ route('dashboard') }}" @click="searchOpen = false">
                                <span class="w-2 h-2 rounded-full bg-sawit-500 mr-3"></span>
                                <span><span class="font-medium">Dashboard</span> — <span class="text-gray-500 dark:text-gray-400">Ringkasan monitoring panen</span></span>
                            </a>
                        </li>
                        @if(auth()->user()?->role === 'admin')
                        <li x-show="'kelola pengguna user akun'.includes(query.toLowerCase())">
                            <a class="flex items-center p-2 text-gray-800 dark:text-gray-100 hover:bg-stone-100 dark:hover:bg-stone-700/30 rounded-lg" href="{{ route('admin.pengguna.index') }}" @click="searchOpen = false">
                                <span class="w-2 h-2 rounded-full bg-stone-500 mr-3"></span>
                                <span><span class="font-medium">Kelola Pengguna</span> — <span class="text-gray-500 dark:text-gray-400">Aktivasi & status akun</span></span>
                            </a>
                        </li>
                        @endif
                        <li x-show="'data kebun lokasi pemilik'.includes(query.toLowerCase())">
                            <a class="flex items-center p-2 text-gray-800 dark:text-gray-100 hover:bg-stone-100 dark:hover:bg-stone-700/30 rounded-lg" href="{{ route('kebun.index') }}" @click="searchOpen = false">
                                <span class="w-2 h-2 rounded-full bg-sawit-600 mr-3"></span>
                                <span><span class="font-medium">Data Kebun</span> — <span class="text-gray-500 dark:text-gray-400">Daftar kebun & penempatan kerja</span></span>
                            </a>
                        </li>
                        @if(auth()->user()?->role === 'pemilik')
                        <li x-show="'petugas pekerja persetujuan terima tolak'.includes(query.toLowerCase())">
                            <a class="flex items-center p-2 text-gray-800 dark:text-gray-100 hover:bg-stone-100 dark:hover:bg-stone-700/30 rounded-lg" href="{{ route('pemilik.petugas.index') }}" @click="searchOpen = false">
                                <span class="w-2 h-2 rounded-full bg-amber-600 mr-3"></span>
                                <span><span class="font-medium">Petugas Kebun</span> — <span class="text-gray-500 dark:text-gray-400">Persetujuan pekerja kebun</span></span>
                            </a>
                        </li>
                        @endif
                        <li x-show="'data blok luas'.includes(query.toLowerCase())">
                            <a class="flex items-center p-2 text-gray-800 dark:text-gray-100 hover:bg-stone-100 dark:hover:bg-stone-700/30 rounded-lg" href="{{ route('blok.index') }}" @click="searchOpen = false">
                                <span class="w-2 h-2 rounded-full bg-amber-700 mr-3"></span>
                                <span><span class="font-medium">Data Blok</span> — <span class="text-gray-500 dark:text-gray-400">Daftar kode & luas blok</span></span>
                            </a>
                        </li>
                        <li x-show="'hasil panen tbs berat'.includes(query.toLowerCase())">
                            <a class="flex items-center p-2 text-gray-800 dark:text-gray-100 hover:bg-stone-100 dark:hover:bg-stone-700/30 rounded-lg" href="{{ route('hasil-panen.index') }}" @click="searchOpen = false">
                                <span class="w-2 h-2 rounded-full bg-sawit-400 mr-3"></span>
                                <span><span class="font-medium">Hasil Panen</span> — <span class="text-gray-500 dark:text-gray-400">Catatan TBS & filter tanggal</span></span>
                            </a>
                        </li>
                        <li x-show="'laporan panen cetak bulanan'.includes(query.toLowerCase())">
                            <a class="flex items-center p-2 text-gray-800 dark:text-gray-100 hover:bg-stone-100 dark:hover:bg-stone-700/30 rounded-lg" href="{{ route('hasil-panen.laporan') }}" @click="searchOpen = false">
                                <span class="w-2 h-2 rounded-full bg-sawit-700 mr-3"></span>
                                <span><span class="font-medium">Laporan Panen</span> — <span class="text-gray-500 dark:text-gray-400">Rekap & cetak laporan bulanan</span></span>
                            </a>
                        </li>
                        @if(auth()->user()?->role === 'petugas')
                        <li x-show="'catat panen baru tambah input'.includes(query.toLowerCase())">
                            <a class="flex items-center p-2 text-gray-800 dark:text-gray-100 hover:bg-stone-100 dark:hover:bg-stone-700/30 rounded-lg" href="{{ route('hasil-panen.create') }}" @click="searchOpen = false">
                                <span class="w-2 h-2 rounded-full bg-sawit-600 mr-3"></span>
                                <span><span class="font-medium">+ Catat Hasil Panen</span> — <span class="text-gray-500 dark:text-gray-400">Input panen baru</span></span>
                            </a>
                        </li>
                        @endif
                        <li x-show="'profil pengaturan tema password'.includes(query.toLowerCase())">
                            <a class="flex items-center p-2 text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-700/30 rounded-lg" href="{{ route('profile.show') }}" @click="searchOpen = false">
                                <span class="w-2 h-2 rounded-full bg-gray-400 mr-3"></span>
                                <span><span class="font-medium">Profil & Pengaturan Tema</span> — <span class="text-gray-500 dark:text-gray-400">Ubah akun & mode tampilan</span></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

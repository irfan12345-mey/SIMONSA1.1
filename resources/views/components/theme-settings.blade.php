<div class="col-span-6 sm:col-span-4">
    <div class="flex gap-4" x-data="{
        isDark: localStorage.getItem('dark-mode') === 'true',
        setTheme(mode) {
            this.isDark = mode === 'dark';
            localStorage.setItem('dark-mode', this.isDark ? 'true' : 'false');
            if (this.isDark) {
                document.documentElement.classList.add('dark');
                document.documentElement.style.colorScheme = 'dark';
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.style.colorScheme = 'light';
            }
            document.querySelectorAll('.light-switch').forEach(el => { el.checked = this.isDark; });
            document.dispatchEvent(new CustomEvent('darkMode', { detail: { mode: this.isDark ? 'on' : 'off' } }));
        }
    }"
    @darkMode.window="isDark = $event.detail.mode === 'on'">
        <!-- Tombol Light Mode -->
        <button type="button"
                @click="setTheme('light')"
                :class="{'ring-2 ring-sawit-600 border-sawit-600': !isDark}"
                class="flex flex-col items-center justify-center p-4 bg-white border border-stone-200 rounded-xl shadow-xs hover:bg-stone-50 focus:outline-none w-28 transition-all cursor-pointer">
            <svg class="w-6 h-6 text-sawit-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            <span class="text-xs font-semibold text-stone-900">Terang</span>
        </button>

        <!-- Tombol Dark Mode -->
        <button type="button"
                @click="setTheme('dark')"
                :class="{'ring-2 ring-sawit-500 border-sawit-500': isDark}"
                class="flex flex-col items-center justify-center p-4 bg-[#1f1a16] border border-stone-700 rounded-xl shadow-xs hover:bg-stone-900 focus:outline-none w-28 transition-all cursor-pointer">
            <svg class="w-6 h-6 text-sawit-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
            <span class="text-xs font-semibold text-stone-100">Gelap</span>
        </button>
    </div>
</div>

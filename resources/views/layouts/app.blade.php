<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMONSA') }} Sistem Monitoring & Analisis Panen</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400..700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles

        <script>
            if (localStorage.getItem('dark-mode') === 'false' || !('dark-mode' in localStorage)) {
                document.querySelector('html').classList.remove('dark');
                document.querySelector('html').style.colorScheme = 'light';
            } else {
                document.querySelector('html').classList.add('dark');
                document.querySelector('html').style.colorScheme = 'dark';
            }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body
        data-role="{{ Auth::user()?->role ?? 'pemilik' }}"
        class="font-inter antialiased bg-[var(--app-bg)] text-[var(--text-primary)]"
        :class="{ 'sidebar-expanded': sidebarExpanded }"
        x-data="{ sidebarOpen: false, sidebarExpanded: localStorage.getItem('sidebar-expanded') === null ? true : localStorage.getItem('sidebar-expanded') === 'true' }"
        x-init="$watch('sidebarExpanded', value => localStorage.setItem('sidebar-expanded', value))"
    >

        <script>
            if (localStorage.getItem('sidebar-expanded') === null || localStorage.getItem('sidebar-expanded') === 'true') {
                document.querySelector('body').classList.add('sidebar-expanded');
            } else {
                document.querySelector('body').classList.remove('sidebar-expanded');
            }
        </script>

        <!-- Page wrapper -->
        <div class="flex h-[100dvh] overflow-hidden">

            <x-app.sidebar :variant="$attributes['sidebarVariant']" />

            <!-- Content area -->
            <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden @if($attributes['background']){{ $attributes['background'] }}@endif print:bg-white" x-ref="contentarea">

                <x-app.header :variant="$attributes['headerVariant']" />

                @if (isset($header))
                    <div class="bg-[var(--card-bg)] border-b border-[var(--card-border)] print:hidden">
                        <div class="px-4 sm:px-6 lg:px-8 py-4 w-full max-w-9xl mx-auto">
                            {{ $header }}
                        </div>
                    </div>
                @endif

                <main class="grow">
                    {{ $slot }}
                </main>

            </div>

        </div>

        @livewireScriptConfig

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // 1. Staggered entrance animation for cards, banners, and main sections
                const targets = document.querySelectorAll('main .rounded-xl, main .rounded-2xl');
                targets.forEach((el, idx) => {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(14px)';
                    el.style.transition = 'opacity 0.42s cubic-bezier(0.16, 1, 0.3, 1), transform 0.42s cubic-bezier(0.16, 1, 0.3, 1)';
                    setTimeout(() => {
                        el.style.opacity = '1';
                        el.style.transform = 'translateY(0)';
                    }, Math.min(idx * 55, 450));
                });

                // 2. Smooth count-up animation for stat numbers
                document.querySelectorAll('main .text-3xl.font-black').forEach((el) => {
                    const raw = el.textContent.trim().replace(/\./g, '');
                    const target = parseInt(raw, 10);
                    if (isNaN(target) || target <= 0) return;

                    const duration = 700;
                    const start = performance.now();
                    const step = (now) => {
                        const progress = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        const current = Math.floor(eased * target);
                        el.textContent = new Intl.NumberFormat('id-ID').format(current);
                        if (progress < 1) {
                            requestAnimationFrame(step);
                        } else {
                            el.textContent = new Intl.NumberFormat('id-ID').format(target);
                        }
                    };
                    requestAnimationFrame(step);
                });

                // 3. Subtle press/spring feedback on buttons
                document.querySelectorAll('.btn').forEach((btn) => {
                    btn.style.transition = 'transform 0.15s ease, background-color 0.2s ease, box-shadow 0.2s ease';
                    btn.addEventListener('mousedown', () => { btn.style.transform = 'scale(0.97)'; });
                    btn.addEventListener('mouseup', () => { btn.style.transform = 'scale(1)'; });
                    btn.addEventListener('mouseleave', () => { btn.style.transform = 'scale(1)'; });
                });
            });
        </script>
    </body>
</html>

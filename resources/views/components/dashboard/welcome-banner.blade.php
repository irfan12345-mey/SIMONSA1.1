@props([
    'subtitle' => '',
    'badge' => '',
])

@php
    $user = Auth::user();
    $nama = $user?->nama ?? $user?->username ?? 'Pengguna';
    $username = $user?->username ?? '-';
    $roleText = match($user?->role) {
        'admin'   => 'Administrator',
        'pemilik' => 'Pemilik Kebun',
        'petugas' => 'Petugas Kebun',
        default   => 'Pengguna',
    };
    $initial = strtoupper(substr($nama, 0, 1));
@endphp

<div class="relative overflow-hidden rounded-2xl text-white border border-white/10 shadow-md print:hidden"
     style="background: linear-gradient(135deg, var(--role-banner-from) 0%, var(--role-banner-to) 100%);">

    {{-- Decorative SVG pattern overlay (dot grid) --}}
    <div class="absolute inset-0 opacity-[0.07] pointer-events-none" aria-hidden="true">
        <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="banner-dots" x="0" y="0" width="24" height="24" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="2" fill="white"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#banner-dots)"/>
        </svg>
    </div>

    {{-- Decorative circle glows --}}
    <div class="absolute -top-14 -right-14 w-56 h-56 rounded-full bg-white/[0.06] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute -bottom-10 -left-10 w-40 h-40 rounded-full bg-white/[0.05] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-1/2 right-24 -translate-y-1/2 w-28 h-28 rounded-full bg-white/[0.04] pointer-events-none hidden lg:block" aria-hidden="true"></div>

    <div class="relative px-6 py-6 sm:px-8 sm:py-7 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

        {{-- Left: Avatar + Text --}}
        <div class="flex items-center gap-5">
            {{-- Avatar circle with initial --}}
            <div class="w-14 h-14 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0 shadow-sm backdrop-blur-xs">
                <span class="text-2xl font-bold text-white/90 select-none">{{ $initial }}</span>
            </div>

            <div>
                {{-- Badges row --}}
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold tracking-wide uppercase"
                          style="background-color: var(--role-badge-bg); color: var(--role-badge-text);">
                        {{ $badge ?: $roleText }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-mono bg-white/12 text-white/80 border border-white/20">
                        {{ '@' . $username }}
                    </span>
                </div>

                {{-- Greeting --}}
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-none">
                    Selamat Datang, <span class="text-white/90">{{ $nama }}</span>
                </h1>

                @if($subtitle)
                    <p class="text-sm text-white/65 mt-1.5 max-w-lg leading-relaxed">{{ $subtitle }}</p>
                @endif
            </div>
        </div>

        {{-- Right: Action buttons --}}
        @if(isset($actions))
            <div class="flex flex-wrap items-center gap-2.5 shrink-0 lg:flex-col xl:flex-row">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>

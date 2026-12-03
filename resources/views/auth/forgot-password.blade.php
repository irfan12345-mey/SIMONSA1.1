<x-authentication-layout>
    <div id="forgot-wrapper">
        
        <!-- Ikon Bulat di Atas (Animasi Floating) -->
        <div class="fade-up" style="display: flex; justify-content: center; margin-bottom: 1.5rem; animation-delay: 0.1s;">
            <div class="floating-icon" style="width: 4.5rem; height: 4.5rem; border-radius: 50%; border: 1px solid rgba(16, 185, 129, 0.5); display: flex; align-items: center; justify-content: center; background-color: rgba(17, 36, 26, 0.8); box-shadow: 0 0 30px rgba(16, 185, 129, 0.25); backdrop-filter: blur(8px);">
                <img src="{{ asset('images/logo.png') }}" alt="Icon" style="width: 2.5rem; height: 2.5rem; object-fit: contain;" />
            </div>
        </div>

        <!-- Judul (Animasi Typing) -->
        <div class="fade-up" style="text-align: center; margin-bottom: 2.5rem; animation-delay: 0.2s;">
            <h1 style="color: white; font-size: 1.6rem; font-weight: 800; margin: 0 0 0.5rem 0; letter-spacing: -0.02em; min-height: 38px;">
                <span id="typing-text"></span><span class="cursor">|</span>
            </h1>
            <p style="color: #9ca3af; font-size: 0.875rem; margin: 0; line-height: 1.5;">
                Masukkan username atau email Anda. Kami akan mengarahkan Anda ke halaman pembuatan password baru.
            </p>
        </div>

        @if (session('status'))
            <div class="fade-up" style="margin-bottom: 1rem; font-size: 0.875rem; color: #34d399; text-align: center; background-color: rgba(6, 78, 59, 0.4); padding: 0.75rem; border-radius: 0.75rem; border: 1px solid rgba(16, 185, 129, 0.2); animation-delay: 0.3s;">
                {{ session('status') }}
            </div>
        @endif

        <form method="GET" action="{{ route('password.reset.form') }}" id="forgot-form" style="display: flex; flex-direction: column; gap: 1.25rem;">
            @csrf

            <!-- Username / Email -->
            <div class="fade-up" style="position: relative; animation-delay: 0.3s;">
                <div class="icon-wrapper" style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none; transition: all 0.3s ease;">
                    <svg style="height: 1.25rem; width: 1.25rem; color: #6b7280; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                    </svg>
                </div>
                <input id="username" class="custom-input" style="display: block; width: 100%; padding: 0.9rem 1rem 0.9rem 2.75rem; background-color: rgba(5, 16, 10, 0.6) !important; border: 1px solid #2d4a3b; border-radius: 0.75rem; color: white !important; font-size: 0.9rem; box-sizing: border-box; outline: none; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);" type="text" name="username" value="{{ old('username') }}" required autofocus placeholder="Username atau Email Anda" />
                @error('username')
                    <div style="font-size: 0.75rem; margin-top: 0.35rem; color: #f87171;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tombol Lanjutkan (Animasi Shimmer) -->
            <div class="fade-up" style="padding-top: 0.5rem; animation-delay: 0.4s;">
                <button type="submit" class="shimmer-btn" style="position: relative; overflow: hidden; width: 100%; padding: 0.9rem 1rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #ffffff; font-weight: 700; border-radius: 0.75rem; border: none; cursor: pointer; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);">
                    <span style="position: relative; z-index: 2;">Lanjutkan</span>
                </button>
            </div>
        </form>

        <!-- Footer Form -->
        <div class="fade-up" style="padding-top: 1.5rem; text-align: center; animation-delay: 0.5s;">
            <div style="font-size: 0.875rem; color: #9ca3af;">
                Ingat password Anda? <a style="font-weight: 600; color: #d4af37; text-decoration: none; transition: color 0.2s;" href="{{ route('login') }}" onmouseover="this.style.color='#fbbf24'" onmouseout="this.style.color='#d4af37'">Kembali ke Login</a>
            </div>
        </div>
    </div>

    <!-- CSS ANIMASI (Sama seperti Login) -->
    <style>
        .fade-up { opacity: 0; transform: translateY(15px); animation: fadeUpAnim 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeUpAnim { to { opacity: 1; transform: translateY(0); } }
        .floating-icon { animation: floatAnim 3s ease-in-out infinite; }
        @keyframes floatAnim { 0% { transform: translateY(0px); } 50% { transform: translateY(-6px); } 100% { transform: translateY(0px); } }
        .cursor { color: #10b981; animation: blink 1s step-end infinite; }
        @keyframes blink { 50% { opacity: 0; } }
        .custom-input:focus { border-color: #10b981 !important; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2) !important; }
        .custom-input:focus + .icon-wrapper svg { color: #10b981 !important; transform: scale(1.1); }
        .shimmer-btn::after { content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%; background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%); transform: skewX(-25deg); animation: shimmerAnim 3s infinite; }
        @keyframes shimmerAnim { 100% { left: 200%; } }
        .shimmer-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6) !important; }
    </style>

    <!-- JAVASCRIPT UNTUK TYPING EFFECT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const text = "Lupa Password?";
            const typingElement = document.getElementById('typing-text');
            let i = 0;
            
            function typeWriter() {
                if (i < text.length) {
                    typingElement.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, 100);
                }
            }
            setTimeout(typeWriter, 300);
        });
    </script>
</x-authentication-layout>
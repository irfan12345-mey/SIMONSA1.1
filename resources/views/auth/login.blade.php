<x-authentication-layout>
    <div id="login-wrapper">
        
        <!-- Ikon Bulat di Atas -->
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
            <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Akses dashboard monitoring produktivitas panen</p>
        </div>

        @if (session('status'))
            <div class="fade-up" style="margin-bottom: 1rem; font-size: 0.875rem; color: #34d399; text-align: center; background-color: rgba(6, 78, 59, 0.4); padding: 0.75rem; border-radius: 0.75rem; border: 1px solid rgba(16, 185, 129, 0.2); animation-delay: 0.3s;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="login-form" style="display: flex; flex-direction: column; gap: 1.25rem;">
            @csrf

            <!-- Username -->
            <div class="fade-up" style="position: relative; animation-delay: 0.3s;">
                <div class="icon-wrapper" style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none; transition: all 0.3s ease;">
                    <svg style="height: 1.25rem; width: 1.25rem; color: #6b7280; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <input id="username" class="custom-input" style="display: block; width: 100%; padding: 0.9rem 1rem 0.9rem 2.75rem; background-color: rgba(5, 16, 10, 0.6) !important; border: 1px solid #2d4a3b; border-radius: 0.75rem; color: white !important; font-size: 0.9rem; box-sizing: border-box; outline: none; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Username atau Email" />
                @error('username')
                    <div style="font-size: 0.75rem; margin-top: 0.35rem; color: #f87171;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="fade-up" style="position: relative; animation-delay: 0.4s;">
                <div class="icon-wrapper" style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none; transition: all 0.3s ease;">
                    <svg style="height: 1.25rem; width: 1.25rem; color: #6b7280; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                
                <input id="password" class="custom-input" style="display: block; width: 100%; padding: 0.9rem 2.75rem 0.9rem 2.75rem; background-color: rgba(5, 16, 10, 0.6) !important; border: 1px solid #2d4a3b; border-radius: 0.75rem; color: white !important; font-size: 0.9rem; box-sizing: border-box; outline: none; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);" type="password" name="password" required autocomplete="current-password" placeholder="Password" />

                <!-- Ikon Mata -->
                <div id="toggle-password" style="position: absolute; top: 0; bottom: 0; right: 0; padding-right: 1rem; display: flex; align-items: center; cursor: pointer; color: #6b7280; transition: color 0.2s;">
                    <svg id="eye-icon" style="height: 1.25rem; width: 1.25rem; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                
                @error('password')
                    <div style="font-size: 0.75rem; margin-top: 0.35rem; color: #f87171;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember & Forgot -->
            <div class="fade-up" style="display: flex; align-items: center; justify-content: space-between; margin-top: 0.25rem; animation-delay: 0.5s;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="remember" style="width: 1.1rem; height: 1.1rem; accent-color: #10b981; background-color: #05100a; border: 1px solid #2d4a3b; border-radius: 0.25rem;" />
                    <span style="font-size: 0.875rem; margin-left: 0.5rem; color: #d1d5db;">Ingat Saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a style="font-size: 0.875rem; font-weight: 600; color: #d4af37; text-decoration: none; transition: color 0.2s;" href="{{ route('password.request') }}" onmouseover="this.style.color='#fbbf24'" onmouseout="this.style.color='#d4af37'">
                        Lupa Password?
                    </a>
                @endif
            </div>

            <!-- Tombol Masuk (Animasi Shimmer) -->
            <div class="fade-up" style="padding-top: 0.5rem; animation-delay: 0.6s;">
                <button type="submit" class="shimmer-btn" style="position: relative; overflow: hidden; width: 100%; padding: 0.9rem 1rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #ffffff; font-weight: 700; border-radius: 0.75rem; border: none; cursor: pointer; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);">
                    <span style="position: relative; z-index: 2;">Masuk</span>
                </button>
            </div>
        </form>

        <!-- Footer Form -->
        <div class="fade-up" style="padding-top: 1.5rem; text-align: center; animation-delay: 0.7s;">
            <div style="font-size: 0.875rem; color: #9ca3af;">
                Belum punya akun? <a style="font-weight: 600; color: #d4af37; text-decoration: none; transition: color 0.2s;" href="{{ route('register') }}" onmouseover="this.style.color='#fbbf24'" onmouseout="this.style.color='#d4af37'">Daftar di sini</a>
            </div>
        </div>
    </div>

    <!-- CSS ANIMASI -->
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

    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const text = "Masuk ke Sistem";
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

            const togglePassword = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                eyeIcon.style.color = type === 'text' ? '#10b981' : '#6b7280';
            });
        });
    </script>
</x-authentication-layout>
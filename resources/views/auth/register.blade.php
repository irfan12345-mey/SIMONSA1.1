<x-authentication-layout>
    <div id="register-wrapper">
        
        <!-- Ikon Bulat di Atas (Animasi Floating) -->
        <div class="fade-up" style="display: flex; justify-content: center; margin-bottom: 1.5rem; animation-delay: 0.1s;">
            <div class="floating-icon" style="width: 4.5rem; height: 4.5rem; border-radius: 50%; border: 1px solid rgba(16, 185, 129, 0.5); display: flex; align-items: center; justify-content: center; background-color: rgba(17, 36, 26, 0.8); box-shadow: 0 0 30px rgba(16, 185, 129, 0.25); backdrop-filter: blur(8px);">
                <img src="{{ asset('images/logo.png') }}" alt="Icon" style="width: 2.5rem; height: 2.5rem; object-fit: contain;" />
            </div>
        </div>

        <!-- Judul (Animasi Typing) -->
        <div class="fade-up" style="text-align: center; margin-bottom: 2rem; animation-delay: 0.2s;">
            <h1 style="color: white; font-size: 1.6rem; font-weight: 800; margin: 0 0 0.5rem 0; letter-spacing: -0.02em; min-height: 38px;">
                <span id="typing-text"></span><span class="cursor">|</span>
            </h1>
            <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Lengkapi data diri Anda untuk bergabung</p>
        </div>

        <form method="POST" action="{{ route('register') }}" id="register-form" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf
            
            <!-- Nama Lengkap -->
            <div class="fade-up" style="position: relative; animation-delay: 0.3s;">
                <div class="icon-wrapper" style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none; transition: all 0.3s ease;">
                    <svg style="height: 1.25rem; width: 1.25rem; color: #6b7280; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <input id="nama" class="custom-input" style="display: block; width: 100%; padding: 0.85rem 1rem 0.85rem 2.75rem; background-color: rgba(5, 16, 10, 0.6) !important; border: 1px solid #2d4a3b; border-radius: 0.75rem; color: white !important; font-size: 0.9rem; box-sizing: border-box; outline: none; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);" type="text" name="nama" value="{{ old('nama') }}" required autofocus placeholder="Masukkan nama lengkap" />
                @error('nama')
                    <div style="font-size: 0.75rem; margin-top: 0.35rem; color: #f87171;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Username -->
            <div class="fade-up" style="position: relative; animation-delay: 0.4s;">
                <div class="icon-wrapper" style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none; transition: all 0.3s ease;">
                    <svg style="height: 1.25rem; width: 1.25rem; color: #6b7280; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <input id="username" class="custom-input" style="display: block; width: 100%; padding: 0.85rem 1rem 0.85rem 2.75rem; background-color: rgba(5, 16, 10, 0.6) !important; border: 1px solid #2d4a3b; border-radius: 0.75rem; color: white !important; font-size: 0.9rem; box-sizing: border-box; outline: none; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);" type="text" name="username" value="{{ old('username') }}" required placeholder="Pilih username unik" />
                @error('username')
                    <div style="font-size: 0.75rem; margin-top: 0.35rem; color: #f87171;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="fade-up" style="position: relative; animation-delay: 0.5s;">
                <div class="icon-wrapper" style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none; transition: all 0.3s ease;">
                    <svg style="height: 1.25rem; width: 1.25rem; color: #6b7280; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <input id="email" class="custom-input" style="display: block; width: 100%; padding: 0.85rem 1rem 0.85rem 2.75rem; background-color: rgba(5, 16, 10, 0.6) !important; border: 1px solid #2d4a3b; border-radius: 0.75rem; color: white !important; font-size: 0.9rem; box-sizing: border-box; outline: none; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);" type="email" name="email" value="{{ old('email') }}" required placeholder="contoh@gmail.com" />
                @error('email')
                    <div style="font-size: 0.75rem; margin-top: 0.35rem; color: #f87171;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Role (Custom Dropdown) -->
            <div class="fade-up" style="position: relative; animation-delay: 0.6s;">
                <input type="hidden" name="role" id="role-input" value="{{ old('role') }}" required>
                
                <div style="position: relative;">
                    <button type="button" id="dropdown-button" onclick="toggleDropdown()" style="width: 100%; padding: 0.85rem 1rem 0.85rem 2.75rem; background-color: rgba(5, 16, 10, 0.6) !important; border: 1px solid #2d4a3b; border-radius: 0.75rem; color: #9ca3af; font-size: 0.9rem; text-align: left; display: flex; justify-content: space-between; align-items: center; cursor: pointer; outline: none; transition: all 0.3s ease;">
                        <div style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none;">
                            <svg style="height: 1.25rem; width: 1.25rem; color: #6b7280; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <span id="dropdown-text" style="margin-left: 0.5rem;">
                            @if(old('role') == 'pemilik') Pemilik Kebun
                            @elseif(old('role') == 'petugas') Petugas Panen
                            @else -- Pilih Role -- @endif
                        </span>
                        <svg style="height: 1.25rem; width: 1.25rem; transition: transform 0.2s;" id="dropdown-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div id="dropdown-menu" style="display: none; position: absolute; top: 100%; left: 0; right: 0; margin-top: 0.5rem; background-color: #0c1a13; border: 1px solid #1f3d2c; border-radius: 0.75rem; box-shadow: 0 10px 25px rgba(0,0,0,0.5); z-index: 50; overflow: hidden;">
                        <ul style="list-style: none; margin: 0; padding: 0;">
                            <li onclick="selectRole('pemilik', 'Pemilik Kebun')" style="padding: 0.75rem 1rem; color: #d1d5db; font-size: 0.875rem; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.backgroundColor='#1f3d2c'" onmouseout="this.style.backgroundColor='transparent'">
                                Pemilik Kebun
                            </li>
                            <li onclick="selectRole('petugas', 'Petugas Panen')" style="padding: 0.75rem 1rem; color: #d1d5db; font-size: 0.875rem; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.backgroundColor='#1f3d2c'" onmouseout="this.style.backgroundColor='transparent'">
                                Petugas Panen
                            </li>
                        </ul>
                    </div>
                </div>
                @error('role')
                    <div style="font-size: 0.75rem; margin-top: 0.35rem; color: #f87171;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="fade-up" style="position: relative; animation-delay: 0.7s;">
                <div class="icon-wrapper" style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none; transition: all 0.3s ease;">
                    <svg style="height: 1.25rem; width: 1.25rem; color: #6b7280; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <input id="password" class="custom-input" style="display: block; width: 100%; padding: 0.85rem 1rem 0.85rem 2.75rem; background-color: rgba(5, 16, 10, 0.6) !important; border: 1px solid #2d4a3b; border-radius: 0.75rem; color: white !important; font-size: 0.9rem; box-sizing: border-box; outline: none; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);" type="password" name="password" required placeholder="Minimal 8 karakter" />
                @error('password')
                    <div style="font-size: 0.75rem; margin-top: 0.35rem; color: #f87171;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div class="fade-up" style="position: relative; animation-delay: 0.8s;">
                <div class="icon-wrapper" style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none; transition: all 0.3s ease;">
                    <svg style="height: 1.25rem; width: 1.25rem; color: #6b7280; transition: all 0.3s ease;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <input id="password_confirmation" class="custom-input" style="display: block; width: 100%; padding: 0.85rem 1rem 0.85rem 2.75rem; background-color: rgba(5, 16, 10, 0.6) !important; border: 1px solid #2d4a3b; border-radius: 0.75rem; color: white !important; font-size: 0.9rem; box-sizing: border-box; outline: none; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);" type="password" name="password_confirmation" required placeholder="Ketik ulang password" />
            </div>

            <!-- Tombol Daftar (Shimmer) -->
            <div class="fade-up" style="padding-top: 0.5rem; animation-delay: 0.9s;">
                <button type="submit" class="shimmer-btn" style="position: relative; overflow: hidden; width: 100%; padding: 0.9rem 1rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #ffffff; font-weight: 700; border-radius: 0.75rem; border: none; cursor: pointer; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);">
                    <span style="position: relative; z-index: 2;">Daftar Sekarang</span>
                </button>
            </div>
        </form>

        <!-- Footer Form -->
        <div class="fade-up" style="padding-top: 1.5rem; text-align: center; animation-delay: 1s;">
            <div style="font-size: 0.875rem; color: #9ca3af;">
                Sudah punya akun? <a style="font-weight: 600; color: #d4af37; text-decoration: none; transition: color 0.2s;" href="{{ route('login') }}" onmouseover="this.style.color='#fbbf24'" onmouseout="this.style.color='#d4af37'">Masuk di sini</a>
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

    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Efek Mengetik
            const text = "Daftar Akun";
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

            // 2. Custom Dropdown Logic
            const dropdownButton = document.getElementById('dropdown-button');
            const dropdownMenu = document.getElementById('dropdown-menu');
            
            // Tambahkan efek fokus pada tombol dropdown
            dropdownButton.addEventListener('focus', function() {
                this.style.borderColor = '#10b981';
                this.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.2)';
                const svg = this.querySelector('.icon-wrapper svg');
                if(svg) svg.style.color = '#10b981';
            });
            dropdownButton.addEventListener('blur', function() {
                this.style.borderColor = '#2d4a3b';
                this.style.boxShadow = 'none';
                const svg = this.querySelector('.icon-wrapper svg');
                if(svg) svg.style.color = '#6b7280';
            });

            // 3. Toggle Password (Opsional: Tambahkan ikon mata jika ingin)
        });

        function toggleDropdown() {
            const menu = document.getElementById('dropdown-menu');
            const icon = document.getElementById('dropdown-icon');
            if (menu.style.display === 'none') {
                menu.style.display = 'block';
                icon.style.transform = 'rotate(180deg)';
            } else {
                menu.style.display = 'none';
                icon.style.transform = 'rotate(0deg)';
            }
        }

        function selectRole(value, text) {
            document.getElementById('role-input').value = value;
            const dropdownText = document.getElementById('dropdown-text');
            dropdownText.innerText = text;
            dropdownText.style.color = 'white';
            document.getElementById('dropdown-menu').style.display = 'none';
            document.getElementById('dropdown-icon').style.transform = 'rotate(0deg)';
        }

        window.onclick = function(event) {
            if (!event.target.closest('#dropdown-button') && !event.target.closest('#dropdown-menu')) {
                document.getElementById('dropdown-menu').style.display = 'none';
                document.getElementById('dropdown-icon').style.transform = 'rotate(0deg)';
            }
        }
    </script>
</x-authentication-layout>
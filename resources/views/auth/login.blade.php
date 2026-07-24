<x-guest-layout>
    @section('title', 'Login ' . ($role == 'orang_tua' ? 'Orang Tua' : ucfirst($role)))
    {{-- WRAPPER UTAMA --}}
    <div class="flex flex-col lg:flex-row h-screen w-full overflow-hidden bg-white">
        
        {{-- SISI KIRI: BACKGROUND IMAGE DENGAN GRADIENT & ILUSTRASI --}}
        <div class="hidden lg:flex lg:w-1/2 h-full relative flex-col justify-center items-center text-white p-8 lg:p-12 overflow-hidden">
            
            {{-- Layer 1: Gambar Background Asli --}}
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/aliman_bg.jpeg') }}" alt="SDIT Al-Iman Background" class="w-full h-full object-cover">
            </div>

            {{-- Layer 2: Overlay Gradasi Transparan --}}
            <div class="absolute inset-0 z-10 bg-gradient-to-b from-[#E9B159]/80 via-[#8E93B0]/70 to-[#436EB8]/80"></div>

            {{-- Layer 3: Konten Teks & Ilustrasi (z-20 agar di atas overlay) --}}
            <div class="relative z-20 max-w-md text-center flex flex-col items-center justify-center h-full">
                
                {{-- Judul Role --}}
                <h2 class="text-3xl font-extrabold mb-6 leading-tight drop-shadow-lg">
                    Role yang dipilih adalah <br> 
                    <span class="text-yellow-300 font-black text-4xl">
                        {{ ($role == 'orang_tua' || $role == 'orang_tua') ? 'Orang Tua' : ucfirst($role) }}
                    </span>
                </h2>

                {{-- Ilustrasi 3D di Tengah --}}
                <img src="{{ asset('images/login.png') }}" alt="Illustration" class="max-w-full max-h-[35vh] object-contain mb-8 drop-shadow-2xl">
                
                {{-- Teks Instruksi --}}
                <p class="text-white font-bold text-base leading-relaxed drop-shadow-md bg-black/10 p-4 rounded-2xl backdrop-blur-sm border border-white/10">
                    Silakan masukan 
                    <span class="text-yellow-300 font-black text">
                    @if($role == 'siswa') NISN 
                    @elseif($role == 'guru') nomor telepon 
                    @elseif($role == 'orang_tua' || $role == 'orang_tua') username Orang Tua
                    @else username Admin 
                    @endif 
                    </span>
                    dan 
                    <span class="text-yellow-300 font-black text">
                    kata sandi
                    </span>
                    yang sudah disediakan
                </p>
            </div>
        </div>

        {{-- SISI KANAN: FORM LOGIN --}}
        <div class="w-full lg:w-1/2 h-full flex flex-col justify-center px-8 sm:px-12 md:px-24 lg:px-32 bg-white overflow-y-auto">
            <div class="max-w-md w-full mx-auto py-10 lg:py-0">
                
                {{-- HEADER NAV: Tombol Back & Logo Terintegrasi Manis --}}
                <div class="flex items-center gap-4 mb-8">
                    {{-- Tombol Kembali --}}
                    <a href="{{ route('pilih-role') }}" class="w-10 h-10 flex items-center justify-center border border-gray-200 rounded-full text-gray-500 hover:bg-gray-50 hover:text-[#0052CC] hover:border-[#0052CC]/30 transition-all shadow-sm shrink-0" title="Kembali pilih role">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    
                    {{-- Garis Pemisah Vertikal --}}
                    <div class="h-8 w-px bg-gray-200 shrink-0"></div>
                    
                    {{-- Logo SDIT --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo_sdit.png') }}" class="w-10 h-10 object-contain">
                        <span class="text-[#0052CC] font-extrabold text-sm tracking-[0.2em] uppercase">SDIT AL-IMAN</span>
                    </div>
                </div>

                <h1 class="text-4xl lg:text-5xl font-[900] text-[#0052CC] mb-2 tracking-tight">Selamat Datang!</h1>
                <p class="text-gray-400 mb-8 font-medium text-lg">Masuk untuk memulai sesi Anda</p>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="role" value="{{ $role }}">

                    {{-- INPUT USERNAME --}}
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-5 text-gray-400 group-focus-within:text-[#0052CC] transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        <input type="text" name="username" value="{{ old('username') }}" required autofocus
                            placeholder="@if($role == 'siswa')NISN Siswa @elseif($role == 'guru')Nomor Telepon Guru @elseif($role == 'orang_tua' || $role == 'orang_tua')Username Orang Tua @else Username Admin @endif"
                            class="w-full pl-14 pr-6 py-3.5 border-2 border-gray-100 rounded-2xl focus:ring-0 focus:border-[#0052CC] outline-none transition-all text-gray-700 font-semibold text-base bg-gray-50/50">
                        <x-input-error :messages="$errors->get('username')" class="mt-2" />
                    </div>

                    {{-- INPUT PASSWORD --}}
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-5 text-gray-400 group-focus-within:text-[#0052CC] transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        
                        <input type="password" id="password" name="password" required
                            placeholder="Kata Sandi"
                            class="w-full pl-14 pr-14 py-3.5 border-2 border-gray-100 rounded-2xl focus:ring-0 focus:border-[#0052CC] outline-none transition-all text-gray-700 font-semibold text-base bg-gray-50/50">
                        
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-5 flex items-center text-gray-400 hover:text-[#0052CC]">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-[#0052CC] hover:bg-[#0041a3] text-white font-black text-lg rounded-2xl shadow-[0_8px_15px_rgba(0,82,204,0.3)] transition-colors mt-8">
                        Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Script Simpel untuk Ikon Mata --}}
    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />';
            } else {
                passwordField.type = 'password';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
            }
        }
    </script>
</x-guest-layout>
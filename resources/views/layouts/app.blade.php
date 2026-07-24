<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SDIT Al Iman') }}@hasSection('title') | @yield('title')@endif</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_sdit.png') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        
        <script src="https://unpkg.com/@phosphor-icons/web"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { 
                font-family: 'Inter', sans-serif; 
                background-color: #F8FAFC; 
            }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="antialiased text-slate-900" x-data="{ openLogoutModal: false, sidebarOpen: false, desktopSidebarCollapsed: sessionStorage.getItem('sidebarCollapsed') === 'true' }">
        
        <div class="flex h-screen overflow-hidden bg-[#F8FAFC]">
            
            {{-- Mobile Sidebar Overlay --}}
            <div x-show="sidebarOpen" 
                 x-transition.opacity
                 @click="sidebarOpen = false"
                 class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[90] md:hidden"
                 x-cloak></div>

            {{-- Mobile: Floating Hamburger (selalu tampil, bukan bagian dari header halaman) --}}
            <button @click="sidebarOpen = true"
                    x-show="!sidebarOpen"
                    class="fixed top-4 left-4 z-[80] md:hidden flex items-center justify-center w-10 h-10 bg-[#0052CC] text-white rounded-xl shadow-lg"
                    title="Buka menu"
                    x-cloak>
                <i class="ph-bold ph-list text-xl"></i>
            </button>

            @include('layouts.sidebar')

            <div class="flex-1 flex flex-col min-w-0">
                
                @isset($header)
                    <header class="bg-[#FDFDFF] border-b border-slate-200 shadow-sm shrink-0">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center gap-4">
                            <div class="flex-1 overflow-hidden">
                                <h2 class="font-bold text-xl text-slate-800 leading-tight truncate">
                                    {{ $header }}
                                </h2>
                            </div>
                        </div>
                    </header>
                @endisset

                <main class="flex-1 overflow-y-auto bg-slate-50">
                    <div class="p-6 md:p-10">
                        {{ $slot }}
                    </div>
                </main>
                
            </div>
        </div>

        {{-- ==========================================================
             MODAL LOGOUT
             ========================================================== --}}
        <div x-show="openLogoutModal" 
             @click="openLogoutModal = false"
             class="fixed inset-0 z-[150] flex items-center justify-center bg-black/50 backdrop-blur-sm" 
             x-transition 
             x-cloak>
            
            <div class="bg-white rounded-[40px] p-10 max-w-md w-full mx-4 shadow-2xl text-center" @click.stop>
                <h3 class="text-2xl font-black text-[#E11D48] mb-6 tracking-tight">Apakah kamu yakin untuk keluar?</h3>
                
                <div class="flex justify-center mb-8">
                    <img src="{{ asset('images/logout.png') }}" alt="Logout" class="w-48 h-auto object-contain">
                </div>

                <p class="text-slate-500 font-medium leading-relaxed mb-10 px-4">
                    Keluar dari sistem mengharuskan kamu untuk <span class="italic">login</span> kembali.
                </p>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button" @click="openLogoutModal = false" 
                            class="flex-1 px-8 py-3 border-2 border-[#0052CC] text-[#0052CC] font-bold rounded-2xl hover:bg-slate-50 transition-colors">
                        Batalkan
                    </button>
                    
                    <form action="{{ route('logout') }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" 
                                class="w-full px-8 py-3 bg-[#0052CC] text-white font-bold rounded-2xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition-colors">
                            Ya, keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ==========================================================
             TOAST NOTIFICATION (REDIRECT/SESSION)
             ========================================================== --}}
        @if(session('success'))
            <div x-data="{ show: false, message: '{{ session('success') }}' }" 
                 x-init="() => { setTimeout(() => show = true, 100); setTimeout(() => show = false, 3000); }"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform"
                 x-transition:leave-end="opacity-0 transform translate-x-4"
                 class="fixed bottom-10 left-10 z-[100]"
                 x-cloak>
                
                <div class="bg-emerald-500 flex items-center gap-4 px-6 py-4 rounded-[24px] shadow-2xl shadow-emerald-900/20 text-white min-w-[320px] border border-white/10 backdrop-blur-sm">
                    <div class="bg-white/20 p-2 rounded-xl">
                        <template x-if="message.includes('ditambahkan')">
                            <i class="ph-bold ph-plus-circle text-xl"></i>
                        </template>
                        <template x-if="message.includes('disimpan') || message.includes('diupdate') || message.includes('diperbarui')">
                            <i class="ph-bold ph-check-circle text-xl"></i>
                        </template>
                        <template x-if="message.includes('dihapus')">
                            <i class="ph-bold ph-trash text-xl"></i>
                        </template>
                    </div>

                    <div class="flex-1">
                        <p class="font-black tracking-tight text-[10px] uppercase opacity-70">Notifikasi Sistem</p>
                        <p class="text-sm font-bold leading-tight" x-text="message"></p>
                    </div>

                    <button @click="show = false" class="p-1 hover:bg-white/20 rounded-lg transition-colors">
                        <i class="ph-bold ph-x text-sm"></i>
                    </button>
                </div>
            </div>
        @endif

        {{-- ==========================================================
             KOMPONEN TOAST GLOBAL (AJAX/FETCH)
             ========================================================== --}}
        <div x-data="{ 
                show: false, 
                message: '',
                type: 'success', {{-- success atau error --}}
                showToast(data) {
                    {{-- Perbaikan: Cek apakah data itu objek atau string --}}
                    if (typeof data === 'object') {
                        this.message = data.message;
                        this.type = data.type || 'success';
                    } else {
                        this.message = data;
                        this.type = 'success';
                    }
                    
                    this.show = true;
                    setTimeout(() => { this.show = false }, 3000);
                }
            }"
            @toast-event.window="showToast($event.detail)"
            class="fixed bottom-6 right-6 z-[200]"
            x-cloak>
            
            <div x-show="show" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform translate-y-4"
                {{-- Perbaikan Warna: Berubah sesuai 'type' --}}
                :class="type === 'success' ? 'bg-emerald-500 shadow-emerald-900/20' : 'bg-rose-500 shadow-rose-900/20'"
                class="text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 font-bold border border-white/20 min-w-[280px]">
                
                {{-- Perbaikan Ikon: Berubah sesuai 'type' --}}
                <div class="bg-white/20 p-2 rounded-xl">
                    <i class="ph-bold text-xl" :class="type === 'success' ? 'ph-check-circle' : 'ph-x-circle'"></i>
                </div>

                <div class="flex flex-col">
                    {{-- Perbaikan Label: Berubah sesuai 'type' --}}
                    <span class="text-[10px] opacity-80 uppercase tracking-widest leading-none" x-text="type === 'success' ? 'Berhasil' : 'Gagal'"></span>
                    <span x-text="message" class="text-sm mt-0.5"></span>
                </div>
            </div>
        </div>

    </body>
</html>
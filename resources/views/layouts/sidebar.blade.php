{{-- Container Utama --}}
{{-- FIX: Tambah md:px-3 saat collapsed agar tombol toggle tidak terpotong overflow-hidden --}}
{{-- Dengan p-6 (24px/sisi) + w-24 (96px): inner = 48px → logo(32) + tombol(28) = 60px TIDAK MUAT --}}
{{-- Dengan px-3 (12px/sisi) + w-24 (96px): inner = 72px → logo(32) + tombol(28) = 60px MUAT --}}
<div :class="[
        desktopSidebarCollapsed ? 'md:w-24 md:px-3' : 'md:w-72',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'
     ]"
     class="fixed md:static inset-y-0 left-0 bg-[#0052CC] h-screen p-6 text-white flex flex-col shadow-xl overflow-hidden shrink-0 z-[100] transition-all duration-300 w-72">

    {{-- LOGO SECTION --}}
    <div class="flex items-center justify-between mb-10 px-2 shrink-0">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-8 h-8 shrink-0">
                <img src="{{ asset('images/logo_putih.png') }}" alt="Logo SDIT Al Iman" class="w-full h-full object-contain opacity-95">
            </div>
            <div class="flex flex-col leading-tight overflow-hidden" x-show="!desktopSidebarCollapsed" x-transition.opacity>
                <span class="font-black text-base tracking-tight uppercase truncate">SDIT AL IMAN</span>
                <span class="text-[9px] font-bold text-blue-200/40 tracking-[0.2em] uppercase">Website Tryout</span>
            </div>
        </div>

        {{-- Desktop: Tombol Collapse/Expand — SELALU TERLIHAT, ikon saja yang berubah --}}
        <button @click="desktopSidebarCollapsed = !desktopSidebarCollapsed; sessionStorage.setItem('sidebarCollapsed', desktopSidebarCollapsed)"
                class="hidden md:flex items-center justify-center w-7 h-7 rounded-lg bg-white/10 hover:bg-white/25 transition-colors shrink-0"
                title="Toggle sidebar">
            <i class="ph-bold text-sm" :class="desktopSidebarCollapsed ? 'ph-caret-right' : 'ph-caret-left'"></i>
        </button>

        {{-- Mobile: Tombol Tutup Drawer --}}
        <button @click="sidebarOpen = false"
                class="md:hidden flex items-center justify-center w-7 h-7 rounded-lg bg-white/10 hover:bg-white/25 transition-colors shrink-0"
                title="Tutup menu">
            <i class="ph-bold ph-x text-sm"></i>
        </button>
    </div>

    {{-- PROFILE SECTION (Dinamis dengan Inisial) --}}
    <div class="flex items-center gap-4 mb-8 pb-6 border-b border-white/10 shrink-0"
         :class="desktopSidebarCollapsed ? 'md:justify-center' : ''">
        {{-- Avatar Inisial --}}
        <div class="w-12 h-12 rounded-2xl bg-amber-400 flex items-center justify-center text-white font-black text-xl shadow-inner border border-white/20 shrink-0">
            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>

        <div class="overflow-hidden" x-show="!desktopSidebarCollapsed">
            <p class="font-bold truncate text-sm">
                {{ auth()->user()->name ?? 'User' }}
            </p>

            {{-- Label Role Dinamis --}}
            <p class="text-[10px] opacity-60 uppercase tracking-widest font-black">
                @if(auth()->user()->role === 'orang_tua' && auth()->user()->student)
                    ORANG TUA ({{ auth()->user()->student->name }})
                @else
                    {{ strtoupper(str_replace('_', ' ', auth()->user()->role ?? '')) }}
                @endif
            </p>
        </div>
    </div>

    {{-- NAVIGATION SECTION --}}
    <nav class="space-y-1.5 flex-grow overflow-y-auto pr-1 scrollbar-thin scrollbar-thumb-white/10 scrollbar-track-transparent">

        {{-- ================= ADMIN MENU ================= --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-house-line text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Dashboard Utama</span>
            </a>

            <div class="pt-4 pb-2 px-4" x-show="!desktopSidebarCollapsed">
                <p class="text-[10px] text-blue-200/50 uppercase font-black tracking-widest">Manajemen Data</p>
            </div>

            <a href="{{ route('admin.users.index', ['role' => 'siswa']) }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request('role') == 'siswa' ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-student text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Kelola Data Siswa</span>
            </a>

            <a href="{{ route('admin.users.index', ['role' => 'guru']) }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request('role') == 'guru' ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-chalkboard-teacher text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Kelola Data Guru</span>
            </a>

            <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request('role') == 'admin' ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-user-gear text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Kelola Data Admin</span>
            </a>

            <a href="{{ route('admin.users.index', ['role' => 'orang_tua']) }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ (request('role') == 'orang_tua') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-users-three text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Kelola Data Orang Tua</span>
            </a>
        @endif


        {{-- ================= GURU MENU ================= --}}
        @if(auth()->user()->role === 'guru')
            <a href="{{ route('guru.dashboard') }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request()->routeIs('guru.dashboard') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-house-line text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Dashboard Guru</span>
            </a>

            <a href="{{ route('guru.tryout.index') }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request()->routeIs('guru.tryout.*') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-clipboard-text text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Kelola Tryout</span>
            </a>

            <a href="{{ route('guru.monitoring.index') }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request()->routeIs('guru.monitoring.*') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-chart-line text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Monitoring Siswa</span>
            </a>
        @endif


        {{-- ================= SISWA MENU ================= --}}
        @if(auth()->user()->role === 'siswa')
            <a href="{{ route('siswa.dashboard') }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request()->routeIs('siswa.dashboard') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-house text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Dashboard</span>
            </a>

            <a href="{{ route('siswa.tryout.index') }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request()->routeIs('siswa.tryout.*') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-book-open text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Tryout</span>
            </a>

            <a href="{{ route('siswa.laporan.index') }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 
               {{ request()->routeIs('siswa.laporan.*') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-file-text text-xl pointer-events-none shrink-0"></i>
                <span class="text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Laporan Hasil</span>
            </a>
        @endif

        {{-- ================= ORANG TUA MENU ================= --}}
        @if(auth()->user()->role === 'orang_tua')
            <a href="{{ route('orang_tua.dashboard') }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 group {{ request()->routeIs('orang_tua.dashboard') ? 'bg-white text-[#0052CC] shadow-lg shadow-blue-900/20' : 'text-white/70 hover:bg-white/10 hover:text-white' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-squares-four text-xl pointer-events-none shrink-0"></i>
                <span class="font-bold text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Dashboard</span>
            </a>

            <a href="{{ route('orang_tua.laporan.index') }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-colors duration-100 group {{ request()->routeIs('orang_tua.laporan.*') ? 'bg-white text-[#0052CC] shadow-lg shadow-blue-900/20' : 'text-white/70 hover:bg-white/10 hover:text-white' }}"
               :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
                <i class="ph-bold ph-chart-bar text-xl pointer-events-none shrink-0"></i>
                <span class="font-bold text-sm pointer-events-none" x-show="!desktopSidebarCollapsed">Laporan Hasil</span>
            </a>
        @endif

    </nav>

    {{-- LOGOUT SECTION --}}
    <div class="mt-auto pt-6 border-t border-white/10 shrink-0">
        <button @click="openLogoutModal = true" 
                type="button" 
                class="w-full flex items-center gap-3 px-4 py-3 text-red-100 hover:text-white hover:bg-red-500 rounded-2xl transition-all group font-bold"
                :class="desktopSidebarCollapsed ? 'md:justify-center md:px-2' : ''">
            <i class="ph-bold ph-sign-out text-xl shrink-0"></i>
            <span class="text-sm" x-show="!desktopSidebarCollapsed">Keluar Sistem</span>
        </button>
    </div>

</div>
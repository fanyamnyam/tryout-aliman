{{-- Container Utama --}}
<div class="w-72 bg-[#0052CC] h-screen p-6 text-white flex flex-col shadow-xl overflow-hidden shrink-0 relative z-50">

    {{-- LOGO SECTION --}}
    <div class="flex items-center gap-3 mb-10 px-2 shrink-0">
        <div class="w-8 h-8 shrink-0"> 
            <img src="{{ asset('images/logo_putih.png') }}" alt="Logo SDIT Al Iman" class="w-full h-full object-contain opacity-95">
        </div>
        <div class="flex flex-col leading-tight">
            <span class="font-black text-base tracking-tight uppercase">SDIT AL IMAN</span>
            <span class="text-[9px] font-bold text-blue-200/40 tracking-[0.2em] uppercase">Website Tryout</span>
        </div>
    </div>

    {{-- PROFILE SECTION (Dinamis dengan Inisial) --}}
    <div class="flex items-center gap-4 mb-8 pb-6 border-b border-white/10 shrink-0">
        {{-- Avatar Inisial --}}
        <div class="w-12 h-12 rounded-2xl bg-amber-400 flex items-center justify-center text-white font-black text-xl shadow-inner border border-white/20 shrink-0">
            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>

        <div class="overflow-hidden">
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
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-house-line text-xl"></i>
                <span class="text-sm">Dashboard Utama</span>
            </a>

            <div class="pt-4 pb-2 px-4">
                <p class="text-[10px] text-blue-200/50 uppercase font-black tracking-widest">Manajemen Data</p>
            </div>

            <a href="{{ route('admin.users.index', ['role' => 'siswa']) }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request('role') == 'siswa' ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-student text-xl"></i>
                <span class="text-sm">Kelola Data Siswa</span>
            </a>

            <a href="{{ route('admin.users.index', ['role' => 'guru']) }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request('role') == 'guru' ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-chalkboard-teacher text-xl"></i>
                <span class="text-sm">Kelola Data Guru</span>
            </a>

            <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request('role') == 'admin' ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-user-gear text-xl"></i>
                <span class="text-sm">Kelola Data Admin</span>
            </a>

            <a href="{{ route('admin.users.index', ['role' => 'orang_tua']) }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ (request('role') == 'orang_tua' || request('role') == 'orang_tua') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-users-three text-xl"></i>
                <span class="text-sm">Kelola Data Orang Tua</span>
            </a>
        @endif


        {{-- ================= GURU MENU ================= --}}
        @if(auth()->user()->role === 'guru')
            <a href="{{ route('guru.dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request()->routeIs('guru.dashboard') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-house-line text-xl"></i>
                <span class="text-sm">Dashboard Guru</span>
            </a>

            <a href="{{ route('guru.tryout.index') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request()->routeIs('guru.tryout.*') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-clipboard-text text-xl"></i>
                <span class="text-sm">Kelola Tryout</span>
            </a>

            <a href="{{ route('guru.monitoring.index') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request()->routeIs('guru.monitoring.*') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-chart-line text-xl"></i>
                <span class="text-sm">Monitoring Siswa</span>
            </a>
        @endif


        {{-- ================= SISWA MENU ================= --}}
        @if(auth()->user()->role === 'siswa')
            <a href="{{ route('siswa.dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request()->routeIs('siswa.dashboard') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-house text-xl"></i>
                <span class="text-sm">Dashboard</span>
            </a>

            <a href="{{ route('siswa.tryout.index') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request()->routeIs('siswa.tryout.*') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-book-open text-xl"></i>
                <span class="text-sm">Tryout</span>
            </a>

            <a href="{{ route('siswa.laporan.index') }}" 
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 
               {{ request()->routeIs('siswa.laporan.*') ? 'bg-white text-[#0052CC] font-bold shadow-lg' : 'hover:bg-white/10 text-blue-100' }}">
                <i class="ph-bold ph-file-text text-xl"></i>
                <span class="text-sm">Laporan Hasil</span>
            </a>
        @endif

        {{-- MENU NAVIGASI orang_tua --}}
        @if(auth()->user()->role === 'orang_tua')
        <div class="mt-8 space-y-2 px-4">

            {{-- Menu Dashboard --}}
            <a href="{{ route('orang_tua.dashboard') }}" 
            class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('orang_tua.dashboard') ? 'bg-white text-[#0052CC] shadow-lg shadow-blue-900/20' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                <i class="ph-bold ph-squares-four text-xl"></i>
                <span class="font-bold text-sm">Dashboard</span>
            </a>

            {{-- Menu Laporan Hasil --}}
            <a href="{{ route('orang_tua.laporan.index') }}" 
            class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('orang_tua.laporan.*') ? 'bg-white text-[#0052CC] shadow-lg shadow-blue-900/20' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                <i class="ph-bold ph-chart-bar text-xl"></i>
                <span class="font-bold text-sm">Laporan Hasil</span>
            </a>
        </div>
        @endif

    </nav>

    {{-- LOGOUT SECTION --}}
    <div class="mt-auto pt-6 border-t border-white/10 shrink-0">
        <button @click="openLogoutModal = true" 
                type="button" 
                class="w-full flex items-center gap-3 px-4 py-3 text-red-100 hover:text-white hover:bg-red-500 rounded-2xl transition-all group font-bold">
            <i class="ph-bold ph-sign-out text-xl"></i>
            <span class="text-sm">Keluar Sistem</span>
        </button>
    </div>

</div>
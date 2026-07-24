<x-app-layout>
    @section('title', 'Dashboard Siswa')
    {{-- Container utama dengan padding seimbang --}}
    <div class="p-10 bg-slate-50/30 min-h-screen">
        
        {{-- Header --}}
        <div class="mb-10">
            <h1 class="text-3xl font-[900] text-[#0052CC] tracking-tight">
                Statistik <span class="italic">Tryout</span> Kamu
            </h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">
                Data ini menunjukkan rangkuman perjalanan tryout kamu sejauh ini.
            </p>
        </div>

        {{-- 🔥 PESAN EVALUASI GURU (VERSI COMPACT) --}}
        @if(auth()->user()->overall_comment)
            <div class="mb-8 bg-gradient-to-r from-amber-50 to-amber-50/30 border border-amber-100 rounded-[24px] p-5 flex items-center gap-5 shadow-sm relative overflow-hidden group">
                {{-- Hiasan Ikon Halus --}}
                <i class="ph-fill ph-star absolute -right-3 -bottom-3 text-6xl text-amber-200/30 rotate-12 transition-transform duration-700 group-hover:rotate-0"></i>

                {{-- Ikon --}}
                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-sm shrink-0 border border-amber-100/50">
                    <i class="ph-fill ph-chat-centered-text text-xl text-amber-500"></i>
                </div>

                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-[9px] font-black text-amber-800 uppercase tracking-widest">Catatan Wali Kelas</span>
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                    </div>
                    <p class="text-sm font-semibold text-slate-700 leading-snug italic">
                        "{{ auth()->user()->overall_comment }}"
                    </p>
                </div>
            </div>
        @endif

        {{-- GRID STATISTIK: Gap standar 8 agar tidak terlihat sesak --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">

            {{-- PERINGKAT --}}
            <div class="bg-white p-8 rounded-[36px] border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl hover:scale-[1.01] transition-all duration-500">
                <div class="w-24 h-24 flex items-center justify-center">
                    <img src="{{ asset('images/peringkat.png') }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform">
                </div>
                <div class="text-right">
                    <h3 class="text-[#0052CC] font-bold text-[11px] uppercase tracking-widest mb-2">Peringkat</h3>
                    <div class="flex items-baseline justify-end">
                        <span class="text-5xl font-black text-slate-800 tracking-tighter">#{{ $rank ?? 2 }}</span>
                        <span class="text-slate-400 font-bold text-lg ml-1">/{{ $totalStudents ?? 78 }}</span>
                    </div>
                </div>
            </div>

            {{-- SKOR TERTINGGI --}}
            <div class="bg-white p-8 rounded-[36px] border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl hover:scale-[1.01] transition-all duration-500">
                <div class="w-24 h-24 flex items-center justify-center">
                    <img src="{{ asset('images/highest.png') }}" class="w-full h-full object-contain group-hover:rotate-12 transition-transform">
                </div>
                <div class="text-right">
                    <h3 class="text-[#0052CC] font-bold text-[11px] uppercase tracking-widest mb-2">Skor Tertinggi</h3>
                    <span class="text-5xl font-black text-slate-800 tracking-tighter">{{ $maxScore ?? 96 }}</span>
                </div>
            </div>

            {{-- RATA-RATA --}}
            <div class="bg-white p-8 rounded-[36px] border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl hover:scale-[1.01] transition-all duration-500">
                <div class="w-24 h-24 flex items-center justify-center">
                    <img src="{{ asset('images/ratarata.png') }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform">
                </div>
                <div class="text-right">
                    <h3 class="text-[#0052CC] font-bold text-[11px] uppercase tracking-widest mb-2">Rata-Rata <span class="italic">Tryout</span></h3>
                    <span class="text-5xl font-black text-slate-800 tracking-tighter">{{ $avgScore ?? 92.5 }}</span>
                </div>
            </div>

            {{-- TRYOUT DIKERJAKAN --}}
            <div class="bg-white p-8 rounded-[36px] border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl hover:scale-[1.01] transition-all duration-500">
                <div class="w-24 h-24 flex items-center justify-center">
                    <img src="{{ asset('images/finished.png') }}" class="w-full h-full object-contain group-hover:-translate-y-2 transition-transform">
                </div>
                <div class="text-right">
                    <h3 class="text-[#0052CC] font-bold text-[11px] uppercase tracking-widest mb-2"><span class="italic">Tryout</span> Dikerjakan</h3>
                    <span class="text-5xl font-black text-slate-800 tracking-tighter">{{ $finishedCount ?? 3 }}</span>
                </div>
            </div>
        </div>
        
    </div>
    
</x-app-layout>
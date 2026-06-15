<x-app-layout>
    {{-- Inisialisasi default tab. Bisa menangkap session agar kalau di-redirect dari exam langsung masuk ke histori --}}
    <div class="px-10 pt-6 pb-10 bg-slate-50/30 min-h-screen" x-data="{ tab: '{{ session('active_tab', 'tersedia') }}' }">
        
        {{-- HEADER --}}
        <div class="mb-6">
            <h1 class="text-2xl font-[900] text-[#0052CC] tracking-tight">Daftar Tryout</h1>
            <p class="text-[11px] text-slate-500 mt-1 font-medium">Silakan kerjakan tryout yang tersedia sesuai jadwal.</p>
        </div>

        {{-- TAB NAVIGATION (Underline Style Fixed & Scrollbar Safe) --}}
        <div class="mb-8 border-b border-slate-200">
            <div class="flex items-center gap-8 px-2 overflow-x-auto no-scrollbar -mb-[1px]">
                
                {{-- Tab Tersedia --}}
                <button @click="tab = 'tersedia'" 
                        class="pb-4 px-1 flex items-center gap-2.5 transition-all duration-300 outline-none border-b-2 whitespace-nowrap"
                        :class="tab === 'tersedia' ? 'text-[#0052CC] border-[#0052CC]' : 'text-slate-400 border-transparent hover:text-slate-600'">
                    <span class="font-bold text-sm">Tryout Tersedia</span>
                    
                    {{-- Badge Count --}}
                    <span class="flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md text-[10px] font-black transition-colors"
                          :class="tab === 'tersedia' ? 'bg-[#0052CC] text-white' : 'bg-slate-100 text-slate-400'">
                        {{ $tryoutTersedia->count() }}
                    </span>
                </button>

                {{-- Tab Mendatang --}}
                <button @click="tab = 'mendatang'" 
                        class="pb-4 px-1 flex items-center gap-2.5 transition-all duration-300 outline-none border-b-2 whitespace-nowrap"
                        :class="tab === 'mendatang' ? 'text-[#0052CC] border-[#0052CC]' : 'text-slate-400 border-transparent hover:text-slate-600'">
                    <span class="font-bold text-sm">Tryout Mendatang</span>
                    
                    <span class="flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md text-[10px] font-black transition-colors"
                          :class="tab === 'mendatang' ? 'bg-[#0052CC] text-white' : 'bg-slate-100 text-slate-400'">
                        {{ $tryoutMendatang->count() }}
                    </span>
                </button>

                {{-- Tab Histori --}}
                <button @click="tab = 'histori'" 
                        class="pb-4 px-1 flex items-center gap-2.5 transition-all duration-300 outline-none border-b-2 whitespace-nowrap"
                        :class="tab === 'histori' ? 'text-[#0052CC] border-[#0052CC]' : 'text-slate-400 border-transparent hover:text-slate-600'">
                    <span class="font-bold text-sm">Histori Tryout</span>
                    
                    <span class="flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md text-[10px] font-black transition-colors"
                          :class="tab === 'histori' ? 'bg-[#0052CC] text-white' : 'bg-slate-100 text-slate-400'">
                        {{ isset($tryoutHistori) ? $tryoutHistori->count() : 0 }}
                    </span>
                </button>
            </div>
        </div>

        {{-- CONTENT: TRYOUT TERSEDIA --}}
        <div x-show="tab === 'tersedia'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2">
            @if($tryoutTersedia->isEmpty())
                <div class="bg-white rounded-[32px] p-12 text-center border border-dashed border-slate-200">
                    <img src="{{ asset('images/emptydata.png') }}" class="w-32 mx-auto mb-4 opacity-50">
                    <p class="text-slate-400 font-medium text-xs">Belum ada tryout yang bisa dikerjakan saat ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tryoutTersedia as $t)
                        <div class="bg-white rounded-[32px] p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:scale-[1.01] transition-all group flex flex-col">
                            <div class="flex justify-between items-start mb-4">
                                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-bold rounded-full uppercase">{{ $t->subject }}</span>
                                <span class="text-slate-300 font-bold text-[10px]">{{ $t->code }}</span>
                            </div>
                            <h3 class="font-black text-slate-800 mb-4 leading-tight text-lg flex-1">{{ $t->title }}</h3>
                            
                            <div class="space-y-2.5 mb-6">
                                <div class="flex items-center gap-2.5 text-xs text-slate-500 font-medium">
                                    <div class="w-6 h-6 rounded-lg bg-blue-50 flex items-center justify-center text-[#0052CC]"><i class="ph-bold ph-calendar"></i></div>
                                    {{ \Carbon\Carbon::parse($t->schedule)->translatedFormat('d F Y') }}
                                </div>
                                <div class="flex items-center gap-2.5 text-xs text-slate-500 font-medium">
                                    <div class="w-6 h-6 rounded-lg bg-blue-50 flex items-center justify-center text-[#0052CC]"><i class="ph-bold ph-clock"></i></div>
                                    {{ \Carbon\Carbon::parse($t->schedule)->format('H:i') }} WIB
                                </div>
                                <div class="flex items-center gap-2.5 text-xs text-slate-500 font-medium">
                                    <div class="w-6 h-6 rounded-lg bg-blue-50 flex items-center justify-center text-[#0052CC]"><i class="ph-bold ph-hourglass"></i></div>
                                    {{ $t->duration }} Menit
                                </div>
                            </div>
                            <a href="{{ route('siswa.tryout.start', $t->id) }}" 
                               class="block w-full text-center py-3.5 bg-[#0052CC] text-white rounded-2xl font-bold text-xs shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95">
                                Mulai Kerjakan
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- CONTENT: TRYOUT MENDATANG --}}
        <div x-show="tab === 'mendatang'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2">
            @if($tryoutMendatang->isEmpty())
                <div class="bg-white rounded-[32px] p-12 text-center border border-dashed border-slate-200">
                    <img src="{{ asset('images/emptydata.png') }}" class="w-32 mx-auto mb-4 opacity-50">
                    <p class="text-slate-400 font-medium text-xs">Jadwal tryout mendatang belum tersedia.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tryoutMendatang as $t)
                        <div class="bg-white rounded-[32px] p-6 border border-slate-100 shadow-sm opacity-80 group flex flex-col">
                             <div class="flex justify-between items-start mb-4">
                                <span class="px-3 py-1 bg-blue-50 text-[#0052CC] text-[10px] font-bold rounded-full uppercase">{{ $t->subject }}</span>
                                <span class="text-slate-300 font-bold text-[10px]">{{ $t->code }}</span>
                            </div>
                            <h3 class="font-black text-slate-800 mb-4 leading-tight text-lg flex-1">{{ $t->title }}</h3>
                            <div class="space-y-2.5 mb-6">
                                <div class="flex items-center gap-2.5 text-xs text-slate-400 font-medium">
                                    <div class="w-6 h-6 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400"><i class="ph-bold ph-calendar"></i></div>
                                    {{ \Carbon\Carbon::parse($t->schedule)->translatedFormat('d F Y') }}
                                </div>
                                <div class="flex items-center gap-2.5 text-xs text-slate-400 font-medium">
                                    <div class="w-6 h-6 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400"><i class="ph-bold ph-clock"></i></div>
                                    {{ \Carbon\Carbon::parse($t->schedule)->format('H:i') }} WIB
                                </div>
                            </div>
                            <button disabled class="w-full py-3.5 bg-slate-100 text-slate-400 rounded-2xl font-bold text-xs cursor-not-allowed">
                                Belum Tersedia
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- 🔥 CONTENT BARU: HISTORI TRYOUT --}}
        <div x-show="tab === 'histori'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2">
            @if(!isset($tryoutHistori) || $tryoutHistori->isEmpty())
                <div class="bg-white rounded-[32px] p-12 text-center border border-dashed border-slate-200">
                    <img src="{{ asset('images/emptydata.png') }}" class="w-32 mx-auto mb-4 opacity-50">
                    <p class="text-slate-400 font-medium text-xs">Kamu belum memiliki histori pengerjaan tryout.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tryoutHistori as $t)
                        @php
                            $endTime = \Carbon\Carbon::parse($t->schedule)->addMinutes($t->duration);
                            $isTimeUp = now()->greaterThanOrEqualTo($endTime);
                        @endphp
                        
                        <div class="bg-white rounded-[32px] p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col">
                            <div class="flex justify-between items-start mb-4">
                                <span class="px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-bold rounded-full uppercase border border-slate-200 shadow-sm">Selesai</span>
                                <span class="text-slate-300 font-bold text-[10px]">{{ $t->code }}</span>
                            </div>
                            
                            <h3 class="font-black text-slate-800 mb-2 leading-tight text-lg">{{ $t->title }}</h3>
                            <p class="text-[10px] font-bold text-[#0052CC] uppercase tracking-widest mb-6">{{ $t->subject }}</p>
                            
                            <div class="space-y-2.5 mb-6 flex-1">
                                <div class="flex items-center gap-2.5 text-xs text-slate-500 font-medium">
                                    <div class="w-6 h-6 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-500"><i class="ph-bold ph-check-circle"></i></div>
                                    Dikumpulkan pada: <br> 
                                    {{-- Nanti ganti $t->pivot->created_at dengan tanggal submission aktual dari database jika pakai relasi pivot --}}
                                    <span class="font-bold text-slate-700">Hari ini</span>
                                </div>
                            </div>
                            
                            {{-- Aksi Histori Sesuai Logika Waktu Global --}}
                            <div class="border-t border-slate-100 pt-5 mt-auto">
                                @if(!$isTimeUp)
                                    <div class="w-full py-3.5 bg-slate-50 text-slate-400 rounded-2xl font-bold text-xs text-center border border-slate-200 flex items-center justify-center gap-2 cursor-not-allowed">
                                        <i class="ph-bold ph-hourglass-high animate-pulse"></i>
                                        Menunggu Waktu Selesai
                                    </div>
                                    <p class="text-[9px] text-slate-400 text-center mt-2 leading-relaxed px-2">
                                        Hasil dapat dilihat setelah ujian ditutup serentak pada <span class="font-bold">{{ $endTime->format('H:i') }} WIB</span>.
                                    </p>
                                @else
                                    <a href="{{ route('siswa.tryout.result', $t->id) }}" 
                                    class="w-full py-3.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white border border-emerald-200 rounded-2xl font-bold text-xs shadow-sm hover:shadow-lg hover:shadow-emerald-200 transition-all active:scale-95 flex items-center justify-center gap-2">
                                        <i class="ph-bold ph-chart-bar text-base"></i>
                                        Lihat Hasil & Pembahasan
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
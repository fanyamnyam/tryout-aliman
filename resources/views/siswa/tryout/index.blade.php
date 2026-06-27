<x-app-layout>
    {{-- Inisialisasi default tab --}}
    <div class="px-10 pt-6 pb-10 bg-slate-50/30 min-h-screen" 
         x-data="{ 
            tab: '{{ session('active_tab', 'tersedia') }}',
            showLockModal: false 
         }">
        
        {{-- HEADER --}}
        <div class="mb-6">
            <h1 class="text-2xl font-[900] text-[#0052CC] tracking-tight">Daftar Tryout</h1>
            <p class="text-[11px] text-slate-500 mt-1 font-medium">Silakan kerjakan tryout yang tersedia sesuai jadwal.</p>
        </div>

        {{-- TAB NAVIGATION --}}
        <div class="mb-8 border-b border-slate-200">
            <div class="flex items-center gap-8 px-2 overflow-x-auto no-scrollbar -mb-[1px]">
                
                {{-- Tab Tersedia --}}
                <button @click="tab = 'tersedia'" 
                        class="pb-4 px-1 flex items-center gap-2.5 transition-all duration-300 outline-none border-b-2 whitespace-nowrap"
                        :class="tab === 'tersedia' ? 'text-[#0052CC] border-[#0052CC]' : 'text-slate-400 border-transparent hover:text-slate-600'">
                    <span class="font-bold text-sm">Tryout Tersedia</span>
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
        <div x-show="tab === 'tersedia'" x-transition:enter="transition ease-out duration-300">
            @if($tryoutTersedia->isEmpty())
                <div class="bg-white rounded-[32px] p-12 text-center border border-dashed border-slate-200">
                    <p class="text-slate-400 font-medium text-xs">Belum ada tryout yang bisa dikerjakan saat ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tryoutTersedia as $t)
                        {{-- KARTU STYLE BARU --}}
                        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 group">
                            <div class="flex justify-between items-start mb-4">
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-bold uppercase tracking-wider">
                                    Tersedia
                                </span>
                                <span class="text-[10px] font-bold text-slate-400">
                                    {{ $t->duration }} Menit
                                </span>
                            </div>
                            
                            <h3 class="text-lg font-black text-slate-800 mb-6 leading-tight group-hover:text-[#0052CC] transition-colors">
                                {{ $t->title }}
                            </h3>

                            <a href="{{ route('siswa.tryout.start', $t->id) }}" 
                            class="block w-full py-3.5 bg-[#0052CC] text-white rounded-2xl font-bold text-xs text-center shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95">
                                Mulai Kerjakan
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- CONTENT: TRYOUT MENDATANG --}}
        <div x-show="tab === 'mendatang'" style="display: none;" x-transition:enter="transition ease-out duration-300">
            @if($tryoutMendatang->isEmpty())
                <div class="bg-white rounded-[32px] p-12 text-center border border-dashed border-slate-200">
                    <img src="{{ asset('images/emptydata.png') }}" class="w-32 mx-auto mb-4 opacity-50">
                    <p class="text-slate-400 font-medium text-xs">Jadwal tryout mendatang belum tersedia.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tryoutMendatang as $t)
                        <div class="bg-white rounded-[32px] p-6 border border-slate-100 shadow-sm opacity-80 flex flex-col">
                            <h3 class="font-black text-slate-800 mb-4 text-lg">{{ $t->title }}</h3>
                            <button disabled class="w-full py-3.5 bg-slate-100 text-slate-400 rounded-2xl font-bold text-xs cursor-not-allowed">Belum Tersedia</button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- CONTENT: HISTORI TRYOUT --}}
        <div x-show="tab === 'histori'" style="display: none;" x-transition:enter="transition ease-out duration-300">
            @if(!isset($tryoutHistori) || $tryoutHistori->isEmpty())
                <div class="bg-white rounded-[32px] p-12 text-center border border-dashed border-slate-200">
                    <img src="{{ asset('images/emptydata.png') }}" class="w-32 mx-auto mb-4 opacity-50">
                    <p class="text-slate-400 font-medium text-xs">Kamu belum memiliki histori pengerjaan tryout.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tryoutHistori as $h)
                        @php 
                            $endTime = \Carbon\Carbon::parse($h->tryout->schedule)->addMinutes($h->tryout->duration);
                            $isTimeUp = now()->greaterThanOrEqualTo($endTime);
                        @endphp
                        <div class="bg-white rounded-[32px] p-6 border border-slate-100 shadow-sm flex flex-col">
                            <h3 class="font-black text-slate-800 mb-2 leading-tight text-lg">{{ $h->tryout->title }}</h3>
                            <p class="text-[10px] font-bold text-[#0052CC] uppercase mb-6">{{ $h->tryout->subject }}</p>
                            
                            <div class="space-y-2.5 mb-6 flex-1">
                                <div class="text-[10px] font-bold text-slate-400 uppercase">
                                    Dikumpulkan pada: {{ $h->updated_at->translatedFormat('d M Y') }}
                                </div>
                                <span class="inline-block px-3 py-1 rounded-lg font-black text-xs {{ $h->score >= 70 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">Skor: {{ $h->score }}</span>
                            </div>

                            @if($isTimeUp)
                                <a href="{{ route('siswa.tryout.result', $h->tryout_id) }}" class="w-full py-3.5 bg-emerald-50 text-emerald-600 rounded-2xl font-bold text-xs text-center border border-emerald-200 hover:bg-emerald-500 hover:text-white transition-all">Lihat Hasil & Pembahasan</a>
                            @else
                                <button @click="showLockModal = true" class="w-full py-3.5 bg-slate-50 text-slate-500 rounded-2xl font-bold text-xs border border-slate-200">Pembahasan Belum Tersedia</button>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- MODAL LOCK --}}
        <div x-show="showLockModal" x-cloak class="fixed inset-0 z-[200] flex items-center justify-center p-6" x-transition>
            <div @click.away="showLockModal = false" class="bg-white rounded-[24px] p-8 max-w-sm w-full shadow-2xl text-center border border-slate-100">
                <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-4"><i class="ph-fill ph-lock text-3xl"></i></div>
                <h3 class="font-black text-slate-800 text-lg mb-2">Ujian Belum Selesai</h3>
                <p class="text-sm text-slate-500 mb-6">Hasil dan pembahasan akan otomatis tersedia setelah ujian ditutup.</p>
                <button @click="showLockModal = false" class="w-full bg-slate-800 text-white font-bold py-3 rounded-xl">Mengerti</button>
            </div>
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm -z-10" @click="showLockModal = false"></div>
        </div>
    </div>
</div>
</x-app-layout>
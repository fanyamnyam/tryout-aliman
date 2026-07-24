<x-app-layout>
    @section('title', 'Daftar Tryout')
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
                <button type="button" @click="tab = 'tersedia'" 
                        class="pb-4 px-1 flex items-center gap-2.5 transition-all duration-300 outline-none border-b-2 whitespace-nowrap"
                        :class="tab === 'tersedia' ? 'text-[#0052CC] border-[#0052CC]' : 'text-slate-400 border-transparent hover:text-slate-600'">
                    <span class="font-bold text-sm">Tryout Tersedia</span>
                    <span class="flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md text-[10px] font-black transition-colors"
                          :class="tab === 'tersedia' ? 'bg-[#0052CC] text-white' : 'bg-slate-100 text-slate-400'">
                        {{ $tryoutTersedia->count() }}
                    </span>
                </button>

                {{-- Tab Mendatang --}}
                <button type="button" @click="tab = 'mendatang'" 
                        class="pb-4 px-1 flex items-center gap-2.5 transition-all duration-300 outline-none border-b-2 whitespace-nowrap"
                        :class="tab === 'mendatang' ? 'text-[#0052CC] border-[#0052CC]' : 'text-slate-400 border-transparent hover:text-slate-600'">
                    <span class="font-bold text-sm">Tryout Mendatang</span>
                    <span class="flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md text-[10px] font-black transition-colors"
                          :class="tab === 'mendatang' ? 'bg-[#0052CC] text-white' : 'bg-slate-100 text-slate-400'">
                        {{ $tryoutMendatang->count() }}
                    </span>
                </button>

                {{-- Tab Histori --}}
                <button type="button" @click="tab = 'histori'" 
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
        <div x-show="tab === 'tersedia'" x-transition.opacity.duration.150ms>
            @if($tryoutTersedia->isEmpty())
                <div class="bg-white rounded-[32px] p-12 text-center border border-dashed border-slate-200">
                    <p class="text-slate-400 font-medium text-xs">Belum ada tryout yang bisa dikerjakan saat ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tryoutTersedia as $t)
                        @php
                            \Carbon\Carbon::setLocale('id');
                            $startTime = \Carbon\Carbon::parse($t->schedule);
                            $endTime = $startTime->copy()->addMinutes($t->duration);
                            $subjectImage = match($t->subject) {
                                'Bahasa Indonesia' => 'basing.png',
                                'Matematika', 'MTK' => 'emteka.png',
                                default => 'ipas.png',
                            };
                        @endphp
                        <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-6 relative group hover:shadow-md transition-all h-full flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start mb-2">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">
                                        ID: {{ $t->code ?? 'TO-'.sprintf('%03d', $t->id) }}
                                    </p>
                                    <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg font-black text-[10px] uppercase tracking-wider flex items-center gap-1.5 border border-emerald-100">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> TERSEDIA
                                    </span>
                                </div>

                                <div class="absolute right-6 top-14">
                                    <img src="{{ asset('images/' . $subjectImage) }}" alt="{{ $t->subject }}" class="w-14 h-auto object-contain opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all">
                                </div>

                                <div class="mb-5 min-h-[4rem] pr-16">
                                    <h3 class="font-black text-slate-800 text-lg line-clamp-2 leading-tight mb-1.5 group-hover:text-[#0052CC] transition-colors">
                                        {{ $t->title }}
                                    </h3>
                                    <p class="text-[11px] font-bold text-[#0052CC] uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="ph-fill ph-book-open text-sm"></i> {{ $t->subject }}
                                    </p>
                                </div>

                                <div class="space-y-2 mb-6">
                                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                        <i class="ph-bold ph-calendar-blank text-[#0052CC] text-base"></i>
                                        {{ $startTime->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                        <i class="ph-bold ph-clock text-[#0052CC] text-base"></i>
                                        {{ $startTime->format('H:i') }} - {{ $endTime->format('H:i') }} WIB
                                    </div>
                                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                        <i class="ph-bold ph-hourglass text-[#0052CC] text-base"></i>
                                        {{ $t->duration }} Menit
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-50 mt-auto">
                                <a href="{{ route('siswa.tryout.start', $t->id) }}" 
                                   class="block w-full py-3.5 bg-[#0052CC] text-white rounded-2xl font-bold text-xs text-center shadow-lg shadow-blue-200 hover:bg-blue-700 transition-colors">
                                    Mulai Kerjakan
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- CONTENT: TRYOUT MENDATANG --}}
        <div x-show="tab === 'mendatang'" style="display: none;" x-transition.opacity.duration.150ms>
            @if($tryoutMendatang->isEmpty())
                <div class="bg-white rounded-[32px] p-12 text-center border border-dashed border-slate-200">
                    <img src="{{ asset('images/emptydata.png') }}" class="w-32 mx-auto mb-4 opacity-50">
                    <p class="text-slate-400 font-medium text-xs">Jadwal tryout mendatang belum tersedia.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tryoutMendatang as $t)
                        @php
                            \Carbon\Carbon::setLocale('id');
                            $startTime = \Carbon\Carbon::parse($t->schedule);
                            $endTime = $startTime->copy()->addMinutes($t->duration);
                            $subjectImage = match($t->subject) {
                                'Bahasa Indonesia' => 'basing.png',
                                'Matematika', 'MTK' => 'emteka.png',
                                default => 'ipas.png',
                            };
                        @endphp
                        <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-6 relative group opacity-90 h-full flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start mb-2">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">
                                        ID: {{ $t->code ?? 'TO-'.sprintf('%03d', $t->id) }}
                                    </p>
                                    <span class="bg-blue-50 text-[#0052CC] px-3 py-1 rounded-lg font-black text-[10px] uppercase tracking-wider border border-blue-100">
                                        MENDATANG
                                    </span>
                                </div>

                                <div class="absolute right-6 top-14">
                                    <img src="{{ asset('images/' . $subjectImage) }}" alt="{{ $t->subject }}" class="w-14 h-auto object-contain opacity-70">
                                </div>

                                <div class="mb-5 min-h-[4rem] pr-16">
                                    <h3 class="font-black text-slate-800 text-lg line-clamp-2 leading-tight mb-1.5">
                                        {{ $t->title }}
                                    </h3>
                                    <p class="text-[11px] font-bold text-[#0052CC] uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="ph-fill ph-book-open text-sm"></i> {{ $t->subject }}
                                    </p>
                                </div>

                                <div class="space-y-2 mb-6">
                                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                        <i class="ph-bold ph-calendar-blank text-[#0052CC] text-base"></i>
                                        {{ $startTime->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                        <i class="ph-bold ph-clock text-[#0052CC] text-base"></i>
                                        {{ $startTime->format('H:i') }} - {{ $endTime->format('H:i') }} WIB
                                    </div>
                                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                        <i class="ph-bold ph-hourglass text-[#0052CC] text-base"></i>
                                        {{ $t->duration }} Menit
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-50 mt-auto">
                                <button type="button" disabled class="w-full py-3.5 bg-slate-100 text-slate-400 rounded-2xl font-bold text-xs cursor-not-allowed">
                                    Belum Tersedia
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- CONTENT: HISTORI TRYOUT --}}
        <div x-show="tab === 'histori'" style="display: none;" x-transition.opacity.duration.150ms>
            @if(!isset($tryoutHistori) || $tryoutHistori->isEmpty())
                <div class="bg-white rounded-[32px] p-12 text-center border border-dashed border-slate-200">
                    <img src="{{ asset('images/emptydata.png') }}" class="w-32 mx-auto mb-4 opacity-50">
                    <p class="text-slate-400 font-medium text-xs">Kamu belum memiliki histori pengerjaan tryout.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tryoutHistori as $h)
                        @php 
                            \Carbon\Carbon::setLocale('id');
                            $startTime = \Carbon\Carbon::parse($h->tryout->schedule);
                            $endTime = $startTime->copy()->addMinutes($h->tryout->duration);
                            $isTimeUp = now()->greaterThanOrEqualTo($endTime);
                            $subjectImage = match($h->tryout->subject) {
                                'Bahasa Indonesia' => 'basing.png',
                                'Matematika', 'MTK' => 'emteka.png',
                                default => 'ipas.png',
                            };
                        @endphp
                        <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-6 relative group hover:shadow-md transition-all h-full flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start mb-2">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">
                                        ID: {{ $h->tryout->code ?? 'TO-'.sprintf('%03d', $h->tryout->id) }}
                                    </p>
                                    <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-lg font-black text-[10px] uppercase tracking-wider border border-slate-200">
                                        SELESAI
                                    </span>
                                </div>

                                <div class="absolute right-6 top-14">
                                    <img src="{{ asset('images/' . $subjectImage) }}" alt="{{ $h->tryout->subject }}" class="w-14 h-auto object-contain opacity-80">
                                </div>

                                <div class="mb-5 min-h-[4rem] pr-16">
                                    <h3 class="font-black text-slate-800 text-lg line-clamp-2 leading-tight mb-1.5 group-hover:text-[#0052CC] transition-colors">
                                        {{ $h->tryout->title }}
                                    </h3>
                                    <p class="text-[11px] font-bold text-[#0052CC] uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="ph-fill ph-book-open text-sm"></i> {{ $h->tryout->subject }}
                                    </p>
                                </div>

                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                        <i class="ph-bold ph-calendar-blank text-[#0052CC] text-base"></i>
                                        {{ $startTime->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                        <i class="ph-bold ph-clock text-[#0052CC] text-base"></i>
                                        {{ $startTime->format('H:i') }} - {{ $endTime->format('H:i') }} WIB
                                    </div>
                                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                                        <i class="ph-bold ph-hourglass text-[#0052CC] text-base"></i>
                                        {{ $h->tryout->duration }} Menit
                                    </div>
                                </div>

                                <div class="mb-4 flex items-center gap-2">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">Skor:</span>
                                    <span class="inline-block px-3 py-0.5 rounded-lg font-black text-xs {{ $h->score >= 70 ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-amber-50 text-amber-600 border border-amber-100' }}">
                                        {{ $h->score }} / 100
                                    </span>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-50 mt-auto">
                                @if($isTimeUp)
                                    <a href="{{ route('siswa.tryout.result', $h->tryout_id) }}" 
                                       class="block w-full py-3.5 bg-emerald-50 text-emerald-600 rounded-2xl font-bold text-xs text-center border border-emerald-200 hover:bg-emerald-500 hover:text-white transition-all">
                                        Lihat Hasil & Pembahasan
                                    </a>
                                @else
                                    <button @click="showLockModal = true" 
                                            class="w-full py-3.5 bg-slate-50 text-slate-500 rounded-2xl font-bold text-xs border border-slate-200">
                                        Pembahasan Belum Tersedia
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- MODAL LOCK --}}
        <div x-show="showLockModal" @click="showLockModal = false" x-cloak class="fixed inset-0 z-[200] flex items-center justify-center p-6" x-transition>
            <div @click.stop class="bg-white rounded-[24px] p-8 max-w-sm w-full shadow-2xl text-center border border-slate-100">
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
@php
    \Carbon\Carbon::setLocale('id');
    $startTime = \Carbon\Carbon::parse($tryout->schedule);
    $endTime = $startTime->copy()->addMinutes($tryout->duration);
    $isPublished = $tryout->status === 'published';
    
    // Tryout terkunci jika sudah dipublish DAN waktunya sudah berjalan atau lewat
    $isLocked = $isPublished && now()->greaterThanOrEqualTo($startTime);
    // Cek spesifik apakah sudah benar-benar selesai
    $isFinished = $isPublished && now()->greaterThan($endTime);
@endphp

<x-app-layout>
    @section('title', 'Preview Soal')
{{-- Inisialisasi x-data untuk Modal Publish --}}
<div x-data="{ openPublishModal: false }" class="bg-slate-50/50 pb-24">
    <div class="max-w-5xl ml-10 py-10 px-6">

        {{-- HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
            <div class="flex items-start gap-4">
                <a href="{{ route('guru.tryout.index') }}" class="w-10 h-10 flex items-center justify-center border border-slate-200 rounded-full text-slate-600 hover:bg-white hover:shadow-md transition-all shrink-0 bg-white">
                    <i class="ph-bold ph-arrow-left text-lg"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-black text-[#0052CC]">
                        {{ $isFinished ? 'Arsip Soal Tryout' : ($isLocked ? 'Preview Tryout Berjalan' : 'Preview Soal') }}
                    </h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1 uppercase tracking-widest">
                        ID: {{ $tryout->code ?? 'TO-'.$tryout->id }} • {{ $tryout->subject }}
                    </p>
                </div>
            </div>

            {{-- Tombol Unduh (Muncul jika tryout sudah berjalan atau selesai) --}}
            @if($isLocked)
                <a href="{{ route('guru.tryout.download', $tryout->id) }}" 
                @click="$dispatch('toast-event', 'Soal tryout berhasil diunduh')"
                class="inline-flex items-center justify-center gap-2 bg-emerald-500 text-white hover:bg-emerald-600 px-6 py-2.5 rounded-xl font-bold text-sm transition-colors shadow-lg shadow-emerald-200">
                    <i class="ph-bold ph-download-simple text-lg"></i>
                    Unduh PDF
                </a>
            @endif
        </div>

        {{-- STEPPER: Hanya muncul jika tryout BELUM terkunci (Masih Draft / Menunggu Waktu) --}}
        @if(!$isLocked)
            <div class="flex items-center mb-10 text-xs font-medium px-2">
                {{-- Step 1 --}}
                <a href="{{ route('guru.tryout.edit', $tryout->id) }}" class="flex items-center gap-2 text-[#0052CC] hover:opacity-80 transition-opacity">
                    <div class="w-8 h-8 bg-[#0052CC] text-white rounded-full flex items-center justify-center font-bold shadow-sm">1</div>
                    <span>Informasi</span>
                </a>
                <div class="flex-1 h-px bg-[#0052CC]/30 mx-4"></div>
                
                {{-- Step 2 --}}
                <a href="{{ route('guru.tryout.questions', $tryout->id) }}" class="flex items-center gap-2 text-[#0052CC] hover:opacity-80 transition-opacity">
                    <div class="w-8 h-8 bg-[#0052CC] text-white rounded-full flex items-center justify-center font-bold shadow-sm">2</div>
                    <span>Soal</span>
                </a>
                <div class="flex-1 h-px bg-[#0052CC]/30 mx-4"></div>
                
                {{-- Step 3 (Current) --}}
                <div class="flex items-center gap-2 text-[#0052CC]">
                    <div class="w-8 h-8 bg-[#0052CC] text-white rounded-full flex items-center justify-center font-bold shadow-sm ring-4 ring-blue-100">3</div>
                    <span class="font-bold">Preview</span>
                </div>
                <div class="flex-1 h-px bg-gray-200 mx-4"></div>
                
                {{-- Step 4 --}}
                <div class="flex items-center gap-2 text-slate-300">
                    <div class="w-8 h-8 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center font-bold border border-slate-100">4</div>
                    <span>Publish</span>
                </div>
            </div>
        @else
            {{-- Info Bar Terkunci --}}
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 mb-10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-[#0052CC] shadow-sm">
                        <i class="ph-bold ph-info text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-700">Mode Pratinjau Terkunci</p>
                        <p class="text-[10px] text-slate-500">Soal ini sudah atau sedang dilaksanakan pada {{ $startTime->translatedFormat('d F Y') }} dan tidak dapat diubah lagi.</p>
                    </div>
                </div>
                <span class="bg-[#0052CC]/10 text-[#0052CC] px-3 py-1 rounded-lg font-black text-[10px] uppercase tracking-wider">Read Only</span>
            </div>
        @endif

        {{-- DAFTAR SOAL --}}
        <div class="space-y-6">
            @forelse($questions as $index => $q)
                @php
                    // Normalisasi JSON Options ke Array PHP
                    $opsiArray = is_array($q->options) ? $q->options : json_decode($q->options, true) ?? [];
                    $kunci = is_string($q->correct_answer) ? json_decode($q->correct_answer, true) ?? $q->correct_answer : $q->correct_answer;
                    $tipe = $q->type ?? 'pilihan_ganda';
                @endphp

                <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-8">
                        
                        {{-- BADGE HEADER SOAL --}}
                        <div class="mb-5 flex items-center gap-3">
                            <span class="bg-blue-50 text-[#0052CC] px-3 py-1 rounded-lg font-black text-[10px] uppercase tracking-wider">Soal {{ $index + 1 }}</span>
                            
                            @if($tipe === 'ganda_kompleks')
                                <span class="bg-purple-50 text-purple-600 px-3 py-1 rounded-lg font-bold text-[10px] flex items-center gap-1.5"><i class="ph-bold ph-check-square-offset"></i> Ganda Kompleks</span>
                            @elseif($tipe === 'benar_salah')
                                <span class="bg-amber-50 text-amber-600 px-3 py-1 rounded-lg font-bold text-[10px] flex items-center gap-1.5"><i class="ph-bold ph-scales"></i> Benar / Salah</span>
                            @else
                                <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-lg font-bold text-[10px] flex items-center gap-1.5"><i class="ph-bold ph-radio-button"></i> Pilihan Ganda</span>
                            @endif
                        </div>

                        {{-- PERTANYAAN & GAMBAR SOAL --}}
                        <div class="mb-8">
                            <p class="text-sm font-normal text-slate-800 leading-relaxed mb-4 whitespace-pre-wrap">{!! $q->question !!}</p>
                            @if($q->question_image)
                                <div class="rounded-xl overflow-hidden border border-slate-100 inline-block bg-slate-50">
                                    <img src="{{ asset('storage/' . $q->question_image) }}" class="max-h-64 w-auto object-contain">
                                </div>
                            @endif
                        </div>

                        {{-- 🔥 RENDER JAWABAN BERDASARKAN TIPE SOAL 🔥 --}}
                        <div class="mb-8">
                            
                            {{-- TIPE 1: PILIHAN GANDA BIASA --}}
                            @if($tipe === 'pilihan_ganda')
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach($opsiArray as $key => $opt)
                                    @if(!empty($opt['text']) || !empty($opt['image']))
                                        @php $isCorrect = (is_string($kunci) && strtoupper($kunci) === strtoupper($key)); @endphp
                                        <div class="flex items-start gap-3 p-3.5 rounded-xl border {{ $isCorrect ? 'border-emerald-500 bg-emerald-50/30 shadow-sm' : 'border-slate-100 bg-slate-50/30' }}">
                                            <div class="w-7 h-7 shrink-0 rounded-lg flex items-center justify-center text-xs font-black mt-0.5 {{ $isCorrect ? 'bg-emerald-500 text-white' : 'bg-white text-slate-400 border border-slate-200' }}">
                                                {{ strtoupper($key) }}
                                            </div>
                                            <div class="flex flex-col gap-2 w-full pt-1">
                                                @if(!empty($opt['text']))
                                                    <span class="text-sm {{ $isCorrect ? 'text-emerald-700 font-bold' : 'text-slate-600 font-medium' }}">{{ $opt['text'] }}</span>
                                                @endif
                                                @if(!empty($opt['image']))
                                                    <img src="{{ asset('storage/' . $opt['image']) }}" class="max-h-24 w-auto object-contain rounded-md border border-slate-200 shadow-sm">
                                                @endif
                                            </div>
                                            @if($isCorrect)
                                                <i class="ph-fill ph-check-circle text-emerald-500 text-xl ml-auto shrink-0 mt-0.5"></i>
                                            @endif
                                        </div>
                                    @endif
                                    @endforeach
                                </div>

                            {{-- TIPE 2: GANDA KOMPLEKS --}}
                            @elseif($tipe === 'ganda_kompleks')
                                <div class="space-y-3">
                                    @foreach($opsiArray as $key => $opt)
                                    @if(!empty($opt['text']) || !empty($opt['image']))
                                        @php $isCorrect = (is_array($kunci) && in_array(strtoupper($key), $kunci)); @endphp
                                        <div class="flex items-start gap-3 p-4 rounded-xl border {{ $isCorrect ? 'border-[#0052CC] bg-blue-50/30 shadow-sm' : 'border-slate-200 bg-white' }}">
                                            <div class="mt-0.5 w-5 h-5 rounded border-2 flex items-center justify-center shrink-0 {{ $isCorrect ? 'border-[#0052CC] bg-[#0052CC]' : 'border-slate-300 bg-slate-50' }}">
                                                @if($isCorrect) <i class="ph-bold ph-check text-white text-xs"></i> @endif
                                            </div>
                                            <div class="flex flex-col gap-2 w-full">
                                                @if(!empty($opt['text']))
                                                    <span class="text-sm {{ $isCorrect ? 'text-[#0052CC] font-bold' : 'text-slate-700 font-medium' }}">{{ $opt['text'] }}</span>
                                                @endif
                                                @if(!empty($opt['image']))
                                                    <img src="{{ asset('storage/' . $opt['image']) }}" class="max-h-32 w-auto object-contain rounded-lg border border-slate-200 shadow-sm">
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    @endforeach
                                </div>

                            {{-- TIPE 3: BENAR / SALAH (TABEL) --}}
                            @elseif($tipe === 'benar_salah')
                                <div class="overflow-hidden border border-slate-200 rounded-[16px] shadow-sm">
                                    <table class="w-full text-left border-collapse bg-white">
                                        <thead>
                                            <tr class="bg-slate-50 border-b border-slate-200">
                                                <th class="px-5 py-4 text-sm font-black text-slate-700">Pernyataan</th>
                                                <th class="px-5 py-4 text-sm font-black text-slate-700 text-center w-24 border-l border-slate-200">Benar</th>
                                                <th class="px-5 py-4 text-sm font-black text-slate-700 text-center w-24 border-l border-slate-200">Salah</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach($opsiArray as $key => $opt)
                                            @if(!empty($opt['text']) || !empty($opt['image']))
                                                @php
                                                    $ans = is_array($kunci) ? ($kunci[strtoupper($key)] ?? null) : null;
                                                    $isBenar = $ans === 'benar';
                                                    $isSalah = $ans === 'salah';
                                                @endphp
                                                <tr class="hover:bg-slate-50/50 transition-colors">
                                                    <td class="px-5 py-4">
                                                        @if(!empty($opt['text']))
                                                            <p class="text-sm text-slate-700 font-medium">{{ $opt['text'] }}</p>
                                                        @endif
                                                        @if(!empty($opt['image']))
                                                            <img src="{{ asset('storage/' . $opt['image']) }}" class="max-h-24 mt-3 rounded-lg border border-slate-200 shadow-sm">
                                                        @endif
                                                    </td>
                                                    <td class="px-5 py-4 text-center align-middle border-l border-slate-100">
                                                        <div class="w-6 h-6 mx-auto rounded-full border-2 flex items-center justify-center {{ $isBenar ? 'border-emerald-500 bg-emerald-50' : 'border-slate-300 bg-slate-50' }}">
                                                            @if($isBenar) <div class="w-3 h-3 bg-emerald-500 rounded-full"></div> @endif
                                                        </div>
                                                    </td>
                                                    <td class="px-5 py-4 text-center align-middle border-l border-slate-100">
                                                        <div class="w-6 h-6 mx-auto rounded-full border-2 flex items-center justify-center {{ $isSalah ? 'border-rose-500 bg-rose-50' : 'border-slate-300 bg-slate-50' }}">
                                                            @if($isSalah) <div class="w-3 h-3 bg-rose-500 rounded-full"></div> @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                        </div>

                        {{-- PEMBAHASAN SOAL --}}
                        <div class="bg-slate-50/80 rounded-[20px] p-6 border border-slate-100">
                            <div class="flex items-center gap-2 mb-3 text-[#0052CC]">
                                <i class="ph-bold ph-info text-base"></i>
                                <span class="font-black uppercase tracking-widest text-[10px]">Pembahasan</span>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed mb-4 whitespace-pre-line">{{ $q->explanation }}</p>
                            @if($q->explanation_image)
                                <div class="rounded-xl overflow-hidden border border-slate-200 inline-block bg-white p-1">
                                    <img src="{{ asset('storage/' . $q->explanation_image) }}" class="max-h-40 w-auto object-contain rounded-lg">
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                {{-- KOSONG --}}
                <div class="text-center py-24 bg-white rounded-[32px] border-2 border-dashed border-slate-200">
                    <div class="flex justify-center mb-6">
                        <img src="{{ asset('images/emptydata.png') }}" alt="Belum ada data" class="w-48 h-auto object-contain drop-shadow-sm">
                    </div>
                    <p class="text-slate-500 text-sm font-bold">Belum ada soal yang ditambahkan untuk tryout ini.</p>
                </div>
            @endforelse
        </div>

    </div>

    {{-- NAVIGASI BOTTOM (Dihilangkan untuk mode Terkunci) --}}
    @if(!$isLocked)
        <div class="fixed bottom-0 left-72 right-0 bg-white/90 backdrop-blur-md border-t border-slate-200 py-4 px-8 flex justify-center z-40 shadow-[0_-10px_30px_rgba(0,0,0,0.02)]">
            <div class="max-w-4xl w-full flex justify-between items-center">
                <a href="{{ route('guru.tryout.questions', $tryout->id) }}" class="text-slate-500 text-sm font-bold hover:text-[#0052CC] transition-colors flex items-center gap-2">
                    <i class="ph-bold ph-arrow-left"></i> Kembali ke Edit Soal
                </a>

                <button type="button" @click="openPublishModal = true" class="bg-[#0052CC] hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold text-sm shadow-xl shadow-blue-200 flex items-center gap-2 transition-colors">
                    Unggah Tryout <i class="ph-bold ph-paper-plane-tilt text-lg"></i>
                </button>
            </div>
        </div>

        {{-- MODAL KONFIRMASI --}}
        <div x-show="openPublishModal" 
             @click="openPublishModal = false"
             class="fixed inset-0 z-[150] flex items-center justify-center bg-black/50 backdrop-blur-sm" 
             x-transition 
             x-cloak>
            
            <div class="bg-white rounded-[32px] p-10 max-w-md w-full mx-4 shadow-2xl text-center" @click.stop>
                <h3 class="text-2xl font-black text-[#0052CC] mb-6 tracking-tight">Unggah Tryout?</h3>
                
                <div class="flex justify-center mb-8">
                    <img src="{{ asset('images/unggah.png') }}" class="w-48 h-auto object-contain">
                </div>

                <p class="text-slate-500 font-medium leading-relaxed mb-10 px-4 text-sm">
                    Apakah kamu yakin untuk menerbitkan tryout ini? Status akan berubah menjadi <span class="text-[#0052CC] font-bold">Terunggah</span>.
                </p>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button" @click="openPublishModal = false" class="flex-1 py-3 border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition-all text-sm">
                        Batalkan
                    </button>
                    
                    <form action="{{ route('guru.tryout.publish', $tryout->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-[#0052CC] text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all text-sm">
                            Ya, Unggah
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

</div>

</x-app-layout>
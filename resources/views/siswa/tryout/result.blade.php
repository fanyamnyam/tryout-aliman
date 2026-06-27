<x-app-layout>
<div class="h-[calc(100vh-80px)] overflow-y-auto bg-slate-50/50 pb-24">
    <div class="max-w-4xl mx-auto py-10 px-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
            <div class="flex items-start gap-4">
                {{-- Tombol Back Dinamis --}}
                <a href="{{ auth()->user()->role === 'ortu' ? route('ortu.laporan.index') : route('siswa.laporan.index') }}" 
                class="w-10 h-10 bg-white border border-slate-200 rounded-full flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                    <i class="ph-bold ph-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-black text-[#0052CC]">Hasil & Pembahasan</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1 uppercase tracking-widest">
                        {{ $tryout->subject }} • {{ $tryout->title }}
                    </p>
                </div>
            </div>
        </div>

        {{-- SCORE CARD --}}
        <div class="bg-white rounded-[32px] p-8 shadow-sm border border-slate-100 mb-8 flex flex-col md:flex-row items-center justify-between gap-8 bg-gradient-to-br from-white to-blue-50/30">
            <div class="flex items-center gap-6">
                {{-- Lingkaran Skor --}}
                <div class="flex items-center justify-center w-28 h-28 rounded-full border-[6px] {{ $result->score >= 70 ? 'border-emerald-400' : 'border-amber-400' }} bg-white shadow-inner relative shrink-0">
                    <div class="text-center mt-1">
                        <span class="text-4xl font-black {{ $result->score >= 70 ? 'text-emerald-500' : 'text-amber-500' }} leading-none">{{ $result->score }}</span>
                        <span class="block text-xs font-bold text-slate-400 border-t-2 border-slate-100 mt-1 pt-1 mx-2">/ 100</span>
                    </div>
                </div>
                
                <div>
                    <h2 class="text-xl font-black text-slate-800 mb-1">Skor Akhir Kamu</h2>
                    <p class="text-sm font-medium text-slate-500">
                        Menjawab benar <span class="font-bold text-[#0052CC]">{{ $result->correct_answers ?? 0 }}</span> dari total <span class="font-bold text-[#0052CC]">{{ $result->total_questions ?? 0 }}</span> soal.
                    </p>
                </div>
            </div>
            
            <div class="bg-white px-6 py-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 min-w-[200px]">
                <div class="w-10 h-10 bg-[#0052CC]/10 text-[#0052CC] rounded-xl flex items-center justify-center shrink-0">
                    <i class="ph-bold ph-clock text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Diselesaikan Pada</p>
                    <p class="text-sm font-bold text-slate-700">{{ $result->updated_at->translatedFormat('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>

        {{-- 🔥 PESAN EVALUASI KESELURUHAN (VERSI COMPACT & CLEAN) --}}
        @if(auth()->user()->overall_comment)
            <div class="bg-amber-50/20 p-5 rounded-2xl border border-amber-100/60 mb-6 flex items-center gap-4">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm shrink-0 border border-amber-100">
                    <i class="ph-fill ph-star text-lg text-amber-500"></i>
                </div>
                <div>
                    <h2 class="text-[9px] font-black text-amber-800 uppercase tracking-widest mb-0.5">Catatan Evaluasi Umum</h2>
                    <p class="text-sm text-slate-600 font-medium italic leading-snug">"{{ auth()->user()->overall_comment }}"</p>
                </div>
            </div>
        @endif

        {{-- 🔥 EVALUASI KHUSUS TRYOUT (OUTLINE STYLE & SUBTLE BLUE) --}}
        @if($result->teacher_comment)
            <div id="komentar-guru" class="mb-10 scroll-mt-24">
                <div class="bg-blue-50/30 border-2 border-dashed border-[#0052CC]/20 p-6 rounded-[28px] relative overflow-hidden">
                    
                    {{-- Dekorasi Ikon Quotes Halus --}}
                    <i class="ph-fill ph-quotes absolute -right-4 -bottom-4 text-7xl text-[#0052CC]/5 rotate-12"></i>

                    <div class="flex flex-col sm:flex-row items-start gap-4 relative z-10">
                        <div class="w-12 h-12 bg-white border border-blue-100 rounded-2xl flex items-center justify-center shrink-0 shadow-sm text-[#0052CC]">
                            <i class="ph-bold ph-chats-teardrop text-2xl"></i>
                        </div>
                        <div class="flex-1 mt-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-[10px] font-black text-[#0052CC] uppercase tracking-[0.15em]">Pesan Khusus dari Guru</span>
                                <span class="h-1 w-1 rounded-full bg-[#0052CC]/30"></span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Feedback</span>
                            </div>
                            
                            <p class="text-lg font-bold text-slate-700 italic leading-relaxed">
                                "{{ $result->teacher_comment }}"
                            </p>

                            <div class="mt-4 flex items-center gap-2 text-slate-400">
                                <i class="ph-bold ph-user-circle text-lg"></i>
                                <span class="text-[10px] font-bold uppercase tracking-widest">Wali Kelas Pengampu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- DAFTAR SOAL & PEMBAHASAN --}}
        <div class="space-y-6">
            @forelse($tryout->questions as $index => $q)
                @php
                    $userAns = collect($answersData)->firstWhere('question_id', $q->id);
                    $userAnswerLabel = $userAns['user_answer'] ?? null;
                    
                    if(trim($userAnswerLabel) === '') {
                        $userAnswerLabel = null;
                    }

                    $isUserCorrect = $userAns['is_correct'] ?? false;
                @endphp

                <div class="bg-white rounded-[24px] shadow-sm border {{ $isUserCorrect ? 'border-emerald-200' : (!empty($userAnswerLabel) ? 'border-red-200' : 'border-slate-200') }} overflow-hidden">
                    <div class="p-8">
                        {{-- Badge Status Soal --}}
                        <div class="flex items-center justify-between mb-6">
                            <span class="bg-blue-50 text-[#0052CC] px-4 py-1.5 rounded-lg font-black text-[10px] uppercase tracking-wider">Soal {{ $index + 1 }}</span>
                            
                            @if(empty($userAnswerLabel))
                                <span class="flex items-center gap-1.5 text-xs font-bold text-slate-500 bg-slate-100 border border-slate-200 px-3 py-1 rounded-md">
                                    <i class="ph-fill ph-warning-circle text-base"></i> Tidak Dijawab
                                </span>
                            @elseif($isUserCorrect)
                                <span class="flex items-center gap-1.5 text-xs font-bold text-emerald-500 bg-emerald-50 border border-emerald-100 px-3 py-1 rounded-md">
                                    <i class="ph-fill ph-check-circle text-base"></i> Benar
                                </span>
                            @else
                                <span class="flex items-center gap-1.5 text-xs font-bold text-red-500 bg-red-50 border border-red-100 px-3 py-1 rounded-md">
                                    <i class="ph-fill ph-x-circle text-base"></i> Salah
                                </span>
                            @endif
                        </div>

                        {{-- Teks Soal --}}
                        <div class="mb-6">
                            <p class="text-sm font-medium text-slate-800 leading-relaxed mb-4">{{ $q->question }}</p>
                            @if($q->question_image)
                                <div class="rounded-xl overflow-hidden border border-slate-100 inline-block bg-slate-50">
                                    <img src="{{ asset('storage/' . $q->question_image) }}" class="max-h-52 w-auto object-contain">
                                </div>
                            @endif
                        </div>

                        {{-- Opsi Jawaban --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-8">
                            @foreach(($q->options ?? []) as $opt)
                                @php
                                    $isCorrectKey = $opt->is_correct;
                                    $isUserChoice = !empty($userAnswerLabel) && (strtoupper($userAnswerLabel) === strtoupper($opt->option_label));
                                    
                                    $bgColor = 'bg-slate-50/50 border-slate-200';
                                    $textColor = 'text-slate-500 font-medium';
                                    $badgeColor = 'bg-white text-slate-400 border border-slate-200';
                                    $icon = '';
                                    $statusLabel = '';

                                    if ($isCorrectKey && $isUserChoice) {
                                        $bgColor = 'bg-emerald-50 border-emerald-500 ring-2 ring-emerald-100';
                                        $textColor = 'text-emerald-700 font-bold';
                                        $badgeColor = 'bg-emerald-500 text-white border-emerald-500';
                                        $icon = '<i class="ph-fill ph-check-circle text-emerald-500 text-2xl ml-auto shrink-0"></i>';
                                        $statusLabel = '<span class="text-[10px] font-black bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded uppercase tracking-wider ml-2">Jawaban Kamu ✓</span>';
                                    } elseif ($isCorrectKey && !$isUserChoice) {
                                        $bgColor = 'bg-emerald-50/30 border-emerald-400 border-dashed';
                                        $textColor = 'text-emerald-600 font-bold';
                                        $badgeColor = 'bg-emerald-100 text-emerald-600 border border-emerald-200';
                                        $icon = '<i class="ph-fill ph-check-circle text-emerald-400 text-2xl ml-auto shrink-0 opacity-60"></i>';
                                        $statusLabel = '<span class="text-[10px] font-black bg-emerald-50 text-emerald-500 px-2 py-0.5 rounded border border-emerald-100 uppercase tracking-wider ml-2">Kunci Jawaban</span>';
                                    } elseif (!$isCorrectKey && $isUserChoice) {
                                        $bgColor = 'bg-red-50 border-red-500 ring-2 ring-red-100';
                                        $textColor = 'text-red-700 font-bold';
                                        $badgeColor = 'bg-red-500 text-white border-red-500';
                                        $icon = '<i class="ph-fill ph-x-circle text-red-500 text-2xl ml-auto shrink-0"></i>';
                                        $statusLabel = '<span class="text-[10px] font-black bg-red-100 text-red-700 px-2 py-0.5 rounded uppercase tracking-wider ml-2">Jawaban Kamu ✗</span>';
                                    }
                                @endphp

                                <div class="flex items-center gap-3 p-4 rounded-xl border {{ $bgColor }} transition-all">
                                    <div class="w-8 h-8 shrink-0 rounded-lg flex items-center justify-center text-xs font-black {{ $badgeColor }}">
                                        {{ $opt->option_label }}
                                    </div>
                                    <div class="flex flex-col gap-1.5 w-full">
                                        <div class="flex items-center flex-wrap">
                                            @if($opt->option_text)
                                                <span class="text-sm {{ $textColor }}">{{ $opt->option_text }}</span>
                                            @endif
                                            {!! $statusLabel !!}
                                        </div>
                                        
                                        @if($opt->option_image)
                                            <img src="{{ asset('storage/' . $opt->option_image) }}" class="max-h-20 w-auto object-contain rounded-md border border-slate-200 shadow-sm bg-white mt-1">
                                        @endif
                                    </div>
                                    {!! $icon !!}
                                </div>
                            @endforeach
                        </div>

                        {{-- Box Pembahasan --}}
                        <div class="bg-blue-50/50 rounded-2xl p-6 border border-blue-100 relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-1 h-full bg-[#0052CC]"></div>
                            <div class="flex items-center gap-2 mb-3 text-[#0052CC]">
                                <i class="ph-bold ph-lightbulb text-lg"></i>
                                <span class="font-black uppercase tracking-widest text-[10px]">Pembahasan</span>
                            </div>
                            <p class="text-slate-700 text-sm leading-relaxed mb-4">{{ $q->explanation }}</p>
                            @if($q->explanation_image)
                                <div class="rounded-lg overflow-hidden border border-slate-200 inline-block bg-white p-1">
                                    <img src="{{ asset('storage/' . $q->explanation_image) }}" class="max-h-40 w-auto object-contain rounded-md">
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="text-center py-20 bg-white rounded-[32px] border-2 border-dashed border-slate-200">
                    <p class="text-slate-400 text-sm font-bold">Data soal tidak ditemukan.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>
</x-app-layout>
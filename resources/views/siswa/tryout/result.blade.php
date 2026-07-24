<x-app-layout>
    @section('title', 'Hasil Tryout')
<div class="h-[calc(100vh-80px)] overflow-y-auto bg-slate-50/50 pb-24">
    <div class="max-w-4xl mx-auto py-10 px-6">

        @php
            $backUrl = route('siswa.laporan.index');
            $downloadUrl = route('siswa.tryout.download-result', $tryout->id);
            if (auth()->check()) {
                if (auth()->user()->role === 'guru') {
                    $backUrl = route('guru.monitoring.student-detail', $result->user_id);
                    $downloadUrl = route('guru.monitoring.download-result', $result->id);
                } elseif (auth()->user()->role === 'orang_tua') {
                    $backUrl = route('orang_tua.laporan.index');
                    $downloadUrl = route('orang_tua.tryout.download-result', $tryout->id);
                }
            }
        @endphp

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
            <div class="flex items-start gap-4">
                {{-- Tombol Back Dinamis --}}
                <a href="{{ $backUrl }}" 
                class="w-10 h-10 bg-white border border-slate-200 rounded-full flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                    <i class="ph-bold ph-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-black text-[#0052CC]">Hasil & Pembahasan</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1 uppercase tracking-widest">
                        {{ $tryout->subject }} • {{ $tryout->title }} {{ auth()->user()->role === 'guru' ? '(' . ($result->user->name ?? 'Siswa') . ')' : '' }}
                    </p>
                </div>
            </div>
            <a href="{{ $downloadUrl }}" target="_blank" 
               class="bg-emerald-50 text-emerald-600 border border-emerald-200 hover:bg-emerald-600 hover:text-white px-4 py-2.5 rounded-xl font-bold text-xs transition-all flex items-center gap-2 shadow-sm shrink-0">
                <i class="ph-bold ph-download-simple text-base"></i> Unduh Hasil PDF
            </a>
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
                    <h2 class="text-xl font-black text-slate-800 mb-1">{{ auth()->user()->role === 'guru' ? 'Skor Akhir Siswa' : 'Skor Akhir Kamu' }}</h2>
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
        @if(($result->user ?? auth()->user())->overall_comment)
            <div class="bg-amber-50/20 p-5 rounded-2xl border border-amber-100/60 mb-6 flex items-center gap-4">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm shrink-0 border border-amber-100">
                    <i class="ph-fill ph-star text-lg text-amber-500"></i>
                </div>
                <div>
                    <h2 class="text-[9px] font-black text-amber-800 uppercase tracking-widest mb-0.5">Catatan Evaluasi Umum</h2>
                    <p class="text-sm text-slate-600 font-medium italic leading-snug">"{{ ($result->user ?? auth()->user())->overall_comment }}"</p>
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
                    $tipeSoal = $q->type ?? 'pilihan_ganda';
                    $userAns = collect($answersData)->firstWhere('question_id', $q->id) ?? [];
                    $rawUserAnswer = $userAns['user_answer'] ?? null;
                    $isUserCorrect = $userAns['is_correct'] ?? false;

                    $rawCorrectAnswer = $q->correct_answer ?? [];
                    if (is_string($rawCorrectAnswer)) {
                        $decodedCorrect = json_decode($rawCorrectAnswer, true);
                        $rawCorrectAnswer = json_last_error() === JSON_ERROR_NONE ? $decodedCorrect : $rawCorrectAnswer;
                    }

                    if ($tipeSoal === 'benar_salah') {
                        $userAnswerMap = [];
                        foreach ((array) $rawUserAnswer as $key => $value) {
                            $userAnswerMap[strtoupper((string) $key)] = strtolower((string) $value);
                        }

                        $correctMap = [];
                        foreach ((array) $rawCorrectAnswer as $key => $value) {
                            $correctMap[strtoupper((string) $key)] = strtolower((string) $value);
                        }

                        $userAnswerLabels = [];
                        $correctLabels = [];
                        $hasAnswer = count($userAnswerMap) > 0;
                    } else {
                        $userAnswerSource = is_array($rawUserAnswer) ? $rawUserAnswer : [$rawUserAnswer];
                        $userAnswerLabels = array_values(array_filter(array_map(fn($value) => strtoupper(trim((string) $value)), $userAnswerSource)));

                        $correctSource = is_array($rawCorrectAnswer) ? $rawCorrectAnswer : [$rawCorrectAnswer];
                        $correctLabels = array_values(array_filter(array_map(fn($value) => strtoupper(trim((string) $value)), $correctSource)));

                        $userAnswerMap = [];
                        $correctMap = [];
                        $hasAnswer = count($userAnswerLabels) > 0;
                    }

                    $rawOptions = $q->options ?? [];
                    if (is_string($rawOptions)) {
                        $decodedOptions = json_decode($rawOptions, true);
                        $rawOptions = json_last_error() === JSON_ERROR_NONE ? $decodedOptions : [];
                    }
                    if (!is_array($rawOptions) && !($rawOptions instanceof \Illuminate\Support\Collection)) {
                        $rawOptions = [];
                    }

                    $alphabet = ['A', 'B', 'C', 'D', 'E', 'F'];
                    $normalizedOptions = [];
                    $idx = 0;

                    $typeBadgeClass = match ($tipeSoal) {
                        'ganda_kompleks' => 'bg-purple-50 text-purple-600 border border-purple-100',
                        'benar_salah' => 'bg-amber-50 text-amber-600 border border-amber-100',
                        default => 'bg-slate-50 text-slate-500 border border-slate-200',
                    };

                    foreach ($rawOptions as $key => $opt) {
                        $label = is_string($key) && !is_numeric($key) ? strtoupper($key) : ($alphabet[$idx] ?? strtoupper((string) $key));
                        $text = '';
                        $image = null;
                        $isCorrectFromOption = false;

                        if (is_array($opt) || is_object($opt)) {
                            $optArray = (array) $opt;
                            $label = strtoupper((string) ($optArray['option_label'] ?? $optArray['label'] ?? $label));
                            $text = $optArray['option_text'] ?? $optArray['text'] ?? $optArray['statement'] ?? $optArray['value'] ?? '';
                            $image = $optArray['option_image'] ?? $optArray['image'] ?? null;
                            $isCorrectFromOption = !empty($optArray['is_correct']) || !empty($optArray['correct']);
                        } else {
                            $text = (string) $opt;
                        }

                        if ($isCorrectFromOption && !in_array($label, $correctLabels, true)) {
                            $correctLabels[] = $label;
                        }

                        $normalizedOptions[] = [
                            'label' => $label,
                            'text' => $text,
                            'image' => $image,
                        ];
                        $idx++;
                    }
                @endphp

                <div class="bg-white rounded-[24px] shadow-sm border {{ $isUserCorrect ? 'border-emerald-200' : ($hasAnswer ? 'border-red-200' : 'border-slate-200') }} overflow-hidden">
                    <div class="p-8">
                        {{-- Badge Status Soal --}}
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-2">
                                <span class="bg-blue-50 text-[#0052CC] px-4 py-1.5 rounded-lg font-black text-[10px] uppercase tracking-wider">Soal {{ $index + 1 }}</span>
                                <span class="{{ $typeBadgeClass }} px-3 py-1.5 rounded-lg font-black text-[10px] uppercase tracking-wider">{{ ucwords(str_replace('_', ' ', $tipeSoal)) }}</span>
                            </div>

                            @if(!$hasAnswer)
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
                            <div class="text-sm font-normal text-slate-800 leading-relaxed mb-4 whitespace-pre-line">{!! trim($q->question) !!}</div>
                            @if($q->question_image)
                                <div class="rounded-xl overflow-hidden border border-slate-100 inline-block bg-slate-50">
                                    <img src="{{ asset('storage/' . $q->question_image) }}" class="max-h-52 w-auto object-contain">
                                </div>
                            @endif
                        </div>

                        {{-- Opsi Jawaban --}}
                        @if($tipeSoal === 'benar_salah')
                            <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-sm mb-8">
                                <table class="w-full text-left border-collapse bg-white text-sm">
                                    <thead class="bg-slate-50 text-[10px] uppercase tracking-widest text-slate-500 font-bold">
                                        <tr>
                                            <th class="px-4 py-3">Pernyataan</th>
                                            <th class="px-2 py-3 text-center w-20">Benar</th>
                                            <th class="px-2 py-3 text-center w-20">Salah</th>
                                            <th class="px-4 py-3 text-center w-40">Koreksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach($normalizedOptions as $opt)
                                            @php
                                                $label = strtoupper($opt['label']);
                                                $correctValue = $correctMap[$label] ?? null;
                                                $userValue = $userAnswerMap[$label] ?? null;
                                                $isRowCorrect = $userValue !== null && $correctValue !== null && $userValue === $correctValue;

                                                $benarClass = $correctValue === 'benar' ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-white border-slate-200 text-slate-300';
                                                $salahClass = $correctValue === 'salah' ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-white border-slate-200 text-slate-300';

                                                if ($userValue === 'benar' && !$isRowCorrect) $benarClass = 'bg-red-50 border-red-300 text-red-700';
                                                if ($userValue === 'salah' && !$isRowCorrect) $salahClass = 'bg-red-50 border-red-300 text-red-700';
                                            @endphp
                                            <tr>
                                                <td class="px-4 py-3 text-slate-700 font-medium">
                                                    <span class="font-black text-slate-500 mr-2">{{ $label }}.</span>{!! $opt['text'] !!}
                                                    @if($opt['image'])
                                                        <img src="{{ asset('storage/' . $opt['image']) }}" class="max-h-20 w-auto object-contain rounded-md border border-slate-200 shadow-sm bg-white mt-2">
                                                    @endif
                                                </td>
                                                <td class="px-2 py-3 text-center"><span class="inline-flex items-center justify-center min-w-10 px-2 py-1 rounded-lg border text-xs font-black {{ $benarClass }}">{{ ($userValue === 'benar' || $correctValue === 'benar') ? ($benarClass === 'bg-red-50 border-red-300 text-red-700' ? 'X' : 'V') : '-' }}</span></td>
                                                <td class="px-2 py-3 text-center"><span class="inline-flex items-center justify-center min-w-10 px-2 py-1 rounded-lg border text-xs font-black {{ $salahClass }}">{{ ($userValue === 'salah' || $correctValue === 'salah') ? ($salahClass === 'bg-red-50 border-red-300 text-red-700' ? 'X' : 'V') : '-' }}</span></td>
                                                <td class="px-4 py-3 text-center">
                                                    @if($isRowCorrect)
                                                        <span class="text-[10px] font-black bg-emerald-100 text-emerald-700 px-2 py-1 rounded uppercase tracking-wider">Benar</span>
                                                    @else
                                                        <span class="text-[10px] font-black bg-red-100 text-red-700 px-2 py-1 rounded uppercase tracking-wider">Kunci: {{ ucfirst($correctValue ?? '-') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-8">
                                @foreach($normalizedOptions as $opt)
                                    @php
                                        $label = strtoupper($opt['label']);
                                        $isCorrectKey = in_array($label, $correctLabels, true);
                                        $isUserChoice = in_array($label, $userAnswerLabels, true);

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
                                            $statusLabel = '<span class="text-[10px] font-black bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded uppercase tracking-wider ml-2">Jawaban Kamu</span>';
                                        } elseif ($isCorrectKey) {
                                            $bgColor = 'bg-emerald-50/30 border-emerald-400 border-dashed';
                                            $textColor = 'text-emerald-600 font-bold';
                                            $badgeColor = 'bg-emerald-100 text-emerald-600 border border-emerald-200';
                                            $icon = '<i class="ph-fill ph-check-circle text-emerald-400 text-2xl ml-auto shrink-0 opacity-60"></i>';
                                            $statusLabel = '<span class="text-[10px] font-black bg-emerald-50 text-emerald-500 px-2 py-0.5 rounded border border-emerald-100 uppercase tracking-wider ml-2">Kunci Jawaban</span>';
                                        } elseif ($isUserChoice) {
                                            $bgColor = 'bg-red-50 border-red-500 ring-2 ring-red-100';
                                            $textColor = 'text-red-700 font-bold';
                                            $badgeColor = 'bg-red-500 text-white border-red-500';
                                            $icon = '<i class="ph-fill ph-x-circle text-red-500 text-2xl ml-auto shrink-0"></i>';
                                            $statusLabel = '<span class="text-[10px] font-black bg-red-100 text-red-700 px-2 py-0.5 rounded uppercase tracking-wider ml-2">Jawaban Kamu</span>';
                                        }
                                    @endphp

                                    <div class="flex items-center gap-3 p-4 rounded-xl border {{ $bgColor }} transition-all">
                                        <div class="w-8 h-8 shrink-0 rounded-lg flex items-center justify-center text-xs font-black {{ $badgeColor }}">
                                            @if($tipeSoal === 'ganda_kompleks')
                                                <i class="ph-bold {{ $isUserChoice ? 'ph-check-square' : 'ph-square' }}"></i>
                                            @else
                                                {{ $label }}
                                            @endif
                                        </div>
                                        <div class="flex flex-col gap-1.5 w-full">
                                            <div class="flex items-center flex-wrap">
                                                @if($opt['text'])
                                                    <span class="text-sm {{ $textColor }}">{!! $opt['text'] !!}</span>
                                                @endif
                                                {!! $statusLabel !!}
                                            </div>

                                            @if($opt['image'])
                                                <img src="{{ asset('storage/' . $opt['image']) }}" class="max-h-20 w-auto object-contain rounded-md border border-slate-200 shadow-sm bg-white mt-1">
                                            @endif
                                        </div>
                                        {!! $icon !!}
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Box Pembahasan --}}
                        <div class="bg-blue-50/50 rounded-2xl p-6 border border-blue-100 relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-1 h-full bg-[#0052CC]"></div>
                            <div class="flex items-center gap-2 mb-3 text-[#0052CC]">
                                <i class="ph-bold ph-lightbulb text-lg"></i>
                                <span class="font-black uppercase tracking-widest text-[10px]">Pembahasan</span>
                            </div>
                            <div class="text-slate-700 text-sm leading-relaxed mb-4">{!! $q->explanation !!}</div>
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
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SDIT Al Iman | Laporan Hasil Tryout</title>
    <style>
        @page { margin: 1.35cm; }
        body { font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif; color: #334155; line-height: 1.45; font-size: 11px; margin: 0; }

        .header-table { width: 100%; border-bottom: 3px solid #0052CC; padding-bottom: 10px; margin-bottom: 18px; }
        .logo { width: 76px; height: auto; }
        .school-info { text-align: right; }
        .title { font-size: 20px; font-weight: bold; color: #0052CC; margin: 0; }
        .subtitle { font-size: 10px; color: #64748b; text-transform: uppercase; margin-top: 2px; }

        .meta-container { width: 100%; margin-bottom: 18px; border-collapse: collapse; }
        .student-info-cell { width: 65%; vertical-align: top; }
        .student-info-cell table { width: 100%; border-collapse: collapse; }
        .student-info-cell td { padding: 2px 0; font-size: 11px; vertical-align: top; }
        .label { color: #64748b; width: 70px; font-weight: bold; }
        .score-card { width: 35%; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-align: center; padding: 13px; vertical-align: middle; }
        .score-val { font-size: 32px; font-weight: 900; color: #0052CC; margin: 0; line-height: 1; }
        .score-label { font-size: 9px; font-weight: bold; color: #94a3b8; text-transform: uppercase; margin-top: 5px; }

        .analytics-container { margin-bottom: 22px; padding: 13px; border: 1px solid #e2e8f0; border-radius: 12px; background: #fdfdfd; }
        .analytics-title { margin: 0 0 9px 0; font-size: 11px; color: #0052CC; font-weight: bold; text-transform: uppercase; text-align: center; }
        .analytics-table { width: 100%; border-collapse: separate; border-spacing: 8px 0; }
        .analytics-card { text-align: center; padding: 9px; border: 1px solid #e2e8f0; border-radius: 8px; width: 33.33%; vertical-align: top; }
        .analytics-card.weak { background-color: #fef2f2; border-color: #fecaca; }
        .analytics-card.strong { background-color: #f0fdf4; border-color: #bbf7d0; }
        .analytics-card.mid { background-color: #f8fafc; border-color: #e2e8f0; }
        .analytics-score { font-size: 17px; font-weight: 900; margin-bottom: 2px; }
        .analytics-label { font-size: 8px; font-weight: bold; color: #475569; text-transform: uppercase; }

        .question-wrapper { margin-bottom: 14px; page-break-inside: avoid; break-inside: avoid; border: 1px solid #e5e7eb; border-radius: 14px; padding: 14px; }
        .question-wrapper.correct { border-color: #bbf7d0; }
        .question-wrapper.wrong { border-color: #fecaca; }
        .q-header { width: 100%; margin-bottom: 12px; border-collapse: collapse; }
        .q-number { display: inline-block; background: #eff6ff; color: #0052CC; padding: 5px 10px; border-radius: 7px; font-size: 10px; font-weight: 900; text-transform: uppercase; }
        .q-type { display: inline-block; padding: 5px 10px; border-radius: 7px; font-size: 9px; font-weight: 900; text-transform: uppercase; margin-left: 4px; }
        .q-type.pilihan_ganda { background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; }
        .q-type.ganda_kompleks { background: #faf5ff; color: #9333ea; border: 1px solid #f3e8ff; }
        .q-type.benar_salah { background: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
        .q-status { text-align: right; font-size: 10px; font-weight: 900; text-transform: uppercase; }
        .q-status .pill { display: inline-block; padding: 5px 10px; border-radius: 7px; }
        .q-status .correct { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .q-status .wrong { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .q-status .empty { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
        .q-text { font-size: 12px; font-weight: normal; white-space: pre-line; margin: 6px 0 10px; color: #0f172a; }

        .options-table { width: 100%; border-collapse: separate; border-spacing: 7px; margin: 0 -4px 8px; page-break-inside: avoid; break-inside: avoid; }
        .option-cell { width: 50%; vertical-align: top; }
        .option-card { min-height: 39px; padding: 9px 10px; border: 1px solid #e2e8f0; border-radius: 10px; background: #ffffff; }
        .option-card.correct { background: #ecfdf5; border-color: #22c55e; color: #047857; }
        .option-card.key-only { background: #f7fef9; border-color: #34d399; border-style: dashed; color: #059669; }
        .option-card.wrong { background: #fef2f2; border-color: #ef4444; color: #b91c1c; }
        .option-inner { width: 100%; border-collapse: collapse; }
        .option-icon-cell { width: 28px; vertical-align: middle; }
        .option-text-cell { vertical-align: middle; }
        .option-status-cell { width: 24px; text-align: right; vertical-align: middle; }
        .choice-badge { display: inline-block; width: 20px; height: 20px; line-height: 20px; text-align: center; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; color: #64748b; font-size: 10px; font-weight: 900; }
        .option-card.correct .choice-badge, .option-card.key-only .choice-badge { background: #10b981; border-color: #10b981; color: #ffffff; }
        .option-card.wrong .choice-badge { background: #ef4444; border-color: #ef4444; color: #ffffff; }
        .option-text { font-size: 11px; font-weight: 700; }
        .status-label { display: inline-block; margin-left: 5px; padding: 2px 6px; border-radius: 5px; font-size: 8px; font-weight: 900; text-transform: uppercase; }
        .status-label.correct { background: #d1fae5; color: #047857; }
        .status-label.key { background: #dcfce7; color: #059669; }
        .status-label.wrong { background: #fee2e2; color: #b91c1c; }
        .status-dot { display: inline-block; width: 18px; height: 18px; line-height: 18px; border-radius: 9px; text-align: center; color: #ffffff; font-size: 11px; font-weight: 900; }
        .status-dot.correct { background: #10b981; }
        .status-dot.key { background: #86efac; color: #047857; }
        .status-dot.wrong { background: #ef4444; }

        .bs-table { width: 100%; border-collapse: collapse; margin: 0 0 12px; font-size: 10px; page-break-inside: avoid; break-inside: avoid; }
        .bs-table th { background: #f8fafc; color: #475569; text-transform: uppercase; font-size: 8px; padding: 7px; border: 1px solid #e2e8f0; }
        .bs-table td { padding: 7px; border: 1px solid #e2e8f0; vertical-align: middle; }
        .bs-statement { color: #1e293b; font-weight: 600; }
        .bs-choice { text-align: center; width: 52px; font-weight: bold; }
        .bs-mark { display: inline-block; width: 24px; padding: 2px 4px; border-radius: 5px; border: 1px solid #cbd5e1; color: #94a3b8; background: #ffffff; font-size: 9px; font-weight: 900; }
        .bs-mark.correct { background: #dcfce7; border-color: #22c55e; color: #166534; }
        .bs-mark.wrong { background: #fee2e2; border-color: #ef4444; color: #991b1b; }
        .bs-note { font-size: 8px; font-weight: 900; text-transform: uppercase; color: #475569; }
        .bs-note.correct { color: #166534; }
        .bs-note.wrong { color: #991b1b; }

        .explanation-box { background: #eff6ff; border-radius: 10px; padding: 12px; margin-top: 8px; font-size: 11px; color: #1e40af; border: 1px solid #bfdbfe; border-left: 4px solid #0052CC; page-break-inside: avoid; break-inside: avoid; }
        .explanation-title { text-transform: uppercase; font-size: 9px; letter-spacing: .8px; color: #0052CC; font-weight: 900; margin-bottom: 6px; }
        .img-content { max-width: 100%; border-radius: 6px; margin: 8px 0; max-height: 150px; display: block; }
        .img-option { max-height: 46px; display: block; margin-top: 5px; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td width="100"><img src="{{ public_path('images/logosdit.jpg') }}" class="logo"></td>
            <td class="school-info">
                <h1 class="title">Hasil & Pembahasan Tryout</h1>
                <div class="subtitle">{{ $tryout->subject }} - {{ $tryout->title }}</div>
            </td>
        </tr>
    </table>

    <table class="meta-container">
        <tr>
            <td class="student-info-cell">
                <table>
                    <tr><td class="label">Nama</td><td>: <strong>{{ $user->name }}</strong></td></tr>
                    <tr><td class="label">NISN</td><td>: {{ $user->student_nisn ?? $user->username }}</td></tr>
                    <tr><td class="label">Kelas</td><td>: {{ $user->class ?? '-' }}</td></tr>
                    @php
                        $startTime = $tryout->schedule ? \Carbon\Carbon::parse($tryout->schedule) : null;
                        $endTime = $startTime ? $startTime->copy()->addMinutes($tryout->duration) : null;
                    @endphp
                    <tr>
                        <td class="label">Hari/Tgl</td>
                        <td>:
                            @if($startTime)
                                {{ $startTime->translatedFormat('l, d F Y') }}
                            @else
                                {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                            @endif
                        </td>
                    </tr>
                    @if($startTime && $endTime)
                    <tr>
                        <td class="label">Waktu</td>
                        <td>: {{ $startTime->format('H:i') }} - {{ $endTime->format('H:i') }} WIB ({{ $tryout->duration }} Menit)</td>
                    </tr>
                    @endif
                </table>
            </td>
            <td class="score-card">
                <div class="score-val">{{ $result->score }}</div>
                <div class="score-label">Skor Akhir / 100</div>
                <div style="font-size: 9px; color: #64748b; margin-top: 8px;">
                    Benar {{ $result->correct_answers }} dari {{ $result->total_questions }} Soal
                </div>
            </td>
        </tr>
    </table>

    @php
        $categories = [
            'pilihan_ganda' => 'Pilihan Ganda',
            'ganda_kompleks' => 'Ganda Kompleks',
            'benar_salah' => 'Benar / Salah'
        ];
        $analytics = [];

        foreach($categories as $key => $label) {
            $qInCategory = $tryout->questions->where('type', $key);
            $totalQ = $qInCategory->count();

            if($totalQ > 0) {
                $earned = 0;
                foreach($qInCategory as $q) {
                    $ans = collect($answersData)->firstWhere('question_id', $q->id);
                    $earned += ($ans['point'] ?? 0);
                }
                $analytics[] = [
                    'label' => $label,
                    'score' => round(($earned / $totalQ) * 100),
                    'earned' => $earned,
                    'total' => $totalQ
                ];
            }
        }
        usort($analytics, fn($a, $b) => $a['score'] <=> $b['score']);
    @endphp

    @if(count($analytics) > 0)
        <div class="analytics-container">
            <h3 class="analytics-title">Analisis Penguasaan Kategori Soal</h3>
            <table class="analytics-table">
                <tr>
                    @foreach($analytics as $data)
                        @php
                            $cardClass = $data['score'] < 60 ? 'weak' : ($data['score'] >= 80 ? 'strong' : 'mid');
                            $textColor = $data['score'] < 60 ? '#991b1b' : ($data['score'] >= 80 ? '#166534' : '#334155');
                        @endphp
                        <td class="analytics-card {{ $cardClass }}">
                            <div class="analytics-score" style="color: {{ $textColor }}">{{ $data['score'] }}%</div>
                            <div class="analytics-label">{{ $data['label'] }}</div>
                        </td>
                    @endforeach
                </tr>
            </table>
        </div>
    @endif

    @foreach($tryout->questions as $index => $q)
        @php
            $tipeSoal = $q->type ?? 'pilihan_ganda';
            $typeLabel = ucwords(str_replace('_', ' ', $tipeSoal));
            $userAns = collect($answersData)->firstWhere('question_id', $q->id) ?? [];
            $rawUserAnswer = $userAns['user_answer'] ?? null;
            $isUserCorrect = $userAns['is_correct'] ?? false;
            $rawCorrectAnswer = $q->correct_answer ?? [];

            if (is_string($rawCorrectAnswer)) {
                $decodedCorrect = json_decode($rawCorrectAnswer, true);
                $rawCorrectAnswer = json_last_error() === JSON_ERROR_NONE ? $decodedCorrect : $rawCorrectAnswer;
            }

            $correctLabels = [];
            $correctMap = [];

            if ($tipeSoal === 'benar_salah') {
                foreach ((array) $rawCorrectAnswer as $key => $value) {
                    $correctMap[strtoupper((string) $key)] = strtolower((string) $value);
                }
            } else {
                $correctSource = is_array($rawCorrectAnswer) ? $rawCorrectAnswer : [$rawCorrectAnswer];
                $correctLabels = array_values(array_filter(array_map(fn($value) => strtoupper(trim((string) $value)), $correctSource)));
            }

            if ($tipeSoal === 'benar_salah') {
                $userAnswerMap = [];
                foreach ((array) $rawUserAnswer as $key => $value) {
                    $userAnswerMap[strtoupper((string) $key)] = strtolower((string) $value);
                }
                $userAnswerLabels = [];
                $hasAnswer = count($userAnswerMap) > 0;
            } else {
                $userAnswerSource = is_array($rawUserAnswer) ? $rawUserAnswer : [$rawUserAnswer];
                $userAnswerLabels = array_values(array_filter(array_map(fn($value) => strtoupper(trim((string) $value)), $userAnswerSource)));
                $userAnswerMap = [];
                $hasAnswer = count($userAnswerLabels) > 0;
            }

            $rawOptions = $q->options ?? [];
            if (is_string($rawOptions)) {
                $decodedOptions = json_decode($rawOptions, true);
                $rawOptions = json_last_error() === JSON_ERROR_NONE ? $decodedOptions : [];
            }
            if (!is_array($rawOptions)) $rawOptions = [];

            $alphabet = ['A', 'B', 'C', 'D', 'E', 'F'];
            $normalizedOptions = [];
            $idx = 0;

            foreach($rawOptions as $key => $opt) {
                $label = is_string($key) && !is_numeric($key) ? strtoupper($key) : ($alphabet[$idx] ?? strtoupper((string) $key));
                $text = '';
                $image = null;
                $isCorrectFromOption = false;

                if (is_array($opt) || is_object($opt)) {
                    $opt = (array) $opt;
                    $label = strtoupper((string) ($opt['option_label'] ?? $opt['label'] ?? $label));
                    $text = $opt['option_text'] ?? $opt['text'] ?? $opt['statement'] ?? $opt['value'] ?? '';
                    $image = $opt['option_image'] ?? $opt['image'] ?? null;
                    $isCorrectFromOption = !empty($opt['is_correct']) || !empty($opt['correct']);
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

            $questionClass = $isUserCorrect ? 'correct' : ($hasAnswer ? 'wrong' : '');
            $statusClass = !$hasAnswer ? 'empty' : ($isUserCorrect ? 'correct' : 'wrong');
            $statusText = !$hasAnswer ? 'Tidak Dijawab' : ($isUserCorrect ? 'Benar' : 'Salah');
        @endphp

        <div class="question-wrapper {{ $questionClass }}">
            <table class="q-header">
                <tr>
                    <td>
                        <span class="q-number">Soal {{ $index + 1 }}</span>
                        <span class="q-type {{ $tipeSoal }}">{{ $typeLabel }}</span>
                    </td>
                    <td class="q-status"><span class="pill {{ $statusClass }}">{{ $statusText }}</span></td>
                </tr>
            </table>

            <div class="q-text">{!! trim($q->question ?? '') !!}</div>

            @if(isset($q->question_image) && $q->question_image)
                <img src="{{ public_path('storage/' . $q->question_image) }}" class="img-content">
            @endif

            @if($tipeSoal === 'benar_salah')
                <table class="bs-table">
                    <thead>
                        <tr>
                            <th style="text-align:left;">Pernyataan</th>
                            <th>Benar</th>
                            <th>Salah</th>
                            <th>Koreksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($normalizedOptions as $opt)
                            @php
                                $label = strtoupper($opt['label']);
                                $correctValue = $correctMap[$label] ?? null;
                                $userValue = $userAnswerMap[$label] ?? null;
                                $isRowCorrect = $userValue !== null && $correctValue !== null && $userValue === $correctValue;

                                $benarClass = $correctValue === 'benar' ? 'correct' : '';
                                $salahClass = $correctValue === 'salah' ? 'correct' : '';

                                if ($userValue === 'benar' && !$isRowCorrect) $benarClass = 'wrong';
                                if ($userValue === 'salah' && !$isRowCorrect) $salahClass = 'wrong';

                                $noteClass = $isRowCorrect ? 'correct' : 'wrong';
                                $noteText = $isRowCorrect ? 'Benar' : 'Kunci: ' . ucfirst($correctValue ?? '-');
                            @endphp
                            <tr>
                                <td class="bs-statement">
                                    <strong>{{ $label }}.</strong> {!! $opt['text'] !!}
                                    @if(!empty($opt['image']))
                                        <br><img src="{{ public_path('storage/' . $opt['image']) }}" class="img-option">
                                    @endif
                                </td>
                                <td class="bs-choice"><span class="bs-mark {{ $benarClass }}">{{ $userValue === 'benar' || $correctValue === 'benar' ? ($benarClass === 'wrong' ? 'X' : 'V') : '-' }}</span></td>
                                <td class="bs-choice"><span class="bs-mark {{ $salahClass }}">{{ $userValue === 'salah' || $correctValue === 'salah' ? ($salahClass === 'wrong' ? 'X' : 'V') : '-' }}</span></td>
                                <td><span class="bs-note {{ $noteClass }}">{{ $noteText }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <table class="options-table">
                    @foreach(collect($normalizedOptions)->chunk(2) as $chunk)
                        <tr>
                            @foreach($chunk as $opt)
                                @php
                                    $label = strtoupper($opt['label']);
                                    $isCorrectKey = in_array($label, $correctLabels, true);
                                    $isUserChoice = in_array($label, $userAnswerLabels, true);

                                    $cardClass = '';
                                    $statusLabelClass = '';
                                    $statusLabel = '';
                                    $statusDot = '';
                                    $leftMark = $tipeSoal === 'ganda_kompleks' ? '' : $label;

                                    if ($isCorrectKey && $isUserChoice) {
                                        $cardClass = 'correct';
                                        $statusLabelClass = 'correct';
                                        $statusLabel = 'Jawaban Kamu';
                                        $statusDot = '<span class="status-dot correct">V</span>';
                                        if ($tipeSoal === 'ganda_kompleks') $leftMark = '[V]';
                                    } elseif ($isCorrectKey) {
                                        $cardClass = 'key-only';
                                        $statusLabelClass = 'key';
                                        $statusLabel = 'Kunci Jawaban';
                                        $statusDot = '<span class="status-dot key">V</span>';
                                        if ($tipeSoal === 'ganda_kompleks') $leftMark = '&#9744;';
                                    } elseif ($isUserChoice) {
                                        $cardClass = 'wrong';
                                        $statusLabelClass = 'wrong';
                                        $statusLabel = 'Jawaban Kamu';
                                        $statusDot = '<span class="status-dot wrong">X</span>';
                                        if ($tipeSoal === 'ganda_kompleks') $leftMark = '[X]';
                                    } elseif ($tipeSoal === 'ganda_kompleks') {
                                        $leftMark = '&#9744;';
                                    }
                                @endphp

                                <td class="option-cell">
                                    <div class="option-card {{ $cardClass }}">
                                        <table class="option-inner">
                                            <tr>
                                                <td class="option-icon-cell"><span class="choice-badge">{!! $leftMark !!}</span></td>
                                                <td class="option-text-cell">
                                                    <span class="option-text">{!! $opt['text'] !!}</span>
                                                    @if($statusLabel)
                                                        <span class="status-label {{ $statusLabelClass }}">{{ $statusLabel }}</span>
                                                    @endif
                                                    @if(!empty($opt['image']))
                                                        <br><img src="{{ public_path('storage/' . $opt['image']) }}" class="img-option">
                                                    @endif
                                                </td>
                                                <td class="option-status-cell">{!! $statusDot !!}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </td>
                            @endforeach

                            @if($chunk->count() < 2)
                                <td class="option-cell"></td>
                            @endif
                        </tr>
                    @endforeach
                </table>
            @endif

            @if(isset($q->explanation) && trim($q->explanation) !== '')
                <div class="explanation-box">
                    <div class="explanation-title">Pembahasan</div>
                    <div>{!! $q->explanation !!}</div>
                    @if(isset($q->explanation_image) && $q->explanation_image)
                        <img src="{{ public_path('storage/' . $q->explanation_image) }}" class="img-content" style="max-height: 100px;">
                    @endif
                </div>
            @endif
        </div>
    @endforeach
</body>
</html>

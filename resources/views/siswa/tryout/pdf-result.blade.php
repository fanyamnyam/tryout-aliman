<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Tryout - SDIT Al Iman</title>
    <style>
        @page { margin: 1.5cm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #334155; line-height: 1.4; font-size: 12px; margin: 0; }
        
        /* Header & Logo */
        .header-table { width: 100%; border-bottom: 3px solid #0052CC; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { width: 80px; height: auto; }
        .school-info { text-align: right; }
        .title { font-size: 20px; font-weight: bold; color: #0052CC; margin: 0; }
        .subtitle { font-size: 11px; color: #64748b; text-transform: uppercase; margin-top: 2px; }

        /* Identitas Siswa & Skor */
        .meta-container { width: 100%; margin-bottom: 25px; border-collapse: collapse; }
        .student-info-cell { width: 65%; vertical-align: top; }
        .student-info-cell table { width: 100%; border-collapse: collapse; }
        .student-info-cell td { padding: 2px 0; font-size: 12px; vertical-align: top; }
        .label { color: #64748b; width: 70px; font-weight: bold; }
        
        .score-card { width: 35%; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-align: center; padding: 15px; vertical-align: middle; }
        .score-val { font-size: 34px; font-weight: 900; color: #0052CC; margin: 0; line-height: 1; }
        .score-label { font-size: 10px; font-weight: bold; color: #94a3b8; text-transform: uppercase; margin-top: 5px; }

        /* Konten Soal */
        .question-wrapper { margin-bottom: 30px; page-break-inside: avoid; border: 1px solid #f1f5f9; border-radius: 8px; padding: 15px; }
        .q-header { margin-bottom: 10px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; }
        .q-number { font-weight: 900; color: #0052CC; font-size: 13px; }
        .q-text { font-size: 12px; font-weight: 500; margin: 10px 0; color: #1e293b; }

        /* Grid Opsi 2 Kolom */
        .options-table { width: 100%; border-collapse: separate; border-spacing: 5px; margin: 10px 0; }
        .option-cell { width: 50%; padding: 8px 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 11px; vertical-align: middle; }
        .opt-label { font-weight: bold; margin-right: 3px; }
        
        /* Status Jawaban */
        .correct { background-color: #f0fdf4; border-color: #bbf7d0; color: #166534; font-weight: bold; }
        .wrong { background-color: #fef2f2; border-color: #fecaca; color: #991b1b; font-weight: bold; }
        .status-tag { font-size: 8px; font-weight: bold; text-transform: uppercase; float: right; margin-left: 5px; }

        /* Pembahasan */
        .explanation-box { background: #f0f7ff; border-radius: 8px; padding: 12px; margin-top: 12px; font-size: 11px; color: #1e40af; border: 1px solid #dbeafe; }
        
        /* Images */
        .img-content { max-width: 100%; border-radius: 6px; margin: 10px 0; max-height: 150px; display: block; }
        .img-option { max-height: 50px; display: block; margin-top: 5px; }
    </style>
</head>
<body>

    {{-- Header dengan Logo SDIT Al Iman --}}
    <table class="header-table">
        <tr>
            <td width="100">
                <img src="{{ public_path('images/logosdit.jpg') }}" class="logo">
            </td>
            <td class="school-info">
                <h1 class="title">Hasil & Pembahasan Tryout</h1>
                <div class="subtitle">{{ $tryout->subject }} - {{ $tryout->title }}</div>
            </td>
        </tr>
    </table>

    {{-- Identitas Siswa & Skor --}}
    <table class="meta-container">
        <tr>
            <td class="student-info-cell">
                <table>
                    <tr>
                        <td class="label">Nama</td>
                        <td>: <strong>{{ $user->name }}</strong></td>
                    </tr>
                    <tr>
                        <td class="label">NISN</td>
                        <td>: {{ $user->student_nisn ?? $user->username }}</td>
                    </tr>
                    <tr>
                        <td class="label">Kelas</td>
                        <td>: {{ $user->class ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Hari/Tgl</td>
                        <td>: 
                            @if($tryout->schedule)
                                {{ $tryout->schedule->translatedFormat('l, d F Y') }}
                            @else
                                {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Waktu</td>
                        <td>: 
                            @if($tryout->schedule && $tryout->duration)
                                {{ $tryout->schedule->format('H.i') }} - {{ $tryout->schedule->copy()->addMinutes($tryout->duration)->format('H.i') }} WIB
                            @else
                                -
                            @endif
                        </td>
                    </tr>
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

    {{-- Loop Soal --}}
    @foreach($tryout->questions as $index => $q)
        @php
            $userAns = collect($answersData)->firstWhere('question_id', $q->id);
            $userAnswerLabel = $userAns['user_answer'] ?? null;
            if(trim($userAnswerLabel) === '') $userAnswerLabel = null;
        @endphp

        <div class="question-wrapper">
            <div class="q-header">
                <span class="q-number">Soal {{ $index + 1 }}</span>
            </div>
            
            <div class="q-text">{!! $q->question !!}</div>
            
            @if($q->question_image)
                <img src="{{ public_path('storage/' . $q->question_image) }}" class="img-content">
            @endif

            {{-- Opsi Jawaban 2 Kolom --}}
            <table class="options-table">
               @foreach(collect($q->options ?? [])->chunk(2) as $chunk)
                    <tr>
                        @foreach($chunk as $opt)
                            @php
                                // Kita harus memastikan $opt adalah object agar bisa diakses
                                $opt = (object) $opt; 
                                $isCorrectKey = $opt->is_correct ?? false;
                                $isUserChoice = !empty($userAnswerLabel) && (strtoupper($userAnswerLabel) === strtoupper($opt->option_label ?? ''));
                                
                                $statusClass = '';
                                $statusText = '';

                                if ($isCorrectKey && $isUserChoice) {
                                    $statusClass = 'correct';
                                    $statusText = '✓';
                                } elseif ($isCorrectKey) {
                                    $statusClass = 'correct';
                                    $statusText = 'KUNCI';
                                } elseif ($isUserChoice) {
                                    $statusClass = 'wrong';
                                    $statusText = '✗';
                                }
                            @endphp
                            <td class="option-cell {{ $statusClass }}">
                                <span class="opt-label">{{ $opt->option_label }}.</span> 
                                {{ $opt->option_text }}
                                @if($statusText)
                                    <span class="status-tag">{{ $statusText }}</span>
                                @endif
                                @if($opt->option_image)
                                    <img src="{{ public_path('storage/' . $opt->option_image) }}" class="img-option">
                                @endif
                            </td>
                        @endforeach
                        @if($chunk->count() < 2)
                            <td class="option-cell" style="border:none;"></td>
                        @endif
                    </tr>
                @endforeach
            </table>

            {{-- Kotak Pembahasan --}}
            <div class="explanation-box">
                <strong style="text-transform: uppercase; font-size: 9px; letter-spacing: 1px; color: #0052CC;">Pembahasan:</strong><br>
                <div style="margin-top: 5px;">{{ $q->explanation }}</div>
                @if($q->explanation_image)
                    <img src="{{ public_path('storage/' . $q->explanation_image) }}" class="img-content" style="max-height: 100px;">
                @endif
            </div>
        </div>
    @endforeach

</body>
</html>
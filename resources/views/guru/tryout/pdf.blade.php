<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Soal {{ $tryout->title }}</title>
    
    {{-- 🔥 LOGIKA ENCODE LOGO KE BASE64 --}}
    @php
        $logoPath = public_path('images/logo_putih.png');
        $logoBase64 = null;
        if(file_exists($logoPath)) {
            $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
            $logoData = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . $logoType . ';base64,' . base64_encode($logoData);
        }
    @endphp

    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; color: #334155; line-height: 1.5; font-size: 12px; }
        
        /* HEADER STYLING */
        .header-box { 
            background-color: #0052CC; 
            padding: 20px; 
            border-radius: 12px; 
            margin-bottom: 25px;
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .school-name { font-size: 24px; font-weight: 900; margin: 0; color: #ffffff; letter-spacing: 1px; }
        .tryout-title { font-size: 13px; margin: 5px 0 0 0; color: #e0e7ff; font-weight: bold; }
        .logo-img { width: 65px; height: auto; }

        /* INFO METADATA STYLING */
        .info-table { width: 100%; margin-bottom: 30px; font-size: 12px; border-collapse: collapse; background: #f8fafc; border: 1px solid #e2e8f0; }
        .info-table td { padding: 8px 12px; border: 1px solid #e2e8f0; }
        .info-label { font-weight: bold; color: #64748b; width: 15%; }
        .info-value { font-weight: bold; color: #0f172a; width: 35%; }
        
        /* QUESTION STYLING */
        .question-box { margin-bottom: 35px; page-break-inside: avoid; }
        .question-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .q-num { width: 25px; font-weight: bold; font-size: 14px; vertical-align: top; color: #0052CC; }
        .q-text { font-weight: bold; font-size: 13px; text-align: justify; vertical-align: top; }
        
        /* IMAGE STYLING */
        .image-container { margin: 10px 0; }
        .img-pdf { max-width: 350px; max-height: 200px; border: 1px solid #cbd5e1; padding: 4px; border-radius: 6px; }
        .img-option { max-width: 150px; max-height: 100px; border: 1px solid #cbd5e1; padding: 2px; border-radius: 4px; margin-top: 5px; display: block; }
        
        /* OPTION STYLING */
        .options-wrapper { margin-left: 25px; margin-bottom: 15px; }
        .opt-table { width: 100%; margin-bottom: 6px; border-collapse: collapse; page-break-inside: avoid; }
        .opt-label { width: 25px; font-weight: bold; vertical-align: top; }
        .opt-content { vertical-align: top; }
        .is-correct .opt-label, .is-correct .opt-content { color: #059669; font-weight: bold; }
        .badge-kunci { font-size: 10px; background: #d1fae5; color: #059669; padding: 2px 6px; border-radius: 4px; margin-left: 5px; }
        
        /* EXPLANATION STYLING */
        .explanation { 
            background: #f0f9ff; 
            padding: 12px 15px; 
            border-left: 4px solid #0052CC; 
            border-radius: 0 8px 8px 0;
            font-size: 11.5px; 
            margin-left: 25px;
            page-break-inside: avoid;
        }
        .label-pembahasan { font-weight: 900; color: #0052CC; display: block; margin-bottom: 5px; font-size: 10px; letter-spacing: 1px; }
    </style>
</head>
<body>

    {{-- 🔥 HEADER BIRU ALA BUKU --}}
    <div class="header-box">
        <table class="header-table">
            <tr>
                <td width="12%" align="center" valign="middle">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" class="logo-img" alt="Logo">
                    @endif
                </td>
                <td width="88%" valign="middle" style="padding-left: 15px;">
                    <h1 class="school-name">SDIT AL-IMAN</h1>
                    <p class="tryout-title">DOKUMEN SOAL: {{ strtoupper($tryout->title) }}</p>
                </td>
            </tr>
        </table>
    </div>

    {{-- TABEL INFORMASI METADATA --}}
    <table class="info-table">
        <tr>
            <td class="info-label">Mata Pelajaran</td>
            <td class="info-value">{{ $tryout->subject }}</td>
            <td class="info-label">Tanggal Terbit</td>
            <td class="info-value">{{ $date }}</td>
        </tr>
        <tr>
            <td class="info-label">Kode Ujian</td>
            <td class="info-value">{{ $tryout->code }}</td>
            <td class="info-label">Alokasi Waktu</td>
            <td class="info-value">{{ $tryout->duration }} Menit</td>
        </tr>
    </table>

    {{-- LOOPING SOAL --}}
    @foreach($tryout->questions as $index => $q)
        <div class="question-box">
            
            {{-- PERTANYAAN UTAMA --}}
            <table class="question-table">
                <tr>
                    <td class="q-num">{{ $index + 1 }}.</td>
                    <td class="q-text">
                        {{ $q->question }}
                        
                        {{-- 📸 GAMBAR SOAL --}}
                        @if($q->question_image)
                            @php
                                $path = storage_path('app/public/' . $q->question_image);
                                $base64 = null;
                                if(file_exists($path)) {
                                    $type = pathinfo($path, PATHINFO_EXTENSION);
                                    $data = file_get_contents($path);
                                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                                }
                            @endphp
                            
                            @if($base64)
                                <div class="image-container">
                                    <img src="{{ $base64 }}" class="img-pdf" alt="Gambar Soal">
                                </div>
                            @endif
                        @endif
                    </td>
                </tr>
            </table>

            {{-- PILIHAN JAWABAN --}}
            <div class="options-wrapper">
                @foreach($q->options as $opt)
                    <table class="opt-table {{ $opt->is_correct ? 'is-correct' : '' }}">
                        <tr>
                            <td class="opt-label">{{ $opt->option_label }}.</td>
                            <td class="opt-content">
                                {{-- Teks Opsi --}}
                                @if($opt->option_text)
                                    {{ $opt->option_text }}
                                @endif
                                
                                {{-- Label Kunci Jawaban --}}
                                @if($opt->is_correct) 
                                    <span class="badge-kunci">Kunci Jawaban</span> 
                                @endif

                                {{-- 📸 GAMBAR OPSI JAWABAN --}}
                                @if($opt->option_image)
                                    @php
                                        $optPath = storage_path('app/public/' . $opt->option_image);
                                        $optBase64 = null;
                                        if(file_exists($optPath)) {
                                            $optType = pathinfo($optPath, PATHINFO_EXTENSION);
                                            $optData = file_get_contents($optPath);
                                            $optBase64 = 'data:image/' . $optType . ';base64,' . base64_encode($optData);
                                        }
                                    @endphp
                                    
                                    @if($optBase64)
                                        <img src="{{ $optBase64 }}" class="img-option" alt="Gambar Opsi {{ $opt->option_label }}">
                                    @endif
                                @endif
                            </td>
                        </tr>
                    </table>
                @endforeach
            </div>

            {{-- PEMBAHASAN --}}
            <div class="explanation">
                <span class="label-pembahasan">PEMBAHASAN SOAL NO. {{ $index + 1 }}</span>
                {{ $q->explanation }}
                
                {{-- 📸 GAMBAR PEMBAHASAN --}}
                @if($q->explanation_image)
                    @php
                        $expPath = storage_path('app/public/' . $q->explanation_image);
                        $expBase64 = null;
                        if(file_exists($expPath)) {
                            $expType = pathinfo($expPath, PATHINFO_EXTENSION);
                            $expData = file_get_contents($expPath);
                            $expBase64 = 'data:image/' . $expType . ';base64,' . base64_encode($expData);
                        }
                    @endphp
                    
                    @if($expBase64)
                        <div style="margin-top: 10px;">
                            <img src="{{ $expBase64 }}" class="img-pdf" style="max-width: 250px; max-height: 150px;" alt="Gambar Pembahasan">
                        </div>
                    @endif
                @endif
            </div>
            
        </div>
    @endforeach

</body>
</html>
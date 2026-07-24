<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>SDIT Al Iman | Dokumen Soal Tryout - {{ $tryout->title }}</title>

    @php
        $logoPath = public_path('images/logosdit.jpg');
        $logoBase64 = null;

        if(file_exists($logoPath)){
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($logoPath);
            $logoBase64 = 'data:image/'.$type.';base64,'.base64_encode($data);
        }
    @endphp

    <style>

        @page{
            margin:1.3cm;
        }

        body{
            font-family:'DejaVu Sans','Helvetica','Arial',sans-serif;
            font-size:11px;
            color:#334155;
            line-height:1.45;
        }

        /* ================= HEADER ================= */

        .header-table{
            width:100%;
            border-bottom:3px solid #0052CC;
            margin-bottom:18px;
            padding-bottom:10px;
        }

        .logo{
            width:75px;
            height:auto;
        }

        .school-info{
            text-align:right;
        }

        .title{
            margin:0;
            color:#0052CC;
            font-size:20px;
            font-weight:900;
        }

        .subtitle{
            margin-top:3px;
            color:#64748b;
            font-size:10px;
            text-transform:uppercase;
            letter-spacing:.5px;
        }

        /* ================= METADATA ================= */

        .meta-box{

            border:1px solid #E2E8F0;
            border-radius:12px;
            background:#F8FAFC;

            padding:14px;
            margin-bottom:22px;
        }

        .meta-table{

            width:100%;
            border-collapse:collapse;
        }

        .meta-table td{

            padding:4px 0;
            vertical-align:top;
        }

        .meta-label{

            width:115px;
            color:#64748b;
            font-weight:bold;
        }

        .meta-value{

            color:#0F172A;
            font-weight:700;
        }

        /* ================= QUESTION ================= */

        .question-card{
            page-break-inside:avoid;
            break-inside:avoid;
            border:1px solid #E5E7EB;
            border-radius:14px;
            padding:15px;
            margin-bottom:14px;
        }

        .question-header{

            width:100%;
            border-collapse:collapse;

            margin-bottom:12px;
        }

        .question-number{

            display:inline-block;

            background:#EFF6FF;

            color:#0052CC;

            padding:5px 10px;

            border-radius:7px;

            font-size:10px;

            font-weight:900;

            text-transform:uppercase;
        }

        .question-type{

            display:inline-block;

            margin-left:5px;

            padding:5px 10px;

            border-radius:7px;

            font-size:9px;

            font-weight:900;

            text-transform:uppercase;
        }

        .pilihan_ganda{

            background:#F8FAFC;
            color:#475569;
            border:1px solid #E2E8F0;
        }

        .ganda_kompleks{

            background:#FAF5FF;
            color:#9333EA;
            border:1px solid #F3E8FF;
        }

        .benar_salah{

            background:#FFFBEB;
            color:#D97706;
            border:1px solid #FDE68A;
        }

        .question-text{
            font-size:12px;
            font-weight:normal;
            white-space:pre-line;
            color:#0F172A;
            margin:6px 0 10px;
        }

        /* ================= IMAGES ================= */

        .img-question{

            max-width:100%;
            max-height:180px;

            margin-top:8px;

            border-radius:6px;
        }

        .img-option{

            max-height:45px;

            display:block;

            margin-top:5px;
        }

        .img-explanation{

            max-width:100%;
            max-height:140px;

            margin-top:8px;

            border-radius:6px;
        }

        /* ================= OPTION ================= */

        .options-table{

            width:100%;

            border-collapse:separate;

            border-spacing:7px;

            margin-bottom:10px;
        }

        .option-cell{

            width:50%;

            vertical-align:top;
        }

        .option-card{

            border:1px solid #E2E8F0;

            border-radius:10px;

            background:white;

            padding:9px 10px;

            min-height:40px;
        }

        .option-card.correct{

            background:#ECFDF5;
            border-color:#22C55E;
        }

        .option-card.key{

            background:#F0FDF4;
            border-color:#86EFAC;
        }

        .option-inner{

            width:100%;
            border-collapse:collapse;
        }

        .option-label{

            width:30px;
            vertical-align:top;
        }

        .badge{

            display:inline-block;

            width:22px;
            height:22px;

            line-height:22px;

            text-align:center;

            border-radius:6px;

            border:1px solid #CBD5E1;

            font-weight:900;

            font-size:10px;
        }

        .option-card.correct .badge{

            background:#10B981;
            color:white;
            border-color:#10B981;
        }

        .option-card.key .badge{

            background:#86EFAC;
            color:#065F46;
            border-color:#86EFAC;
        }

        .option-text{

            font-size:11px;

            font-weight:700;
        }

        .status-label{

            display:inline-block;

            margin-left:6px;

            padding:2px 6px;

            border-radius:5px;

            font-size:8px;

            font-weight:900;

            text-transform:uppercase;

            background:#DCFCE7;

            color:#047857;
        }

        /* ================= BENAR SALAH ================= */

        .bs-table{

            width:100%;

            border-collapse:collapse;

            margin-bottom:12px;
        }

        .bs-table th{

            background:#F8FAFC;

            border:1px solid #E2E8F0;

            padding:8px;

            font-size:8px;

            text-transform:uppercase;
        }

        .bs-table td{

            border:1px solid #E2E8F0;

            padding:8px;

            vertical-align:top;
        }

        /* ================= PEMBAHASAN ================= */

        .explanation{

            margin-top:10px;

            background:#EFF6FF;

            border-left:4px solid #0052CC;

            border-radius:10px;

            padding:12px;
        }

        .explanation-title{

            color:#0052CC;

            font-size:9px;

            font-weight:900;

            text-transform:uppercase;

            margin-bottom:6px;
        }

    </style>

</head>

<body>

<table class="header-table">

    <tr>

        <td width="90">

            @if($logoBase64)
                <img src="{{ $logoBase64 }}" class="logo">
            @endif

        </td>

        <td class="school-info">

            <h1 class="title">
                Dokumen Soal Tryout
            </h1>

            <div class="subtitle">

                SDIT AL-IMAN • {{ strtoupper($tryout->title) }}

            </div>

        </td>

    </tr>

</table>


<div class="meta-box">

<table class="meta-table">

<tr>

<td class="meta-label">Kode Tryout</td>

<td class="meta-value">

{{ $tryout->code }}

</td>

<td class="meta-label">Mata Pelajaran</td>

<td class="meta-value">

{{ $tryout->subject }}

</td>

</tr>

<tr>

<td class="meta-label">Tanggal</td>

<td class="meta-value">

{{ $date }}

</td>

<td class="meta-label">Durasi</td>

<td class="meta-value">

{{ $tryout->duration }} Menit

</td>

</tr>

<tr>

<td class="meta-label">Jumlah Soal</td>

<td class="meta-value">

{{ $tryout->questions->count() }}

</td>

<td class="meta-label">Jenis Soal</td>

<td class="meta-value">

Pilihan Ganda • PG Kompleks • Benar/Salah

</td>

</tr>

</table>

</div>

{{-- ================= MULAI LOOP SOAL (Bagian 2 dimulai dari sini) ================= --}}
@foreach($tryout->questions as $index => $q)

@php

    $tipeSoal = $q->type ?? 'pilihan_ganda';

    $typeLabel = match($tipeSoal){
        'pilihan_ganda' => 'Pilihan Ganda',
        'ganda_kompleks' => 'Pilihan Ganda Kompleks',
        'benar_salah' => 'Benar / Salah',
        default => 'Pilihan Ganda'
    };

    /*
    |--------------------------------------------------------------------------
    | OPTIONS
    |--------------------------------------------------------------------------
    */

    $rawOptions = $q->options ?? [];

    if(is_string($rawOptions)){
        $decode = json_decode($rawOptions,true);

        if(json_last_error() === JSON_ERROR_NONE){
            $rawOptions = $decode;
        }else{
            $rawOptions = [];
        }
    }

    if(!is_array($rawOptions)){
        $rawOptions = [];
    }


    /*
    |--------------------------------------------------------------------------
    | CORRECT ANSWER
    |--------------------------------------------------------------------------
    */

    $correctAnswer = $q->correct_answer ?? [];

    if(is_string($correctAnswer)){

        $decode = json_decode($correctAnswer,true);

        if(json_last_error() === JSON_ERROR_NONE){
            $correctAnswer = $decode;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI OPTION
    |--------------------------------------------------------------------------
    */

    $alphabet = ['A','B','C','D','E','F'];

    $options = [];

    $i = 0;

    foreach($rawOptions as $key=>$opt){

        $label = is_numeric($key)
                    ? $alphabet[$i]
                    : strtoupper($key);

        $text = '';
        $image = null;

        if(is_array($opt)){

            $text = $opt['text']
                    ?? $opt['option_text']
                    ?? '';

            $image = $opt['image']
                    ?? $opt['option_image']
                    ?? null;

        }else{

            $text = $opt;

        }

        $options[] = [

            'label'=>$label,

            'text'=>$text,

            'image'=>$image

        ];

        $i++;

    }


    /*
    |--------------------------------------------------------------------------
    | PILIHAN GANDA / PG KOMPLEKS
    |--------------------------------------------------------------------------
    */

    $correctLabels = [];

    if($tipeSoal != 'benar_salah'){

        if(is_array($correctAnswer)){

            foreach($correctAnswer as $ans){

                $correctLabels[] = strtoupper(trim($ans));

            }

        }else{

            $correctLabels[] = strtoupper(trim($correctAnswer));

        }

    }


    /*
    |--------------------------------------------------------------------------
    | BENAR SALAH
    |--------------------------------------------------------------------------
    */

    $correctMap = [];

    if($tipeSoal == 'benar_salah'){

        foreach((array)$correctAnswer as $key=>$value){

            $correctMap[strtoupper($key)] = strtolower($value);

        }

    }

@endphp


<div class="question-card">

<table class="question-header">

<tr>

<td>

<span class="question-number">

SOAL {{ $index+1 }}

</span>

<span class="question-type {{ $tipeSoal }}">

{{ $typeLabel }}

</span>

</td>

</tr>

</table>

<div class="question-text">

{!! $q->question !!}

</div>


@if($q->question_image)

<img
    src="{{ public_path('storage/'.$q->question_image) }}"
    class="img-question">

@endif

{{-- ========================================================= --}}
{{-- PILIHAN GANDA & PILIHAN GANDA KOMPLEKS --}}
{{-- ========================================================= --}}

@if($tipeSoal != 'benar_salah')

<table class="options-table">

@foreach(collect($options)->chunk(2) as $chunk)

<tr>

@foreach($chunk as $opt)

@php

    $label = strtoupper($opt['label']);

    $isCorrect = in_array($label,$correctLabels);

@endphp

<td class="option-cell">

<div class="option-card {{ $isCorrect ? 'correct' : '' }}">

<table class="option-inner">

<tr>

<td class="option-label">

<span class="badge">

@if($tipeSoal == 'ganda_kompleks')

{!! $isCorrect ? '&#10003;' : '&#9744;' !!}

@else

{{ $label }}

@endif

</span>

</td>

<td>

<div class="option-text">

{!! $opt['text'] !!}

@if($isCorrect)

<span class="status-label">

@if($tipeSoal=='pilihan_ganda')

Kunci Jawaban

@else

Jawaban Benar

@endif

</span>

@endif

</div>


@if(!empty($opt['image']))

<img
src="{{ public_path('storage/'.$opt['image']) }}"
class="img-option">

@endif

</td>

</tr>

</table>

</div>

</td>

@endforeach


@if($chunk->count()==1)

<td class="option-cell"></td>

@endif

</tr>

@endforeach

</table>

@endif

{{-- ========================================================= --}}
{{-- BENAR / SALAH --}}
{{-- ========================================================= --}}

@if($tipeSoal == 'benar_salah')

<table class="bs-table">

<thead>

<tr>

<th style="text-align:left;">Pernyataan</th>

<th>Benar</th>

<th>Salah</th>

<th>Kunci</th>

</tr>

</thead>

<tbody>

@foreach($options as $opt)

@php

    $label = strtoupper($opt['label']);

    $correct = $correctMap[$label] ?? '';

@endphp

<tr>

<td>

<strong>{{ $label }}.</strong>

{!! $opt['text'] !!}

@if(!empty($opt['image']))

    <br>

    <img
        src="{{ public_path('storage/'.$opt['image']) }}"
        class="img-option">

@endif

</td>


<td style="text-align:center;">

@if($correct=='benar')

<span style="color:#16A34A;font-weight:bold;font-size:16px;">
&#10003;
</span>

@endif

</td>


<td style="text-align:center;">

@if($correct=='salah')

<span style="color:#DC2626;font-weight:bold;font-size:16px;">
&#10003;
</span>

@endif

</td>


<td style="text-align:center;">

@if($correct=='benar')

<span class="status-label">
Benar
</span>

@elseif($correct=='salah')

<span
class="status-label"
style="background:#FEE2E2;color:#B91C1C;">

Salah

</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

@endif
{{-- ========================================================= --}}
{{-- PEMBAHASAN --}}
{{-- ========================================================= --}}

@if(!empty($q->explanation))

<div class="explanation">

<div class="explanation-title">

Pembahasan

</div>

<div>

{!! $q->explanation !!}

</div>

@if($q->explanation_image)

<img

src="{{ public_path('storage/'.$q->explanation_image) }}"

class="img-explanation">

@endif

</div>

@endif

</div>
@endforeach

</body>

</html>
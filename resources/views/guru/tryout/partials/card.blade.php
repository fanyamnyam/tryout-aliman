@php
    \Carbon\Carbon::setLocale('id');
    $startTime = \Carbon\Carbon::parse($tryout->schedule);
    $endTime = $startTime->copy()->addMinutes($tryout->duration);
    $isPublished = $tryout->status === 'published';
    $isRunning = (now()->between($startTime, $endTime) && $isPublished);
    $isFinished = (now()->greaterThan($endTime) && $isPublished);

    // LOGIKA GAMBAR MAPEL (Disesuaikan dengan nama baru)
    $subjectImage = ($tryout->subject === 'Matematika' || $tryout->subject === 'MTK') ? 'emteka.png' : 'ipas.png';
@endphp

<div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-6 relative group hover:shadow-md transition-all h-full flex flex-col">
    
    {{-- STATUS BADGE --}}
    <div class="absolute top-6 right-6 z-10">
        @if($tryout->status === 'draft')
            <span class="bg-amber-50 text-amber-600 px-3 py-1 rounded-lg font-black text-[10px] uppercase tracking-wider">Draft</span>
        @elseif($isRunning)
            <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg font-black text-[10px] uppercase tracking-wider flex items-center gap-1 shadow-sm">
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Berjalan
            </span>
        @elseif($isFinished)
            <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-lg font-black text-[10px] uppercase tracking-wider border border-slate-200 shadow-sm">Selesai</span>
        @else
            <span class="bg-blue-50 text-[#0052CC] px-3 py-1 rounded-lg font-black text-[10px] uppercase tracking-wider shadow-sm">Terunggah</span>
        @endif
    </div>

    {{-- 🔥 REPRESENTASI GAMBAR MAPEL --}}
    <div class="absolute right-6 top-16 flex flex-col items-center">
        <img src="{{ asset('images/' . $subjectImage) }}" 
             alt="{{ $tryout->subject }}" 
             class="w-14 h-auto object-contain opacity-80 group-hover:opacity-100 transition-opacity">
    </div>

    {{-- KONTEN UTAMA --}}
    <div class="flex-1">
        <p class="text-[10px] font-bold text-slate-400 mb-1 uppercase tracking-tight">
            ID: {{ $tryout->code ?? 'TO-'.$tryout->id }}
        </p>
        
        {{-- 🔥 JUDUL & MATA PELAJARAN --}}
        <div class="mb-5 min-h-[4rem] pr-20">
            <h3 class="font-black text-slate-800 text-lg line-clamp-2 leading-tight mb-1.5">
                {{ $tryout->title }}
            </h3>
            <p class="text-[11px] font-bold text-[#0052CC] uppercase tracking-wider flex items-center gap-1.5">
                <i class="ph-fill ph-book-open text-sm"></i> {{ $tryout->subject }}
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
                {{ $tryout->duration }} Menit
            </div>
        </div>
    </div>

    {{-- INFO METADATA --}}
    @if(!$isRunning && !$isFinished)
        <div class="mb-4 space-y-1.5 px-1 border-t border-slate-50 pt-4">
            <div class="flex items-center gap-2 text-[10px] text-slate-400">
                <i class="ph-bold ph-user-circle text-sm"></i>
                <p>Dibuat oleh: <span class="font-bold text-slate-600">{{ $tryout->creator->name ?? 'Admin' }}</span></p>
            </div>
            <div class="flex items-center gap-2 text-[10px] text-slate-400">
                <i class="ph-bold ph-calendar-blank text-sm"></i>
                <p>Waktu buat: <span class="font-bold text-slate-600">{{ $tryout->created_at->translatedFormat('d M Y, H:i') }}</span></p>
            </div>
            <div class="flex items-center gap-2 text-[10px] text-slate-400">
                <i class="ph-bold ph-clock-counter-clockwise text-sm"></i>
                <p>Update: <span class="font-bold text-[#0052CC]">{{ $tryout->updated_at->diffForHumans() }}, {{ $tryout->updated_at->format('H:i') }}</span></p>
            </div>
        </div>
    @else
        <div class="mt-4 pb-4"></div>
    @endif

    {{-- FOOTER AKSI --}}
    <div class="flex items-center justify-between pt-4 border-t border-slate-50 mt-auto">
        <div class="flex gap-2">
            @if($isFinished)
                <a href="{{ route('guru.tryout.preview', $tryout->id) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all border border-emerald-100" title="Preview Soal">
                    <i class="ph-bold ph-eye"></i>
                </a>
            @elseif(!$isRunning)
                <a href="{{ route('guru.tryout.edit', $tryout->id) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-50 text-[#0052CC] hover:bg-[#0052CC] hover:text-white transition-all border border-blue-100" title="Edit Tryout">
                    <i class="ph-bold ph-pencil-simple"></i>
                </a>
            @endif

            {{-- 🔥 TAMBAHAN: Tombol Hentikan Tryout (Hanya muncul saat berjalan) --}}
            @if($isRunning)
                <button type="button" onclick="openStopModal(event, '{{ $tryout->id }}', '{{ $tryout->title }}')" 
                        class="w-9 h-9 flex items-center justify-center rounded-xl bg-amber-50 text-amber-500 hover:bg-amber-500 hover:text-white transition-all border border-amber-100" title="Hentikan Tryout">
                    <i class="ph-bold ph-stop"></i>
                </button>
            @endif

            {{-- Tombol Duplikat (Hanya muncul jika belum selesai / bukan histori) --}}
            @if(!$isFinished)
                <form action="{{ route('guru.tryout.duplicate', $tryout->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="w-9 h-9 flex items-center justify-center rounded-xl bg-purple-50 text-purple-600 hover:bg-purple-500 hover:text-white transition-all border border-purple-100" title="Duplikat Tryout">
                        <i class="ph-bold ph-copy"></i>
                    </button>
                </form>
            @endif

            {{-- Tombol Hapus: Selalu muncul --}}
            <button type="button" onclick="openDeleteModal(event, '{{ $tryout->id }}', '{{ $tryout->title }}')" 
                    class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all border border-red-100" title="Hapus Tryout">
                <i class="ph-bold ph-trash"></i>
            </button>
        </div>

        {{-- LINK SEBELAH KANAN --}}
        @if($isFinished)
            <a href="{{ route('guru.tryout.download', $tryout->id) }}" 
               @click="$dispatch('toast-event', 'Tryout {{ $tryout->title }} berhasil diunduh')" 
               class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline flex items-center gap-1.5 transition-all">
                Unduh Soal <i class="ph-bold ph-download-simple text-sm"></i>
            </a>
        @elseif($isRunning)
            <a href="{{ route('guru.tryout.preview', $tryout->id) }}" class="text-xs font-bold text-[#0052CC] hover:underline flex items-center gap-1">
                Preview Soal <i class="ph-bold ph-caret-right"></i>
            </a>
        @else
            <a href="{{ route('guru.tryout.questions', $tryout->id) }}" class="text-xs font-bold text-[#0052CC] hover:underline flex items-center gap-1">
                Kelola Soal <i class="ph-bold ph-caret-right"></i>
            </a>
        @endif
    </div>
</div>
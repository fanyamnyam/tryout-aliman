<x-app-layout>
    @section('title', 'Detail Monitoring')
<div class="h-[calc(100vh-80px)] overflow-y-auto bg-slate-50/50 pb-24">
    <div class="max-w-5xl mx-auto py-10 px-6">
        
        {{-- BACK BUTTON & HEADER --}}
        <a href="{{ route('guru.monitoring.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-[#0052CC] font-bold text-sm mb-6 transition-colors">
            <i class="ph-bold ph-arrow-left"></i> Kembali ke Monitoring
        </a>

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-600 p-4 rounded-xl font-bold border border-emerald-100 flex items-center gap-3">
                <i class="ph-fill ph-check-circle text-xl"></i> {{ session('success') }}
            </div>
        @endif

        {{-- PROFIL & STATISTIK --}}
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm mb-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-3xl bg-blue-600 text-white flex items-center justify-center text-3xl font-black shadow-xl shadow-blue-100 shrink-0">
                    {{ substr($student->name, 0, 1) }}
                </div>
                <div>
                    <h1 class="text-2xl font-black text-slate-800">{{ $student->name }}</h1>
                    <p class="text-slate-500 font-medium">{{ $student->email }} • Kelas {{ $student->class ?? '-' }}</p>
                </div>
            </div>
            
            <div class="flex gap-4">
                <div class="text-center px-6 border-r border-slate-100">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Rata-Rata</p>
                    <p class="text-xl font-black text-[#0052CC]">{{ $stats['avg_score'] }}</p>
                </div>
                <div class="text-center px-6 border-r border-slate-100">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tertinggi</p>
                    <p class="text-xl font-black text-emerald-500">{{ $stats['high_score'] }}</p>
                </div>
                <div class="text-center px-6">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Ujian</p>
                    <p class="text-xl font-black text-slate-800">{{ $stats['total_tryout'] }}</p>
                </div>
            </div>
        </div>

        {{-- 🔥 KOMENTAR KESELURUHAN --}}
        <div class="bg-amber-50/50 p-6 rounded-[24px] border border-amber-100 mb-10">
            <h2 class="text-sm font-black text-amber-800 mb-3 flex items-center gap-2">
                <i class="ph-fill ph-star"></i> Catatan Evaluasi Keseluruhan (Guru)
            </h2>
            <form action="{{ route('guru.monitoring.overall-comment', $student->id) }}" method="POST">
                @csrf
                <textarea name="comment" rows="2" placeholder="Berikan catatan evaluasi, pujian, atau motivasi untuk siswa ini secara keseluruhan..." 
                          class="w-full bg-white border border-amber-200 rounded-xl p-4 text-sm focus:ring-amber-500 focus:border-amber-500">{{ $student->overall_comment }}</textarea>
                <div class="flex justify-end mt-3">
                    <button type="submit" class="bg-amber-500 text-white px-5 py-2 rounded-xl font-bold text-xs hover:bg-amber-600 transition">
                        Kirim Komentar
                    </button>
                </div>
            </form>
        </div>

        {{-- RIWAYAT TRYOUT SISWA & FILTER MAPEL --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 px-2 gap-4">
            <h2 class="text-lg font-black text-slate-800">Riwayat Ujian & Pembahasan</h2>
            
            <form action="{{ route('guru.monitoring.student-detail', $student->id) }}" method="GET" id="filterMapelForm" class="flex items-center gap-2">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mr-1">Filter Mapel:</span>
                <select name="subject" onchange="document.getElementById('filterMapelForm').submit()" 
                        class="bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:ring-[#0052CC] focus:border-[#0052CC] block w-40 p-2 px-4 font-bold shadow-sm">
                    <option value="Semua">Semua Mapel</option>
                    <option value="Bahasa Indonesia" {{ ($subjectFilter ?? 'Semua') === 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                    <option value="MTK" {{ ($subjectFilter ?? 'Semua') === 'MTK' ? 'selected' : '' }}>Matematika</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-4">
            @forelse($results as $res)
                <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm transition-all flex flex-col gap-4 hover:border-blue-200">
                    
                    {{-- INFO TRYOUT ATAS --}}
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center">
                                <i class="ph-bold ph-file-text text-2xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">{{ $res->tryout->title }}</p>
                                <p class="text-xs text-slate-500 font-medium">{{ $res->tryout->subject }} • {{ $res->updated_at->translatedFormat('d M Y, H:i') }} WIB</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-6">
                            <div class="text-center">
                                <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-1">Skor</p>
                                <span class="text-lg font-black {{ $res->score >= 70 ? 'text-emerald-500' : 'text-amber-500' }}">
                                    {{ $res->score }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('guru.monitoring.result', $res->id) }}" target="_blank" 
                                   class="bg-blue-50 text-[#0052CC] border border-blue-100 px-4 py-2 rounded-xl font-bold text-xs hover:bg-[#0052CC] hover:text-white transition-all flex items-center gap-2">
                                    <i class="ph-bold ph-eye"></i> Hasil Siswa
                                </a>
                                <a href="{{ route('guru.monitoring.download-result', $res->id) }}" target="_blank" 
                                   class="bg-emerald-50 text-emerald-600 border border-emerald-100 px-4 py-2 rounded-xl font-bold text-xs hover:bg-emerald-600 hover:text-white transition-all flex items-center gap-2">
                                    <i class="ph-bold ph-download-simple"></i> Unduh
                                </a>
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100 my-2">

                    {{-- 🔥 KOMENTAR PER TRYOUT --}}
                    <form action="{{ route('guru.monitoring.result-comment', $res->id) }}" method="POST" class="w-full">
                        @csrf
                        <div class="flex flex-col md:flex-row gap-3">
                            <textarea name="comment" rows="1" placeholder="Beri komentar khusus untuk hasil tryout ini..." 
                                      class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-[#0052CC] focus:border-[#0052CC] text-slate-600">{{ $res->teacher_comment }}</textarea>
                            <button type="submit" class="bg-slate-800 text-white px-5 py-3 rounded-xl font-bold text-xs hover:bg-slate-900 transition-all shrink-0">
                                Kirim
                            </button>
                        </div>
                    </form>

                </div>
            @empty
                <div class="bg-white py-16 rounded-[32px] border border-slate-100 text-center shadow-sm">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                        <i class="ph-fill ph-magnifying-glass text-3xl"></i>
                    </div>
                    <p class="text-slate-500 font-bold">Data tidak ditemukan.</p>
                    <p class="text-slate-400 text-xs mt-1">Siswa belum mengerjakan tryout untuk filter ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
</x-app-layout>
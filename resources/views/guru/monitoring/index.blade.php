<x-app-layout>
    @section('title', 'Monitoring Tryout')
<div class="h-[calc(100vh-80px)] overflow-y-auto bg-slate-50/50 pb-24">
    <div class="max-w-6xl mx-auto py-10 px-6">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-3xl font-black text-[#0052CC] tracking-tight mb-2">Monitoring Hasil Siswa</h1>
            <p class="text-sm font-medium text-slate-500">Pantau perolehan nilai dan progres ujian seluruh siswa secara real-time.</p>
        </div>

        {{-- KARTU STATISTIK --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#0052CC] flex items-center justify-center shrink-0">
                    <i class="ph-fill ph-users text-3xl"></i>
                </div>
                <div>
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Total Partisipan</p>
                    <p class="text-2xl font-black text-slate-800">{{ $totalParticipants }} <span class="text-sm font-bold text-slate-400">Siswa</span></p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0">
                    <i class="ph-fill ph-chart-polar text-3xl"></i>
                </div>
                <div>
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Rata-rata Nilai</p>
                    <p class="text-2xl font-black text-slate-800">{{ number_format($avgScore, 1) }}</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                    <i class="ph-fill ph-check-square-offset text-3xl"></i>
                </div>
                <div>
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Total Pengerjaan</p>
                    <p class="text-2xl font-black text-slate-800">{{ $totalSubmissions }} <span class="text-sm font-bold text-slate-400">Ujian</span></p>
                </div>
            </div>
        </div>

        {{-- FILTER SECTION --}}
        <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-slate-800 font-bold">
                <i class="ph-bold ph-funnel text-lg text-[#0052CC]"></i> Filter Data
            </div>
            
            <form action="{{ route('guru.monitoring.index') }}" method="GET" id="filterForm" class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
    
            {{-- Dropdown Kelas --}}
            <select name="class" onchange="document.getElementById('filterForm').submit()" 
                    class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-[#0052CC] focus:border-[#0052CC] block w-full sm:w-64 p-2.5 font-medium">
                <option value="Semua">Semua Kelas</option>
                @foreach($classes as $c)
                    <option value="{{ $c }}" {{ $classFilter == $c ? 'selected' : '' }}>
                        Kelas {{ $c }}
                    </option>
                @endforeach
            </select>

            {{-- Dropdown Tryout --}}
            <select name="tryout_id" onchange="document.getElementById('filterForm').submit()" 
                    class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-[#0052CC] focus:border-[#0052CC] block w-full sm:w-64 p-2.5 font-medium">
                <option value="Semua">Semua Tryout</option>
                @foreach($tryouts as $t)
                    <option value="{{ $t->id }}" {{ $tryoutFilter == $t->id ? 'selected' : '' }}>
                        {{ $t->title }}
                    </option>
                @endforeach
            </select>

            {{-- Dropdown Mapel --}}
            <select name="subject" onchange="document.getElementById('filterForm').submit()" 
                    class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-[#0052CC] focus:border-[#0052CC] block w-full sm:w-40 p-2.5 font-medium">
                <option value="Semua">Semua Mapel</option>
                <option value="Bahasa Indonesia" {{ $subjectFilter === 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                <option value="MTK" {{ $subjectFilter === 'MTK' ? 'selected' : '' }}>Matematika</option>
            </select>
        </form>
        </div>

        {{-- TABEL HASIL SISWA --}}
        <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm overflow-hidden mb-36">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Siswa</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tryout & Mapel</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Waktu Submit</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Benar / Total</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Skor Akhir</th>
                            <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($results as $res)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-8 py-4">
                                    <a href="{{ route('guru.monitoring.student-detail', $res->user_id) }}" class="group flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-50 text-[#0052CC] flex items-center justify-center font-bold group-hover:bg-[#0052CC] group-hover:text-white transition-all">
                                            {{ substr($res->user->name ?? '?', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm group-hover:text-[#0052CC] transition-colors">
                                                {{ $res->user->name ?? 'Siswa Dihapus' }}
                                            </p>
                                            <p class="text-xs text-slate-400 font-medium">
                                                {{ $res->user->class ? 'Kelas ' . $res->user->class : 'Tanpa Kelas' }}
                                            </p>
                                        </div>
                                    </a>
                                </td>
                                <td class="px-8 py-4">
                                    <p class="font-bold text-slate-700 text-sm mb-0.5">{{ $res->tryout->title ?? 'Tryout Dihapus' }}</p>
                                    <span class="inline-block px-2 py-0.5 bg-slate-100 text-slate-500 rounded text-[10px] font-black uppercase tracking-wider border border-slate-200">
                                        {{ $res->tryout->subject ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-8 py-4 text-center text-xs font-medium text-slate-500">
                                    {{ $res->updated_at->translatedFormat('d M Y') }} <br>
                                    <span class="text-[10px] font-bold text-slate-400">{{ $res->updated_at->format('H:i') }} WIB</span>
                                </td>
                                <td class="px-8 py-4 text-center">
                                    <span class="text-sm font-bold text-slate-700">{{ $res->correct_answers }}</span> 
                                    <span class="text-xs text-slate-400">/ {{ $res->total_questions }}</span>
                                </td>
                                <td class="px-8 py-4 text-center">
                                    <span class="inline-flex items-center justify-center px-4 py-1.5 rounded-xl font-black text-sm {{ $res->score >= 70 ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-amber-50 text-amber-600 border border-amber-100' }}">
                                        {{ $res->score }}
                                    </span>
                                </td>
                                <td class="px-8 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('guru.monitoring.result', $res->id) }}" target="_blank" title="Lihat Hasil & Pembahasan" class="p-2 bg-blue-50 text-[#0052CC] hover:bg-[#0052CC] hover:text-white rounded-xl font-bold text-xs border border-blue-100 transition-all flex items-center gap-1.5 px-3">
                                            <i class="ph-bold ph-eye text-sm"></i> Lihat
                                        </a>
                                        <a href="{{ route('guru.monitoring.download-result', $res->id) }}" target="_blank" title="Unduh Laporan PDF" class="p-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-xl font-bold text-xs border border-emerald-100 transition-all flex items-center gap-1.5 px-3">
                                            <i class="ph-bold ph-download-simple text-sm"></i> Unduh
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-8 py-20 text-center">
                                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-50 text-slate-300 mb-4 border-2 border-dashed border-slate-200">
                                        <i class="ph-fill ph-users-three text-4xl"></i>
                                    </div>
                                    <p class="text-slate-500 text-sm font-bold">Belum ada data pengerjaan.</p>
                                    <p class="text-slate-400 text-xs mt-1">Siswa belum menyelesaikan tryout atau filter tidak ditemukan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
</x-app-layout>
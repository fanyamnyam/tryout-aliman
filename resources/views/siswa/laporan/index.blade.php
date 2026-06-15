<x-app-layout>
{{-- 🔥 WRAPPER UTAMA: Alpine.js mengelola status 'Sudah Dibaca' di sini --}}
<div class="h-[calc(100vh-80px)] overflow-y-auto bg-slate-50/50 pb-24"
     x-data="{ 
        openInbox: false, 
        {{-- Mengambil data dari memori browser siswa --}}
        readNotifs: JSON.parse(localStorage.getItem('read_notifs_{{ auth()->id() }}') || '[]'),
        
        {{-- Fungsi menandai pesan sudah dibaca --}}
        markAsRead(id) {
            if (!this.readNotifs.includes(id)) {
                this.readNotifs.push(id);
                localStorage.setItem('read_notifs_{{ auth()->id() }}', JSON.stringify(this.readNotifs));
            }
        },

        {{-- Fungsi klik baris: Tandai baca lalu pindah halaman --}}
        goToResult(url, id) {
            this.markAsRead(id);
            window.location.href = url;
        }
     }">
    
    <div class="max-w-5xl mx-auto py-10 px-6">

        {{-- HEADER & INBOX SYSTEM --}}
        <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-[#0052CC] tracking-tight mb-2">Laporan Hasil Belajar</h1>
                <p class="text-sm font-medium text-slate-500">Pantau grafik perkembangan nilaimu dan unduh pembahasan di sini.</p>
            </div>

            {{-- 🔥 INBOX DROPDOWN --}}
            <div class="relative">
                @php
                    $hasOverall = !empty(auth()->user()->overall_comment);
                    $tryoutComments = $history->whereNotNull('teacher_comment');
                    
                    // Kumpulkan semua ID notifikasi yang tersedia
                    $allNotifIds = [];
                    if($hasOverall) $allNotifIds[] = 'overall';
                    foreach($tryoutComments as $tc) $allNotifIds[] = 'to_' . $tc->id;
                @endphp

                <button @click="openInbox = !openInbox" 
                        class="bg-white border border-slate-200 text-slate-600 w-12 h-12 rounded-xl flex items-center justify-center shadow-sm hover:bg-slate-50 hover:text-[#0052CC] transition-all relative z-20">
                    <i class="ph-bold ph-tray text-xl"></i>
                    
                    {{-- Badge Angka: Hanya menghitung yang BELUM ada di readNotifs --}}
                    <template x-if="readNotifs.filter(id => @json($allNotifIds).includes(id)).length < {{ count($allNotifIds) }}">
                        <span class="absolute -top-1 -right-1 flex h-5 w-5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-5 w-5 bg-rose-500 text-white text-[10px] font-black items-center justify-center border-2 border-white" 
                                  x-text="{{ count($allNotifIds) }} - readNotifs.filter(id => @json($allNotifIds).includes(id)).length">
                            </span>
                        </span>
                    </template>
                </button>
                
                {{-- CARD POPUP (DROPDOWN) --}}
                <div x-show="openInbox" 
                     @click.away="openInbox = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     class="absolute right-0 mt-3 w-80 bg-white border border-slate-100 rounded-[24px] shadow-2xl z-[100] overflow-hidden"
                     x-cloak>
                    
                    <div class="p-5 border-b border-slate-50 bg-slate-50/50">
                        <h3 class="text-sm font-black text-slate-800 flex items-center gap-2">
                            <i class="ph-fill ph-chat-centered-dots text-[#0052CC]"></i> 
                            Notifikasi
                        </h3>
                    </div>

                    <div class="max-h-[350px] overflow-y-auto">
                        {{-- 1. Pesan Keseluruhan --}}
                        @if($hasOverall)
                            <a href="{{ route('siswa.dashboard') }}" 
                               @click="markAsRead('overall')"
                               :class="readNotifs.includes('overall') ? 'bg-white' : 'bg-blue-50/50'"
                               class="block p-4 border-b border-slate-50 hover:bg-blue-50 transition-colors">
                                <p class="text-[9px] font-black text-amber-600 uppercase tracking-widest mb-1">Evaluasi Umum</p>
                                <p class="text-xs text-slate-600 italic line-clamp-2">"{{ auth()->user()->overall_comment }}"</p>
                            </a>
                        @endif

                        {{-- 2. Pesan per Tryout --}}
                        @forelse($tryoutComments as $tc)
                            @php $tcId = 'to_' . $tc->id; @endphp
                            <a href="{{ route('siswa.tryout.result', $tc->tryout_id) }}#komentar-guru" 
                               @click="markAsRead('{{ $tcId }}')"
                               :class="readNotifs.includes('{{ $tcId }}') ? 'bg-white' : 'bg-blue-50/50'"
                               class="block p-4 border-b border-slate-50 hover:bg-blue-50 transition-colors group">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="text-[9px] font-black text-[#0052CC] uppercase tracking-widest">{{ $tc->tryout->subject }}</p>
                                    <span class="text-[8px] text-slate-400 font-bold">{{ $tc->updated_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-[11px] font-bold text-slate-800 mb-1">{{ $tc->tryout->title }}</p>
                                <p class="text-xs text-slate-500 line-clamp-2 italic">"{{ $tc->teacher_comment }}"</p>
                            </a>
                        @empty
                            @if(!$hasOverall)
                                <div class="p-10 text-center text-slate-300">
                                    <p class="text-xs font-bold">Belum ada pesan baru</p>
                                </div>
                            @endif
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- GRAFIK PERKEMBANGAN --}}
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm mb-8">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0052CC] flex items-center justify-center">
                        <i class="ph-fill ph-trend-up text-xl"></i>
                    </div>
                    <h2 class="text-lg font-black text-slate-800">Grafik Nilai</h2>
                </div>
                <span class="bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-xl text-[11px] font-black uppercase tracking-widest border border-emerald-100">
                    {{ count($history) }} Selesai
                </span>
            </div>
            <div class="relative h-80 w-full">
                <canvas id="progressChart"></canvas>
            </div>
        </div>

        {{-- FITUR FILTER MATA PELAJARAN --}}
        <div class="mb-8">
            <form action="{{ route('siswa.laporan.index') }}" method="GET" id="filterForm" class="flex flex-wrap items-center gap-3">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mr-2">Filter Mapel:</span>
                @foreach(['Semua', 'Bahasa Indonesia', 'MTK'] as $mapel)
                    <label class="cursor-pointer group">
                        <input type="radio" name="subject" value="{{ $mapel }}" class="hidden" onchange="this.form.submit()" {{ $subjectFilter === $mapel ? 'checked' : '' }}>
                        <div class="px-5 py-2 rounded-full text-xs font-black tracking-widest uppercase transition-all duration-300 {{ $subjectFilter === $mapel ? 'bg-slate-800 text-white shadow-md' : 'bg-white text-slate-400 border border-slate-200 group-hover:bg-slate-100' }}">
                            {{ $mapel === 'MTK' ? 'Matematika' : ($mapel === 'Semua' ? 'Semua Mapel' : $mapel) }}
                        </div>
                    </label>
                @endforeach
            </form>
        </div>

        {{-- RIWAYAT DETAIL & UNDUH PEMBAHASAN --}}
        <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-slate-100">
                <h2 class="text-lg font-black text-slate-800">Riwayat & Unduh Pembahasan</h2>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            <th class="px-8 py-4">Nama Tryout</th>
                            <th class="px-8 py-4 text-center">Tanggal Ujian</th>
                            <th class="px-8 py-4 text-center">Skor</th>
                            <th class="px-8 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($history as $h)
                            @php $notifId = 'to_' . $h->id; @endphp
                            {{-- 🔥 BARIS BISA DIKLIK: Berubah warna jika belum dibaca --}}
                            <tr @click="goToResult('{{ route('siswa.tryout.result', $h->tryout_id) }}{{ $h->teacher_comment ? '#komentar-guru' : '' }}', '{{ $notifId }}')"
                                :class="!readNotifs.includes('{{ $notifId }}') && {{ $h->teacher_comment ? 'true' : 'false' }} ? 'bg-blue-50/50 hover:bg-blue-50' : 'hover:bg-slate-50/50'"
                                class="cursor-pointer transition-colors group">
                                
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        {{-- 🔥 TITIK BIRU: Hilang jika sudah dibaca --}}
                                        @if($h->teacher_comment)
                                            <div x-show="!readNotifs.includes('{{ $notifId }}')" 
                                                 class="w-2.5 h-2.5 rounded-full bg-[#0052CC] shadow-[0_0_8px_rgba(0,82,204,0.6)] shrink-0">
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm mb-0.5 group-hover:text-[#0052CC] transition-colors">{{ $h->tryout->title }}</p>
                                            <p class="text-xs text-slate-500 font-medium">{{ $h->tryout->subject }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-center text-sm font-medium text-slate-600">
                                    {{ $h->updated_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg font-black text-sm {{ $h->score >= 70 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                        {{ $h->score }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <div class="px-4 py-2 bg-white border border-slate-200 text-[#0052CC] rounded-xl font-bold text-xs group-hover:bg-[#0052CC] group-hover:text-white transition-all flex items-center gap-1.5 shadow-sm">
                                            <i class="ph-bold ph-eye"></i> <span class="hidden sm:inline">Lihat</span>
                                        </div>
                                        
                                        {{-- 🔥 Tombol Unduh: Sekarang berwarna hijau dengan teks "Unduh" --}}
                                        <a href="{{ route('siswa.tryout.download-result', $h->tryout_id) }}" 
                                        target="_blank"
                                        @click.stop 
                                        class="px-4 py-2 bg-emerald-50 text-emerald-600 rounded-xl font-bold text-xs hover:bg-emerald-600 hover:text-white border border-emerald-200 transition-all flex items-center gap-2 shadow-sm"
                                        title="Unduh PDF Pembahasan">
                                            <i class="ph-bold ph-download-simple"></i>
                                            <span>Unduh</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-8 py-16 text-center text-slate-400 font-bold">Belum ada riwayat ujian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT UNTUK CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('progressChart').getContext('2d');
        const labels = {!! json_encode($chartLabels) !!};
        const dataScores = {!! json_encode($chartScores) !!};
        
        let chartColor = '#0f172a';
        let chartBg = 'rgba(15, 23, 42, 0.1)';
        const currentFilter = '{{ $subjectFilter }}';
        
        if(currentFilter === 'Bahasa Indonesia') chartColor = '#10b981';
        else if (currentFilter === 'MTK') chartColor = '#0052CC';

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Skor',
                    data: dataScores,
                    borderColor: chartColor,
                    backgroundColor: chartBg,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: chartColor,
                    pointRadius: 5,
                    fill: true,
                    tension: 0.4 
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
</x-app-layout>
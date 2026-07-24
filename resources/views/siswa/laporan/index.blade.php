<x-app-layout>
    @section('title', 'Laporan Nilai')
{{-- 🔥 WRAPPER UTAMA --}}
<div class="h-[calc(100vh-80px)] overflow-y-auto bg-slate-50/50 pb-24"
     x-data="{ 
        openInbox: false, 
        showLockModal: false, 
        readNotifs: JSON.parse(localStorage.getItem('read_notifs_{{ auth()->id() }}') || '[]'),
        markAsRead(id) {
            if (!this.readNotifs.includes(id)) {
                this.readNotifs.push(id);
                localStorage.setItem('read_notifs_{{ auth()->id() }}', JSON.stringify(this.readNotifs));
            }
        },
        goToResult(url, id, isLocked) {
            if(isLocked) { this.showLockModal = true; return; }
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

            {{-- INBOX DROPDOWN --}}
            <div class="relative">
                @php
                    $hasOverall = !empty(auth()->user()->overall_comment);
                    $tryoutComments = $history->whereNotNull('teacher_comment');
                    $allNotifIds = [];
                    if($hasOverall) $allNotifIds[] = 'overall';
                    foreach($tryoutComments as $tc) $allNotifIds[] = 'to_' . $tc->id;
                @endphp

                <button @click="openInbox = !openInbox" 
                        class="bg-white border border-slate-200 text-slate-600 w-12 h-12 rounded-xl flex items-center justify-center shadow-sm hover:bg-slate-50 hover:text-[#0052CC] transition-all relative z-20">
                    <i class="ph-bold ph-tray text-xl"></i>
                    <template x-if="readNotifs.filter(id => @json($allNotifIds).includes(id)).length < {{ count($allNotifIds) }}">
                        <span class="absolute -top-1 -right-1 flex h-5 w-5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-5 w-5 bg-rose-500 text-white text-[10px] font-black items-center justify-center border-2 border-white" 
                                  x-text="{{ count($allNotifIds) }} - readNotifs.filter(id => @json($allNotifIds).includes(id)).length">
                            </span>
                        </span>
                    </template>
                </button>
                
                {{-- CARD POPUP --}}
                <div x-show="openInbox" @click.outside="openInbox = false" x-transition class="absolute right-0 mt-3 w-80 bg-white border border-slate-100 rounded-[24px] shadow-2xl z-[100] overflow-hidden" x-cloak>
                    <div class="p-5 border-b border-slate-50 bg-slate-50/50">
                        <h3 class="text-sm font-black text-slate-800 flex items-center gap-2">
                            <i class="ph-fill ph-chat-centered-dots text-[#0052CC]"></i> Notifikasi
                        </h3>
                    </div>
                    <div class="max-h-[350px] overflow-y-auto">
                        @if($hasOverall)
                            <a href="{{ route('siswa.dashboard') }}" @click="markAsRead('overall')" :class="readNotifs.includes('overall') ? 'bg-white' : 'bg-blue-50/50'" class="block p-4 border-b border-slate-50 hover:bg-blue-50 transition-colors">
                                <p class="text-[9px] font-black text-amber-600 uppercase tracking-widest mb-1">Evaluasi Umum</p>
                                <p class="text-xs text-slate-600 italic line-clamp-2">"{{ auth()->user()->overall_comment }}"</p>
                            </a>
                        @endif
                        @forelse($tryoutComments as $tc)
                            @php $tcId = 'to_' . $tc->id; @endphp
                            <a href="{{ route('siswa.tryout.result', $tc->tryout_id) }}#komentar-guru" @click="markAsRead('{{ $tcId }}')" :class="readNotifs.includes('{{ $tcId }}') ? 'bg-white' : 'bg-blue-50/50'" class="block p-4 border-b border-slate-50 hover:bg-blue-50 transition-colors">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="text-[9px] font-black text-[#0052CC] uppercase tracking-widest">{{ $tc->tryout->subject }}</p>
                                    <span class="text-[8px] text-slate-400 font-bold">{{ $tc->updated_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-[11px] font-bold text-slate-800 mb-1">{{ $tc->tryout->title }}</p>
                                <p class="text-xs text-slate-500 line-clamp-2 italic">"{{ $tc->teacher_comment }}"</p>
                            </a>
                        @empty
                            @if(!$hasOverall)<div class="p-10 text-center text-slate-300"><p class="text-xs font-bold">Belum ada pesan baru</p></div>@endif
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- GRAFIK --}}
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm mb-8">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0052CC] flex items-center justify-center"><i class="ph-fill ph-trend-up text-xl"></i></div>
                    <h2 class="text-lg font-black text-slate-800">Grafik Nilai</h2>
                </div>
            </div>
            <div class="relative h-80 w-full"><canvas id="progressChart"></canvas></div>
        </div>

        {{-- FILTER --}}
        <div class="mb-8">
            <form action="{{ route('siswa.laporan.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mr-2">Filter Mapel:</span>
                @foreach(['Semua', 'Bahasa Indonesia', 'MTK'] as $mapel)
                    <label class="cursor-pointer group">
                        <input type="radio" name="subject" value="{{ $mapel }}" class="hidden" onchange="this.form.submit()" {{ $subjectFilter === $mapel ? 'checked' : '' }}>
                        <div class="px-5 py-2 rounded-full text-xs font-black tracking-widest uppercase transition-all {{ $subjectFilter === $mapel ? 'bg-slate-800 text-white' : 'bg-white text-slate-400 border border-slate-200' }}">{{ $mapel === 'MTK' ? 'Matematika' : ($mapel === 'Semua' ? 'Semua Mapel' : $mapel) }}</div>
                    </label>
                @endforeach
            </form>
        </div>

        {{-- RIWAYAT & UNDUH --}}
        <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm overflow-hidden mb-24">
            <div class="p-8 border-b border-slate-100"><h2 class="text-lg font-black text-slate-800">Riwayat & Unduh Pembahasan</h2></div>
            <div class="overflow-x-auto w-full">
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
                            @php 
                                $notifId = 'to_' . $h->id;
                                $endTime = \Carbon\Carbon::parse($h->tryout->schedule)->addMinutes($h->tryout->duration);
                                $isAvailable = now()->greaterThanOrEqualTo($endTime);
                            @endphp
                            <tr @click="goToResult('{{ route('siswa.tryout.result', $h->tryout_id) }}', '{{ $notifId }}', {{ $isAvailable ? 'false' : 'true' }})"
                                class="cursor-pointer transition-colors group {{ $isAvailable ? 'hover:bg-slate-50/50' : 'opacity-70 cursor-not-allowed' }}">
                                
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        @if($h->teacher_comment)<div x-show="!readNotifs.includes('{{ $notifId }}')" class="w-2.5 h-2.5 rounded-full bg-[#0052CC] shrink-0"></div>@endif
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm mb-0.5">{{ $h->tryout->title }}</p>
                                            <p class="text-xs text-slate-500 font-medium">{{ $h->tryout->subject }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-center text-sm font-medium text-slate-600">{{ $h->updated_at->translatedFormat('d M Y') }}</td>
                                <td class="px-8 py-5 text-center">
                                    <span class="inline-flex px-3 py-1 rounded-lg font-black text-sm {{ $h->score >= 70 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">{{ $h->score }}</span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    @if($isAvailable)
                                        <div class="flex items-center justify-end gap-2">
                                            <div class="px-4 py-2 bg-white border border-slate-200 text-[#0052CC] rounded-xl font-bold text-xs group-hover:bg-[#0052CC] group-hover:text-white transition-all shadow-sm">Lihat</div>
                                            <a href="{{ route('siswa.tryout.download-result', $h->tryout_id) }}" target="_blank" @click.stop class="px-4 py-2 bg-emerald-50 text-emerald-600 rounded-xl font-bold text-xs hover:bg-emerald-600 hover:text-white border border-emerald-200 transition-all flex items-center gap-2">Unduh</a>
                                        </div>
                                    @else
                                        <div class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-2 rounded-xl inline-block">
                                            Tersedia setelah ujian selesai
                                        </div>
                                    @endif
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

    {{-- CUSTOM MODAL LOCK --}}
    <div x-show="showLockModal" @click="showLockModal = false" x-cloak class="fixed inset-0 z-[200] flex items-center justify-center p-6" x-transition>
        <div @click.stop class="bg-white rounded-[24px] p-8 max-w-sm w-full shadow-2xl text-center border border-slate-100">
            <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ph-fill ph-lock text-3xl"></i>
            </div>
            <h3 class="font-black text-slate-800 text-lg mb-2">Ujian Belum Selesai</h3>
            <p class="text-sm text-slate-500 mb-6">Hasil pembahasan dan skor detail akan otomatis tersedia setelah durasi ujian berakhir.</p>
            <button @click="showLockModal = false" class="w-full bg-slate-800 text-white font-bold py-3 rounded-xl hover:bg-slate-900 transition-all">Mengerti</button>
        </div>
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm -z-10" @click="showLockModal = false"></div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('progressChart').getContext('2d');
        const labels = {!! json_encode($chartLabels) !!};
        const dataScores = {!! json_encode($chartScores) !!};
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Skor',
                    data: dataScores,
                    borderColor: '#0052CC',
                    backgroundColor: 'rgba(0, 82, 204, 0.1)',
                    borderWidth: 3,
                    tension: 0.4 
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });
    });
</script>
</x-app-layout>
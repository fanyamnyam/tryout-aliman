<x-app-layout>
    <div class="max-w-7xl mx-auto pb-12">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="font-black text-3xl text-[#0052CC] leading-tight">
                Dashboard Guru
            </h1>
            <p class="text-slate-500 mt-1 font-medium">
                Pantau tryout dan perkembangan rata-rata nilai siswa.
            </p>
        </div>

        {{-- CARD GRID (1 Baris = 4 Kolom di layar besar) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            {{-- TRYOUT TERUNGGAH --}}
            <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm 
                        hover:shadow-xl hover:-translate-y-1 transition-all duration-500 group">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-16 h-16 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/login.png') }}" class="w-full h-full object-contain transform group-hover:rotate-6 transition">
                    </div>
                    <div class="text-right">
                        <h3 class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Tryout Terunggah</h3>
                        <span class="text-4xl font-black text-slate-800 tracking-tighter">{{ $uploaded ?? 0 }}</span>
                    </div>
                </div>
                <a href="{{ route('guru.tryout.index') }}" class="flex items-center justify-between text-blue-600 font-bold text-xs hover:text-blue-700">
                    <span>Lihat Tryout</span>
                    <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>

            {{-- TRYOUT BERJALAN --}}
            <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm 
                        hover:shadow-xl hover:-translate-y-1 transition-all duration-500 group">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-16 h-16">
                        <img src="{{ asset('images/guru.png') }}" class="w-full h-full object-contain transform group-hover:rotate-6 transition">
                    </div>
                    <div class="text-right">
                        <h3 class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Tryout Berjalan</h3>
                        <span class="text-4xl font-black text-slate-800 tracking-tighter">{{ $ongoing ?? 0 }}</span>
                    </div>
                </div>
                <a href="{{ route('guru.tryout.index') }}" class="flex items-center justify-between text-indigo-600 font-bold text-xs hover:text-indigo-700">
                    <span>Pantau Tryout Berjalan</span>
                    <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>

            {{-- DRAFT TRYOUT --}}
            <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm 
                        hover:shadow-xl hover:-translate-y-1 transition-all duration-500 group">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-16 h-16">
                        <img src="{{ asset('images/draft.png') }}" class="w-full h-full object-contain transform group-hover:rotate-6 transition">
                    </div>
                    <div class="text-right">
                        <h3 class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Draft Tryout</h3>
                        <span class="text-4xl font-black text-slate-800 tracking-tighter">{{ $draft ?? 0 }}</span>
                    </div>
                </div>
                <button class="flex w-full items-center justify-between text-rose-600 font-bold text-xs hover:text-rose-700">
                    <span>Kelola Draft</span>
                    <i class="ph-bold ph-arrow-right"></i>
                </button>
            </div>

            {{-- RATA-RATA NILAI --}}
            <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm 
                        hover:shadow-xl hover:-translate-y-1 transition-all duration-500 group">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-16 h-16">
                        <img src="{{ asset('images/orangtua.png') }}" class="w-full h-full object-contain transform group-hover:rotate-6 transition">
                    </div>
                    <div class="text-right">
                        <h3 class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Rata-rata Nilai</h3>
                        <span class="text-4xl font-black text-slate-800 tracking-tighter">{{ $avg ?? '-' }}</span>
                    </div>
                </div>
                <a href="{{ route('guru.monitoring.index') }}" class="flex items-center justify-between text-amber-600 font-bold text-xs hover:text-amber-700">
                    <span>Lihat Detail</span>
                    <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>

        </div>

        {{-- ==========================================
             FILTER & GRAFIK PERKEMBANGAN
             ========================================== --}}
        <div class="bg-white p-8 rounded-[40px] border border-slate-100 shadow-sm">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 border-b border-slate-100 pb-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#0052CC] flex items-center justify-center shrink-0">
                        <i class="ph-fill ph-chart-line-up text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="font-black text-xl text-[#0052CC] leading-tight">Perkembangan Rata-rata Kelas</h2>
                        <p class="text-xs font-medium text-slate-500 mt-0.5">Analitik nilai berdasarkan riwayat tryout.</p>
                    </div>
                </div>

                {{-- FILTER FORM --}}
                <form action="{{ route('guru.dashboard') }}" method="GET" id="chartFilterForm" class="flex flex-wrap gap-3">
                    <select name="class" onchange="document.getElementById('chartFilterForm').submit()" 
                            class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:ring-[#0052CC] focus:border-[#0052CC] block w-full sm:w-44 p-2.5 font-bold">
                        <option value="Semua">Semua Kelas</option>
                        @foreach($classes ?? [] as $c)
                            <option value="{{ $c }}" {{ request('class') == $c ? 'selected' : '' }}>Kelas {{ $c }}</option>
                        @endforeach
                    </select>

                    <select name="subject" onchange="document.getElementById('chartFilterForm').submit()" 
                            class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:ring-[#0052CC] focus:border-[#0052CC] block w-full sm:w-40 p-2.5 font-bold">
                        <option value="Semua">Semua Mapel</option>
                        <option value="Bahasa Indonesia" {{ request('subject') === 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                        <option value="MTK" {{ request('subject') === 'MTK' ? 'selected' : '' }}>Matematika</option>
                    </select>
                </form>
            </div>

            {{-- KANVAS GRAFIK --}}
            <div class="relative w-full h-[350px]">
                <canvas id="guruProgressChart"></canvas>
            </div>

        </div>
    </div>

    {{-- ==========================================
         SCRIPT UNTUK CHART.JS
         ========================================== --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('guruProgressChart').getContext('2d');
            
            // Menerima data JSON dari Controller
            const labels = {!! json_encode($chartLabels ?? []) !!};
            const dataScores = {!! json_encode($chartScores ?? []) !!};
            
            // Animasi transisi warna berdasarkan Filter Mapel
            let chartColor = '#3341b1'; // Default slate
            let chartBg = 'rgba(19, 61, 158, 0.1)';
            const currentFilter = '{{ request("subject", "Semua") }}';
            
            if(currentFilter === 'Bahasa Indonesia') {
                chartColor = '#10b981'; // emerald-500
                chartBg = 'rgba(16, 185, 129, 0.1)';
            } else if (currentFilter === 'MTK') {
                chartColor = '#0052CC'; // blue
                chartBg = 'rgba(0, 82, 204, 0.1)';
            }

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Rata-rata Nilai',
                        data: dataScores,
                        borderColor: chartColor,
                        backgroundColor: chartBg,
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: chartColor,
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        fill: true,
                        tension: 0.4 // Garis melengkung (smooth curve)
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: { family: 'Inter', size: 13 },
                            bodyFont: { family: 'Inter', size: 14, weight: 'bold' },
                            padding: 12,
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return 'Rata-rata: ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            grid: { borderDash: [5, 5], color: '#f1f5f9' },
                            ticks: { stepSize: 20, font: { family: 'Inter', weight: 'bold' }, color: '#94a3b8' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Inter', weight: 'bold' }, color: '#94a3b8' }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
<x-app-layout>
    @section('title', 'Kelola Tryout')
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-[#0052CC] leading-tight">
                Kelola Tryout
            </h2>
            <a href="{{ route('guru.tryout.create') }}" 
               class="bg-[#0052CC] text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-blue-200 hover:bg-blue-700 transition-colors flex items-center gap-2">
                <i class="ph-bold ph-plus"></i>
                Buat Tryout Baru
            </a>
        </div>
    </x-slot>

    <div x-data="{ activeTab: 'draft' }" class="space-y-8">
        
        {{-- TAB NAVIGATION --}}
        <div class="flex items-center gap-8 border-b border-slate-200 overflow-x-auto no-scrollbar">
            <button type="button" @click="activeTab = 'berjalan'" 
                    :class="activeTab === 'berjalan' ? 'text-[#0052CC] border-[#0052CC]' : 'text-slate-400 border-transparent'"
                    class="pb-4 px-2 font-bold text-sm border-b-2 transition-all whitespace-nowrap flex items-center gap-2">
                Tryout Berjalan
                <span class="bg-blue-100 text-[#0052CC] text-[10px] py-0.5 px-2 rounded-full">{{ $tryoutsBerjalan->count() }}</span>
            </button>
            <button type="button" @click="activeTab = 'draft'" 
                    :class="activeTab === 'draft' ? 'text-[#0052CC] border-[#0052CC]' : 'text-slate-400 border-transparent'"
                    class="pb-4 px-2 font-bold text-sm border-b-2 transition-all whitespace-nowrap flex items-center gap-2">
                Kelola Draft Tryout
                <span class="bg-slate-100 text-slate-500 text-[10px] py-0.5 px-2 rounded-full">{{ $tryoutsManagement->count() }}</span>
            </button>
            <button type="button" @click="activeTab = 'histori'" 
                    :class="activeTab === 'histori' ? 'text-[#0052CC] border-[#0052CC]' : 'text-slate-400 border-transparent'"
                    class="pb-4 px-2 font-bold text-sm border-b-2 transition-all whitespace-nowrap flex items-center gap-2">
                Histori Tryout
                <span class="bg-slate-100 text-slate-500 text-[10px] py-0.5 px-2 rounded-full">{{ $tryoutsHistori->count() }}</span>
            </button>
        </div>

        {{-- TAB CONTENT: TRYOUT BERJALAN --}}
        <div x-show="activeTab === 'berjalan'" x-transition.opacity.duration.150ms>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($tryoutsBerjalan as $t)
                    {{-- Melempar status 'running' ke card --}}
                    @include('guru.tryout.partials.card', ['tryout' => $t, 'status' => 'running'])
                @empty
                    @include('guru.tryout.partials.empty-state', [
                        'message' => 'Saat ini tidak ada tryout yang sedang berlangsung.',
                        'submessage' => 'Cek tab "Kelola & Draft" untuk melihat jadwal mendatang.'
                    ])
                @endforelse
            </div>
        </div>

        {{-- TAB CONTENT: KELOLA & DRAFT --}}
        <div x-show="activeTab === 'draft'" x-transition.opacity.duration.150ms>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($tryoutsManagement as $t)
                    {{-- Melempar status 'management' ke card --}}
                    @include('guru.tryout.partials.card', ['tryout' => $t, 'status' => 'management'])
                @empty
                    @include('guru.tryout.partials.empty-state', [
                        'message' => 'Belum ada draft atau jadwal tryout mendatang.',
                        'submessage' => 'Klik tombol "Buat Tryout Baru" untuk memulai.'
                    ])
                @endforelse
            </div>
        </div>

        {{-- TAB CONTENT: HISTORI --}}
        <div x-show="activeTab === 'histori'" x-transition.opacity.duration.150ms>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($tryoutsHistori as $t)
                    {{-- Melempar status 'past' ke card --}}
                    @include('guru.tryout.partials.card', ['tryout' => $t, 'status' => 'past'])
                @empty
                    @include('guru.tryout.partials.empty-state', [
                        'message' => 'Belum ada riwayat tryout yang selesai.',
                        'submessage' => 'Tryout yang sudah melewati jadwal selesai akan otomatis pindah ke sini.'
                    ])
                @endforelse
            </div>
        </div>

    </div>

    {{-- MODAL DELETE --}}
    @include('guru.tryout.partials.modal-delete')

    {{-- ==========================================
         MODAL KONFIRMASI HENTIKAN TRYOUT
         ========================================== --}}
    <div id="stopModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeStopModal()"></div>

        {{-- Modal Box --}}
        <div class="relative bg-white rounded-[32px] shadow-2xl max-w-md w-full p-8 text-center border border-slate-100 transform scale-95 transition-transform duration-300" id="stopModalContent">
            
            <div class="w-20 h-20 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border border-amber-100">
                <i class="ph-fill ph-warning-circle text-4xl"></i>
            </div>

            <h3 class="text-2xl font-black text-slate-800 mb-3">Hentikan Ujian?</h3>
            <p class="text-[15px] text-slate-500 leading-relaxed mb-8">
                Yakin ingin menghentikan <span id="stopTryoutTitle" class="font-bold text-slate-800"></span> sekarang? Seluruh siswa yang sedang mengerjakan akan otomatis selesai.
            </p>

            <div class="flex gap-4">
                <button onclick="closeStopModal()" type="button"
                        class="flex-1 py-4 bg-slate-100 text-slate-500 rounded-2xl font-bold text-sm hover:bg-slate-200 transition-colors">
                    Batal
                </button>
                
                {{-- Form Submit ke Controller --}}
                <form id="stopForm" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" 
                            class="w-full py-4 bg-amber-500 text-white rounded-2xl font-black text-sm shadow-lg shadow-amber-200 hover:bg-amber-600 transition-colors flex items-center justify-center gap-2">
                        <i class="ph-bold ph-stop"></i> Ya, Hentikan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ==========================================
         JAVASCRIPT UNTUK MODAL HENTIKAN & DUPLIKAT
         ========================================== --}}
    <script>
        function openStopModal(event, id, title) {
            // Mencegah link pindah halaman
            event.preventDefault(); 
            
            // Masukkan judul tryout ke dalam teks modal
            document.getElementById('stopTryoutTitle').innerText = '"' + title + '"';
            
            // Ubah action form sesuai dengan ID tryout yang dipilih
            document.getElementById('stopForm').action = `/guru/tryout/${id}/stop`;

            // Tampilkan Modal dengan animasi
            const modal = document.getElementById('stopModal');
            const content = document.getElementById('stopModalContent');
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Sedikit delay untuk trigger animasi Tailwind
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
            }, 10);
        }

        function closeStopModal() {
            const modal = document.getElementById('stopModal');
            const content = document.getElementById('stopModalContent');
            
            modal.classList.add('opacity-0');
            content.classList.add('scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }
    </script>
</x-app-layout>
<x-exam-layout>
    @section('title', 'Verifikasi Token')
    <div class="min-h-screen bg-slate-50/30 flex items-center justify-center p-6">
        
        {{-- Card Validasi --}}
        <div class="max-w-md w-full bg-white rounded-[40px] p-10 shadow-sm border border-slate-100 text-center relative overflow-hidden">
            
            {{-- Aksen Dekoratif Kecil di Pojok --}}
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-50 rounded-full blur-2xl opacity-60"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-amber-50 rounded-full blur-2xl opacity-60"></div>

            {{-- Ikon Lock (Bisa pakai Phosphor Icons kalau kamu pasang) --}}
            <div class="relative w-20 h-20 bg-blue-50 text-[#0052CC] rounded-[24px] flex items-center justify-center mx-auto mb-6 rotate-3">
                <i class="ph-bold ph-lock-key text-4xl -rotate-3"></i>
            </div>

            <h2 class="text-2xl font-[900] text-slate-800 mb-2 tracking-tight">Validasi Token</h2>
            <p class="text-[13px] text-slate-500 mb-8 font-medium leading-relaxed">
                Tryout <span class="font-black text-[#0052CC]">{{ $tryout->title }}</span> dilindungi. Silakan masukkan token akses yang diberikan oleh gurumu.
            </p>

            {{-- Form Validasi --}}
            <form action="{{ route('siswa.tryout.validate', $tryout->id) }}" method="POST" class="relative z-10">
                @csrf
                
                <div class="mb-6 text-left">
                    <input type="text" 
                           name="token" 
                           id="token"
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-2 border-slate-100 focus:border-[#0052CC] focus:ring-0 text-slate-800 font-black tracking-[0.3em] text-center transition-all placeholder:text-slate-300 placeholder:font-bold placeholder:tracking-normal uppercase text-lg"
                           placeholder="Ketik Token Di Sini" 
                           required 
                           autocomplete="off"
                           autofocus>

                    {{-- Pesan Error Muncul di Sini Jika Salah --}}
                    @error('token')
                        <p class="mt-3 text-xs font-bold text-red-500 text-center flex items-center justify-center gap-1.5 bg-red-50 py-2 rounded-lg">
                            <i class="ph-fill ph-warning-circle text-sm"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full py-4 bg-[#0052CC] text-white rounded-2xl font-black text-sm shadow-lg shadow-blue-200 hover:bg-blue-700 transition-colors tracking-widest uppercase">
                    Verifikasi Akses
                </button>

                <a href="{{ route('siswa.tryout.index') }}" class="inline-block mt-6 text-xs font-bold text-slate-400 hover:text-slate-600 transition-colors">
                    Kembali ke Daftar Tryout
                </a>
            </form>

        </div>
    </div>
</x-exam-layout>
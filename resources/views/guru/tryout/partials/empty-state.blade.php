<div class="col-span-full flex flex-col items-center justify-center pt-12 pb-24 bg-white rounded-[40px] border-2 border-dashed border-slate-100 min-h-[350px] -mt-4">
    
    {{-- Ilustrasi --}}
    <div class="mb-6 relative">
        {{-- Glow effect di belakang --}}
        <div class="absolute inset-0 bg-blue-50 rounded-full scale-125 blur-3xl opacity-40"></div>
        
        <img src="{{ asset('images/emptydata.png') }}" 
             alt="Data Kosong" 
             class="w-56 h-auto relative z-10 opacity-90 object-contain">
    </div>

    {{-- Teks Pesan --}}
    <div class="text-center relative z-10">
        <h3 class="text-slate-800 font-black text-xl mb-1 tracking-tight">Tidak ada data</h3>
        <p class="text-slate-400 font-medium text-xs max-w-[320px] mx-auto leading-relaxed">
            {{ $message }}
        </p>
        
        @if(isset($submessage))
            <p class="text-[#0052CC] font-black text-[12px] mt-4 uppercase tracking-[0.2em] opacity-80">
                {{ $submessage }}
            </p>
        @endif
    </div>
</div>
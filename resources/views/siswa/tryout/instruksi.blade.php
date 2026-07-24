<x-exam-layout>
    @section('title', 'Instruksi Tryout')
    {{-- Container di-setting py-6 supaya jarak card dengan atas/bawah browser tidak terlalu jauh --}}
    <div class="min-h-screen bg-slate-50/50 flex flex-col items-center justify-center py-6 px-8" x-data="{ 
        promises: [false, false, false, false],
        get allChecked() { return this.promises.every(p => p) }
    }">
        {{-- Lebar card dimaksimalkan jadi max-w-5xl supaya konten lebih lega --}}
        <div class="max-w-5xl w-full bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
            
            {{-- HEADER & INFO TRYOUT (2 Kolom Tabel Presisi) --}}
            <div class="p-8 pb-6 border-b border-slate-50">
                <h1 class="text-xl font-black text-slate-800 text-center mb-6 tracking-tight">
                    {{ $tryout->title }}
                </h1>

                {{-- 2 Kolom menggunakan Grid + Table agar alignment titik dua (:) sempurna --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-4 max-w-4xl mx-auto">
                    <!-- Tabel Kiri -->
                    <table class="w-full text-[13px] border-0">
                        <tbody>
                            <tr>
                                <td class="py-1.5 w-36 text-[10px] font-black text-slate-400 uppercase tracking-widest align-top">Nama Tryout</td>
                                <td class="py-1.5 w-4 font-bold text-slate-400 align-top">:</td>
                                <td class="py-1.5 font-bold text-slate-700 align-top">{{ $tryout->title }}</td>
                            </tr>
                            <tr>
                                <td class="py-1.5 text-[10px] font-black text-slate-400 uppercase tracking-widest align-top">Jumlah Soal</td>
                                <td class="py-1.5 font-bold text-slate-400 align-top">:</td>
                                <td class="py-1.5 font-bold text-slate-700 align-top">{{ $tryout->questions_count ?? $tryout->questions->count() }} Butir</td>
                            </tr>
                            <tr>
                                <td class="py-1.5 text-[10px] font-black text-slate-400 uppercase tracking-widest align-top">Durasi Pengerjaan</td>
                                <td class="py-1.5 font-bold text-slate-400 align-top">:</td>
                                <td class="py-1.5 font-bold text-slate-700 align-top">{{ $tryout->duration }} Menit</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Tabel Kanan -->
                    <table class="w-full text-[13px] border-0">
                        <tbody>
                            <tr>
                                <td class="py-1.5 w-36 text-[10px] font-black text-slate-400 uppercase tracking-widest align-top">Tgl Pelaksanaan</td>
                                <td class="py-1.5 w-4 font-bold text-slate-400 align-top">:</td>
                                <td class="py-1.5 font-bold text-slate-700 align-top">{{ \Carbon\Carbon::parse($tryout->schedule)->translatedFormat('l, d F Y') }}</td>
                            </tr>
                            <tr>
                                <td class="py-1.5 text-[10px] font-black text-slate-400 uppercase tracking-widest align-top">Waktu Pelaksanaan</td>
                                <td class="py-1.5 font-bold text-slate-400 align-top">:</td>
                                <td class="py-1.5 font-bold text-slate-700 align-top">{{ \Carbon\Carbon::parse($tryout->schedule)->format('H:i') }} - {{ \Carbon\Carbon::parse($tryout->schedule)->format('H:i') }} WIB</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- JANJI SISWA (Checklist Interaktif) --}}
            <div class="p-8 pt-6">
                <p class="font-bold text-slate-800 mb-4 flex items-center justify md:justify-start gap-2 text-sm">
                    <i class="ph-bold ph-list-checks text-[#0052CC] text-lg"></i>
                    Setiap kali siswa membuka tab atau window lain dan melakukan screenshot selama pengerjaan tryout, maka siswa akan diberikan peringatan. Apabila sudah mencapai 3 peringatan, jawaban siswa akan di-submit secara otomatis dan pengerjaan dianggap sudah selesai.
                </p>
                
                <p class="font-bold text-slate-800 mb-4 flex items-center justify md:justify-start gap-2 text-sm">
                    <i class="ph-bold ph-list-checks text-[#0052CC] text-lg"></i>
                    Dengan menekan tombol Mulai, saya berjanji untuk:
                </p>
                
                <div class="space-y-2 mb-8 max-w-4xl mx-auto">
                    <template x-for="(text, index) in [
                        'Jujur dalam mengerjakan soal-soal.',
                        'Menyelesaikan seluruh rangkaian soal Tryout ini dengan sungguh-sungguh.',
                        'Tidak mencontek atau menggunakan bantuan dari orang lain selama masa pengerjaan.',
                        'Bertanggung jawab atas setiap jawaban yang telah dimasukkan.',
                        'Menyetujui seluruh sanksi yang dikenakan apabila saya berlaku curang.'
                    ]">
                        <label class="flex items-center gap-3 py-2.5 px-4 rounded-xl border cursor-pointer transition-all duration-300 group"
                               :class="promises[index] ? 'border-[#0052CC] bg-blue-50/30' : 'border-slate-100 hover:border-slate-200 bg-white'">
                            <input type="checkbox" x-model="promises[index]" class="w-4 h-4 rounded border-slate-300 text-[#0052CC] focus:ring-[#0052CC] transition-all cursor-pointer">
                            <span class="text-[13px] font-medium transition-colors leading-snug" 
                                  :class="promises[index] ? 'text-slate-800 font-bold' : 'text-slate-600'" x-text="text"></span>
                        </label>
                    </template>
                </div>

                {{-- AYAT AL-QURAN (Rapat & Clean) --}}
                <div class="text-center mb-6 px-4">
                    <p class="text-xl font-serif mb-2 text-[#0052CC] leading-relaxed" dir="rtl">
                        وَقُلِ ٱعْمَلُوا۟ فَسَيَرَى ٱللَّهُ عَمَلَكُمْ وَرَسُولُهُۥ وَٱلْمُؤْمِنُونَ ۖ
                    </p>
                    <p class="text-[11px] italic text-slate-500 max-w-2xl mx-auto mb-2">
                        "Dan Katakanlah: Bekerjalah kamu, maka Allah dan Rasul-Nya serta orang-orang mukmin akan melihat pekerjaanmu itu..." <span class="not-italic font-bold text-slate-400 ml-1">(QS At-Taubah: 105)</span>
                    </p>
                </div>

                {{-- TOMBOL MULAI --}}
                <div class="flex flex-col items-center justify-center pt-5 border-t border-slate-50">
                    <form action="{{ route('siswa.tryout.exam', $tryout->id) }}" method="GET" class="w-full max-w-sm">
                        <button type="submit" 
                                :disabled="!allChecked"
                                class="w-full py-4 rounded-2xl font-black text-sm uppercase tracking-widest transition-all duration-300 flex items-center justify-center gap-2"
                                :class="allChecked ? 'bg-[#0052CC] text-white shadow-lg shadow-blue-200 hover:bg-blue-700' : 'bg-slate-100 text-slate-400 cursor-not-allowed opacity-70'">
                            Mulai Kerjakan
                        </button>
                    </form>
                    {{-- Wrapper dengan height tetap (h-6) agar layout tidak loncat --}}
                    <div class="h-6 mt-3 flex items-start">
                        <p x-show="!allChecked" x-transition class="text-[11px] font-bold text-amber-500">
                            * Centang semua janji untuk mengaktifkan tombol
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-exam-layout>
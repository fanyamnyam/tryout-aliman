<x-exam-layout>
    {{-- Hitung Sisa Waktu Ujian secara Real-Time --}}
    @php
        $endTime = \Carbon\Carbon::parse($tryout->schedule)->addMinutes($tryout->duration);
        $remainingSeconds = now()->diffInSeconds($endTime, false);
        
        // PENTING: Gunakan intval() agar tidak ada angka desimal/koma yang bikin timer error
        $remainingSeconds = $remainingSeconds > 0 ? intval($remainingSeconds) : 0;
    @endphp

    {{-- 🔥 UPDATE: Melempar ID Tryout ke Alpine untuk jadi kunci unik di localStorage --}}
    <div class="flex h-screen bg-slate-50 overflow-hidden" 
         x-data="examHandler()" 
         x-init="initData({{ $tryout->questions->toJson() }}, {{ $remainingSeconds }}, {{ $tryout->id }})"
         x-cloak>
        
        {{-- KIRI: Konten Utama --}}
        <main class="flex-1 flex flex-col relative">
            
            {{-- AREA SCROLL SOAL --}}
            <div class="flex-1 overflow-y-auto p-8 pb-12 custom-scrollbar">
                <div class="max-w-5xl mx-auto w-full">
                    
                    <div class="mb-4 flex flex-wrap items-center gap-4">
                        <div class="bg-[#0052CC] text-white px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">
                            {{ $tryout->subject }}
                        </div>
                        <h2 class="font-bold text-slate-400 text-sm italic">{{ $tryout->title }}</h2>
                    </div>

                    {{-- CARD SOAL --}}
                    <div class="bg-white rounded-[32px] p-8 shadow-sm border border-slate-100 min-h-[300px] flex flex-col mb-4 relative">
                        
                        {{-- Header Pertanyaan & Badge Tipe Soal --}}
                        <div class="flex flex-wrap justify-between items-center mb-4 gap-4">
                            <span class="text-[#0052CC] font-black text-sm uppercase tracking-[0.2em] flex items-center gap-3">
                                Pertanyaan <span x-text="currentStep + 1" class="bg-blue-50 px-3 py-1 rounded-lg text-lg"></span>
                            </span>

                            <template x-if="currentQuestion()?.type === 'ganda_kompleks'">
                                <span class="bg-purple-50 text-purple-600 px-3 py-1 rounded-lg font-bold text-[10px] flex items-center gap-1.5 border border-purple-100"><i class="ph-bold ph-check-square-offset"></i> Ganda Kompleks</span>
                            </template>
                            <template x-if="currentQuestion()?.type === 'benar_salah'">
                                <span class="bg-amber-50 text-amber-600 px-3 py-1 rounded-lg font-bold text-[10px] flex items-center gap-1.5 border border-amber-100"><i class="ph-bold ph-scales"></i> Benar / Salah</span>
                            </template>
                            <template x-if="!currentQuestion()?.type || currentQuestion()?.type === 'pilihan_ganda'">
                                <span class="bg-slate-50 text-slate-500 px-3 py-1 rounded-lg font-bold text-[10px] flex items-center gap-1.5 border border-slate-200"><i class="ph-bold ph-radio-button"></i> Pilihan Ganda</span>
                            </template>
                        </div>

                        {{-- Teks Soal & Gambar (Ganti bagian ini) --}}
                        <div class="text-slate-800 text-[15px] mb-6 leading-relaxed" style="font-family: 'Inter', sans-serif;">
                            <template x-if="currentQuestion()?.question_image">
                                <div class="flex justify-start mb-4">
                                    <img :src="'/storage/' + currentQuestion().question_image" 
                                        alt="Gambar Soal" 
                                        class="max-h-60 w-auto object-contain rounded-xl border border-slate-200 shadow-sm">
                                </div>
                            </template>
                            <div class="question-content" x-html="currentQuestion()?.question"></div> 
                        </div>

                        <style>
                            .question-content p { margin-bottom: 0.5rem; }
                            .question-content p:first-child { margin-top: 0; } /* Ini yang menghilangkan gap 2 baris di atas */
                        </style>

                        {{-- 🔥 AREA JAWABAN --}}
                        <div class="mt-2">
                            {{-- 1. PILIHAN GANDA (Radio) --}}
                            <template x-if="!currentQuestion()?.type || currentQuestion()?.type === 'pilihan_ganda'">
                                {{-- UBAH BAGIAN INI: Hapus "md:grid-cols-2" --}}
                                <div class="grid grid-cols-1 gap-3"> 
                                    <template x-for="(opt, key) in currentQuestion()?.options" :key="key">
                                        <template x-if="opt.text || opt.image">
                                            <label class="flex items-start gap-4 p-3.5 rounded-2xl border-2 cursor-pointer transition-all duration-200"
                                                :class="userAnswers[currentStep] === key.toUpperCase() ? 'border-[#0052CC] bg-blue-50/50' : 'border-slate-100 hover:border-slate-200 bg-white'">
                                                <input type="radio" :value="key.toUpperCase()" x-model="userAnswers[currentStep]" @change="saveProgress()" class="hidden">
                                                <div class="mt-0.5 w-8 h-8 shrink-0 rounded-xl flex items-center justify-center font-black text-xs border-2 transition-colors"
                                                    :class="userAnswers[currentStep] === key.toUpperCase() ? 'bg-[#0052CC] border-[#0052CC] text-white' : 'bg-slate-50 border-slate-200 text-slate-400'"><span x-text="key.toUpperCase()"></span></div>
                                                <div class="flex flex-col pt-1.5">
                                                    <span class="font-bold text-slate-700 text-sm" x-text="opt.text"></span>
                                                    <template x-if="opt.image"><img :src="'/storage/' + opt.image" class="max-h-20 w-auto rounded-lg mt-2 border"></template>
                                                </div>
                                            </label>
                                        </template>
                                    </template>
                                </div>
                            </template>

                            {{-- Ganda Kompleks & Benar Salah (Sama seperti sebelumnya tapi di-padding tipis) --}}
                            <template x-if="currentQuestion()?.type === 'ganda_kompleks'">
                                <div class="space-y-2">
                                    <template x-for="(opt, key) in currentQuestion()?.options" :key="key">
                                        <template x-if="opt.text || opt.image">
                                            <label class="flex items-start gap-3 p-3 rounded-2xl border-2 cursor-pointer"
                                                   :class="(userAnswers[currentStep] || []).includes(key.toUpperCase()) ? 'border-[#0052CC] bg-blue-50/50' : 'border-slate-100'">
                                                <input type="checkbox" :value="key.toUpperCase()" x-model="userAnswers[currentStep]" @change="saveProgress()" class="hidden">
                                                <div class="mt-1 w-6 h-6 rounded-lg border-2 flex items-center justify-center shrink-0" :class="(userAnswers[currentStep] || []).includes(key.toUpperCase()) ? 'bg-[#0052CC] border-[#0052CC] text-white' : 'border-slate-300'"><i class="ph-bold ph-check text-xs"></i></div>
                                                <div class="pt-1"><span class="font-bold text-slate-700 text-sm" x-text="opt.text"></span></div>
                                            </label>
                                        </template>
                                    </template>
                                </div>
                            </template>

                            <template x-if="currentQuestion()?.type === 'benar_salah'">
                                <div class="overflow-hidden border border-slate-200 rounded-xl shadow-sm">
                                    <table class="w-full text-left border-collapse bg-white text-sm">
                                        <thead class="bg-slate-50 text-[10px] uppercase tracking-widest text-slate-500 font-bold">
                                            <tr><th class="px-4 py-3">Pernyataan</th><th class="px-2 py-3 text-center">B</th><th class="px-2 py-3 text-center">S</th></tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            <template x-for="(opt, key) in currentQuestion()?.options" :key="key">
                                                <tr>
                                                    <td class="px-4 py-3 text-slate-700 font-medium" x-text="opt.text"></td>
                                                    <td class="px-2 py-3 text-center cursor-pointer" @click="userAnswers[currentStep][key.toUpperCase()] = 'benar'; saveProgress();">
                                                        <div class="w-6 h-6 mx-auto rounded-full border-2 flex items-center justify-center" :class="userAnswers[currentStep][key.toUpperCase()] === 'benar' ? 'border-emerald-500 bg-emerald-100' : 'border-slate-300'"><div x-show="userAnswers[currentStep][key.toUpperCase()] === 'benar'" class="w-2.5 h-2.5 bg-emerald-500 rounded-full"></div></div>
                                                    </td>
                                                    <td class="px-2 py-3 text-center cursor-pointer" @click="userAnswers[currentStep][key.toUpperCase()] = 'salah'; saveProgress();">
                                                        <div class="w-6 h-6 mx-auto rounded-full border-2 flex items-center justify-center" :class="userAnswers[currentStep][key.toUpperCase()] === 'salah' ? 'border-rose-500 bg-rose-100' : 'border-slate-300'"><div x-show="userAnswers[currentStep][key.toUpperCase()] === 'salah'" class="w-2.5 h-2.5 bg-rose-500 rounded-full"></div></div>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- STICKY BOTTOM BAR NAVIGASI --}}
            <div class="bg-white border-t border-slate-200 px-8 py-4 shrink-0 z-20 shadow-[0_-10px_30px_rgba(0,0,0,0.03)]">
                <div class="max-w-5xl mx-auto w-full flex items-center justify-between">
                    
                    {{-- Tombol Sebelumnya --}}
                    <button @click="prev()" :disabled="currentStep === 0" 
                            class="px-6 py-3 bg-slate-50 text-slate-500 rounded-2xl font-bold text-sm shadow-sm disabled:opacity-40 transition-all border border-slate-200 hover:bg-slate-100 flex items-center gap-2">
                        <i class="ph-bold ph-arrow-left text-lg"></i> Sebelumnya
                    </button>
                    
                    {{-- Toggle Ragu-ragu --}}
                    <label class="flex items-center gap-2.5 cursor-pointer group select-none bg-amber-50/50 px-6 py-3 rounded-2xl border border-amber-100 hover:bg-amber-50 transition-colors">
                        <input type="checkbox" x-model="doubts[currentStep]" @change="saveProgress()" class="w-5 h-5 rounded border-slate-300 text-amber-500 focus:ring-amber-500 transition-all cursor-pointer">
                        <span class="font-black text-xs uppercase tracking-widest text-amber-600 group-hover:text-amber-700 transition-colors">Ragu-ragu</span>
                    </label>

                    {{-- Wrapper Kanan (Selanjutnya / Info Terakhir) --}}
                    <div class="flex items-center gap-4">
                        <div x-show="currentStep === questions.length - 1" class="text-xs font-bold text-emerald-500 animate-pulse flex items-center gap-1.5 hidden md:flex">
                            <i class="ph-fill ph-info"></i> Soal terakhir
                        </div>
                        
                        <button @click="next()" x-show="currentStep < questions.length - 1"
                                class="px-6 py-3 bg-[#0052CC] text-white rounded-2xl font-bold text-sm shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95 flex items-center gap-2">
                            Selanjutnya <i class="ph-bold ph-arrow-right text-lg"></i>
                        </button>
                        
                        <div x-show="currentStep === questions.length - 1" class="w-[136px]"></div>
                    </div>

                </div>
            </div>
            
        </main>

        {{-- KANAN: Sidebar Navigasi --}}
        <aside class="w-[340px] bg-white border-l border-slate-200 p-8 flex flex-col shadow-2xl z-30 relative">
            <div class="mb-10 text-center p-6 bg-blue-50/50 rounded-[32px] border border-blue-100">
                <p class="text-[10px] font-black text-[#0052CC] uppercase tracking-[0.2em] mb-2 flex items-center justify-center gap-1.5"><i class="ph-bold ph-timer text-sm"></i> Waktu Tersisa</p>
                <div class="text-4xl font-black text-slate-800 tracking-tighter tabular-nums" x-text="timerDisplay">00:00:00</div>
            </div>

            <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Navigasi Soal</p>
                <div class="grid grid-cols-5 gap-3">
                    <template x-for="(q, index) in questions" :key="index">
                        <button @click="currentStep = index" 
                                class="h-11 rounded-[14px] font-black text-xs transition-all border-2 flex items-center justify-center relative"
                                :class="getStepClass(index)">
                            <span x-text="index + 1"></span>
                            {{-- Dot kuning jika Ragu-ragu (overlay) --}}
                            <div x-show="doubts[index]" class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 bg-amber-400 border-2 border-white rounded-full"></div>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Legenda & Tombol Kumpulkan --}}
            <div class="mt-8 pt-6 border-t border-slate-100">
                <div class="grid grid-cols-2 gap-y-3 mb-6 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <div class="flex items-center gap-2.5"><div class="w-3.5 h-3.5 bg-emerald-500 rounded-md"></div> Terjawab</div>
                    <div class="flex items-center gap-2.5"><div class="w-3.5 h-3.5 bg-[#0052CC] rounded-md shadow-md shadow-blue-200"></div> Aktif</div>
                    <div class="flex items-center gap-2.5"><div class="w-3.5 h-3.5 bg-amber-400 rounded-md"></div> Ragu-ragu</div>
                    <div class="flex items-center gap-2.5"><div class="w-3.5 h-3.5 bg-white border-2 border-slate-200 rounded-md"></div> Belum</div>
                </div>

                <button @click="finish()" 
                        class="w-full py-4 bg-emerald-500 text-white rounded-[20px] font-black text-sm uppercase tracking-widest shadow-xl shadow-emerald-200 hover:bg-emerald-600 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <i class="ph-bold ph-check-circle text-xl"></i>
                    Kumpulkan
                </button>
            </div>
        </aside>

        {{-- CUSTOM MODAL KONFIRMASI --}}
        <div x-show="showConfirmModal" 
             style="display: none;"
             class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            
            <div x-show="showConfirmModal"
                 x-transition.opacity.duration.300ms
                 class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            <div x-show="showConfirmModal"
                 @click.away="showConfirmModal = false"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-90 translate-y-8"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-90 translate-y-8"
                 class="relative bg-white rounded-[40px] shadow-2xl max-w-md w-full p-6 text-center border border-slate-100">
                
                <div class="w-24 h-24 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border border-amber-100">
                    <i class="ph-fill ph-warning-circle text-5xl"></i>
                </div>

                <h3 class="text-2xl font-black text-slate-800 mb-3 tracking-tight">Kumpulkan Jawaban?</h3>
                <p class="text-[15px] text-slate-500 leading-relaxed mb-3">
                    Pastikan semua jawaban sudah kamu periksa dengan baik. Sisa waktu kamu saat ini adalah <br> <span class="font-black text-lg text-slate-700 bg-slate-100 px-3 py-1 rounded-lg mt-2 inline-block" x-text="timerDisplay"></span>
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button @click="showConfirmModal = false" 
                            class="flex-1 py-4 bg-slate-100 text-slate-500 rounded-2xl font-bold text-sm hover:bg-slate-200 transition-all active:scale-95">
                        Cek Lagi
                    </button>
                    <button @click="submitExam()" id="btnSubmitFinal"
                            class="flex-1 py-4 bg-emerald-500 text-white rounded-2xl font-black text-sm shadow-xl shadow-emerald-200 hover:bg-emerald-600 transition-all active:scale-95 flex items-center justify-center gap-2">
                        <i class="ph-bold ph-paper-plane-right"></i>
                        Ya, Kumpulkan
                    </button>
                </div>
            </div>
        </div>

        {{-- 🔥 FORM TERSEMBUNYI UNTUK SUBMIT KE CONTROLLER 🔥 --}}
        <form id="formSubmitUjian" action="{{ route('siswa.tryout.submit', $tryout->id) }}" method="POST" class="hidden">
            @csrf
            {{-- Input jawaban akan di-generate otomatis oleh JavaScript di sini --}}
        </form>
    </div>

    <script>
        function examHandler() {
            return {
                tryoutId: null,
                questions: [],
                currentStep: 0,
                userAnswers: [],
                doubts: [],
                timerSeconds: 0,
                timerDisplay: '00:00:00',
                showConfirmModal: false,

                initData(questionsData, remainingSeconds, tryoutId) {
                    this.tryoutId = tryoutId;
                    
                    // Parsing opsi JSON jika diperlukan (Jaga-jaga jika tersimpan sebagai string)
                    this.questions = (questionsData || []).map(q => {
                        if (typeof q.options === 'string') {
                            try { q.options = JSON.parse(q.options); } catch (e) { q.options = {}; }
                        }
                        return q;
                    });
                    
                    let savedData = localStorage.getItem('exam_progress_' + this.tryoutId);
                    
                    if (savedData) {
                        let parsed = JSON.parse(savedData);
                        let savedAnswers = parsed.answers || [];
                        
                        // Kembalikan tipe data jawaban dengan aman sesuai jenis soal
                        this.userAnswers = this.questions.map((q, i) => {
                            let saved = savedAnswers[i];
                            if (q.type === 'ganda_kompleks') return Array.isArray(saved) ? saved : [];
                            if (q.type === 'benar_salah') return (typeof saved === 'object' && saved !== null && !Array.isArray(saved)) ? saved : {};
                            return (typeof saved === 'string') ? saved : null;
                        });
                        
                        this.doubts = parsed.doubts || new Array(this.questions.length).fill(false);
                    } else {
                        // Inisialisasi kosong berdasarkan tipe soal
                        this.userAnswers = this.questions.map(q => {
                            if (q.type === 'ganda_kompleks') return [];
                            if (q.type === 'benar_salah') return {};
                            return null;
                        });
                        this.doubts = new Array(this.questions.length).fill(false);
                    }
                    
                    this.timerSeconds = Math.floor(remainingSeconds); 
                    
                    if(this.timerSeconds > 0) {
                        this.startTimer();
                    } else {
                        this.timerDisplay = '00:00:00';
                        alert('Waktu ujian sudah habis!');
                        this.submitExam(); // Paksa submit jika telat reload
                    }
                },

                saveProgress() {
                    const dataToSave = {
                        answers: this.userAnswers,
                        doubts: this.doubts
                    };
                    localStorage.setItem('exam_progress_' + this.tryoutId, JSON.stringify(dataToSave));
                },

                currentQuestion() {
                    return this.questions[this.currentStep];
                },

                next() { if(this.currentStep < this.questions.length - 1) this.currentStep++; },
                prev() { if(this.currentStep > 0) this.currentStep--; },

                // Cek apakah soal ini dianggap "Terjawab"
                isAnswered(index) {
                    const ans = this.userAnswers[index];
                    const q = this.questions[index];
                    
                    if (!ans) return false;
                    
                    if (q.type === 'ganda_kompleks') {
                        return Array.isArray(ans) && ans.length > 0;
                    } else if (q.type === 'benar_salah') {
                        // Harus mengisi semua baris Benar/Salah
                        const optCount = Object.keys(q.options).filter(k => q.options[k].text || q.options[k].image).length;
                        return Object.keys(ans).length === optCount;
                    } else {
                        return ans !== null && ans !== '';
                    }
                },

                // Menentukan warna kotak navigasi sidebar
                getStepClass(index) {
                    if (this.currentStep === index) return 'bg-[#0052CC] border-[#0052CC] text-white shadow-lg shadow-blue-200 scale-110 z-10';
                    if (this.doubts[index]) return 'bg-amber-50 text-amber-500 border-amber-200'; // Stylenya ganti pakai dot overlay
                    if (this.isAnswered(index)) return 'bg-emerald-500 border-emerald-500 text-white';
                    return 'bg-white border-slate-200 text-slate-400 hover:border-slate-300';
                },

                startTimer() {
                    let interval = setInterval(() => {
                        if (this.timerSeconds > 0) {
                            this.timerSeconds--;
                            let h = Math.floor(this.timerSeconds / 3600);
                            let m = Math.floor((this.timerSeconds % 3600) / 60);
                            let s = this.timerSeconds % 60;
                            this.timerDisplay = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
                        } else {
                            clearInterval(interval);
                            this.showConfirmModal = false; 
                            alert('Waktu Habis! Jawaban akan dikumpulkan otomatis.');
                            this.submitExam(); 
                        }
                    }, 1000);
                },

                finish() {
                    this.showConfirmModal = true;
                },

                // 🔥 LOGIKA UNTUK MENYIAPKAN FORM SUBMIT 🔥
                submitExam() {
                    this.showConfirmModal = false; 
                    
                    localStorage.removeItem('exam_progress_' + this.tryoutId);
                    
                    const form = document.getElementById('formSubmitUjian');
                    form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
                    
                    this.questions.forEach((q, index) => {
                        const ans = this.userAnswers[index];
                        
                        if (q.type === 'ganda_kompleks') {
                            // Format: answers[10][] = 'A', answers[10][] = 'C'
                            if (Array.isArray(ans)) {
                                ans.forEach(val => {
                                    const input = document.createElement('input');
                                    input.type = 'hidden';
                                    input.name = `answers[${q.id}][]`;
                                    input.value = val;
                                    form.appendChild(input);
                                });
                            }
                        } else if (q.type === 'benar_salah') {
                            // Format: answers[10][A] = 'benar', answers[10][B] = 'salah'
                            if (typeof ans === 'object' && ans !== null) {
                                Object.entries(ans).forEach(([k, v]) => {
                                    const input = document.createElement('input');
                                    input.type = 'hidden';
                                    input.name = `answers[${q.id}][${k}]`;
                                    input.value = v;
                                    form.appendChild(input);
                                });
                            }
                        } else {
                            // Format Biasa: answers[10] = 'A'
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = `answers[${q.id}]`;
                            input.value = ans || ''; 
                            form.appendChild(input);
                        }
                    });
                    
                    const btn = document.getElementById('btnSubmitFinal');
                    if(btn) {
                        btn.innerHTML = '<i class="ph-bold ph-circle-notch animate-spin text-xl"></i> Mengumpulkan...';
                        btn.disabled = true;
                    }

                    form.submit();
                }
            }
        }
    </script>
</x-exam-layout>
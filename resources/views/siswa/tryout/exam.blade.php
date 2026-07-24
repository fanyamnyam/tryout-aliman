<x-exam-layout>
    @section('title', 'Mengerjakan Tryout')
    @php
        $endTime = \Carbon\Carbon::parse($tryout->schedule)->addMinutes($tryout->duration);
        $remainingSeconds = now()->diffInSeconds($endTime, false);
        $remainingSeconds = $remainingSeconds > 0 ? intval($remainingSeconds) : 0;
    @endphp

    {{-- 🔥 EVENT LISTENER: Mendeteksi saat browser kehilangan fokus (blur) atau kembali (focus) --}}
    <div class="flex h-screen bg-slate-50 overflow-hidden relative" 
         x-data="examHandler()" 
         x-init="initData({{ $tryout->questions->toJson() }}, {{ $remainingSeconds }}, {{ $tryout->id }}, {{ $tryout->anti_cheat ? 'true' : 'false' }})"
         @blur.window="handleBlur()"
         @focus.window="handleFocus()"
         x-cloak>
        
        {{-- 🔥 WATERMARK ANTI-BOCOR 🔥 --}}
        <div class="fixed inset-0 pointer-events-none z-[9999] flex flex-wrap justify-center content-center overflow-hidden opacity-[0.04] select-none" aria-hidden="true">
            @for($i = 0; $i < 3; $i++)
                <div class="p-8 transform -rotate-45 text-2xl font-black text-black whitespace-nowrap">
                    {{ auth()->user()->name }} - {{ auth()->user()->username ?? auth()->id() }}
                </div>
            @endfor
        </div>

        {{-- KIRI: Konten Utama --}}
        <main class="flex-1 flex flex-col relative z-10">
            <div class="flex-1 overflow-y-auto p-8 pb-12 custom-scrollbar">
                <div class="max-w-5xl mx-auto w-full">
                    
                    <div class="mb-6 flex flex-wrap items-center gap-4">
                        <div class="bg-[#0052CC] text-white px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">
                            {{ $tryout->subject }}
                        </div>
                        <h2 class="font-bold text-slate-400 text-sm italic">{{ $tryout->title }}</h2>
                    </div>

                    {{-- CARD SOAL --}}
                    <div class="bg-white rounded-[32px] p-8 shadow-sm border border-slate-100 min-h-[300px] flex flex-col mb-4 relative">
                        <div class="flex flex-wrap justify-between items-center mb-4 gap-4">
                            <span class="text-[#0052CC] font-black text-sm uppercase tracking-[0.2em] flex items-center gap-3">
                                Pertanyaan <span x-text="currentStep + 1" class="bg-blue-50 px-3 py-1 rounded-lg text-lg"></span>
                            </span>
                            <template x-if="currentQuestion()?.type === 'ganda_kompleks'">
                                <div class="relative group/tooltip cursor-help z-30">
                                    <span class="bg-purple-50 text-purple-600 px-3 py-1.5 rounded-xl font-bold text-[11px] flex items-center gap-1.5 border border-purple-100 shadow-sm hover:bg-purple-100 transition-all">
                                        <i class="ph-bold ph-check-square-offset text-sm"></i> Ganda Kompleks
                                        <i class="ph-bold ph-info text-xs opacity-70"></i>
                                    </span>
                                    <div class="absolute right-0 top-full mt-2 w-64 p-3 bg-slate-800 text-white text-xs rounded-xl shadow-xl opacity-0 group-hover/tooltip:opacity-100 pointer-events-none transition-all duration-200">
                                        <div class="font-bold mb-1 flex items-center gap-1 text-purple-300">
                                            <i class="ph-bold ph-info"></i> Petunjuk Ganda Kompleks
                                        </div>
                                        <p class="text-[11px] text-slate-200 leading-snug">Kamu dapat memilih lebih dari 1 jawaban yang dianggap benar.</p>
                                    </div>
                                </div>
                            </template>
                            <template x-if="currentQuestion()?.type === 'benar_salah'">
                                <div class="relative group/tooltip cursor-help z-30">
                                    <span class="bg-amber-50 text-amber-600 px-3 py-1.5 rounded-xl font-bold text-[11px] flex items-center gap-1.5 border border-amber-100 shadow-sm hover:bg-amber-100 transition-all">
                                        <i class="ph-bold ph-scales text-sm"></i> Benar / Salah
                                        <i class="ph-bold ph-info text-xs opacity-70"></i>
                                    </span>
                                    <div class="absolute right-0 top-full mt-2 w-64 p-3 bg-slate-800 text-white text-xs rounded-xl shadow-xl opacity-0 group-hover/tooltip:opacity-100 pointer-events-none transition-all duration-200">
                                        <div class="font-bold mb-1 flex items-center gap-1 text-amber-300">
                                            <i class="ph-bold ph-info"></i> Petunjuk Benar / Salah
                                        </div>
                                        <p class="text-[11px] text-slate-200 leading-snug">Tentukan apakah setiap pernyataan bernilai Benar atau Salah.</p>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!currentQuestion()?.type || currentQuestion()?.type === 'pilihan_ganda'">
                                <div class="relative group/tooltip cursor-help z-30">
                                    <span class="bg-slate-50 text-slate-600 px-3 py-1.5 rounded-xl font-bold text-[11px] flex items-center gap-1.5 border border-slate-200 shadow-sm hover:bg-slate-100 transition-all">
                                        <i class="ph-bold ph-radio-button text-sm"></i> Pilihan Ganda
                                        <i class="ph-bold ph-info text-xs opacity-70"></i>
                                    </span>
                                    <div class="absolute right-0 top-full mt-2 w-64 p-3 bg-slate-800 text-white text-xs rounded-xl shadow-xl opacity-0 group-hover/tooltip:opacity-100 pointer-events-none transition-all duration-200">
                                        <div class="font-bold mb-1 flex items-center gap-1 text-blue-300">
                                            <i class="ph-bold ph-info"></i> Petunjuk Pilihan Ganda
                                        </div>
                                        <p class="text-[11px] text-slate-200 leading-snug">Pilih 1 jawaban yang paling tepat dari opsi yang tersedia.</p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="text-slate-800 text-[15px] mb-6 leading-relaxed" style="font-family: 'Inter', sans-serif;">
                            <template x-if="currentQuestion()?.question_image">
                                <div class="flex justify-start mb-4"><img :src="'/storage/' + currentQuestion().question_image" class="max-h-60 w-auto object-contain rounded-xl border border-slate-200 shadow-sm"></div>
                            </template>
                            <div class="question-content" x-html="currentQuestion()?.question"></div> 
                        </div>

                        <style>
                            .question-content { white-space: pre-wrap; font-weight: normal; }
                            .question-content p { margin-bottom: 0.5rem; }
                            .question-content p:first-child { margin-top: 0; }
                        </style>

                        {{-- AREA JAWABAN --}}
                        <div class="mt-2">
                            <template x-if="!currentQuestion()?.type || currentQuestion()?.type === 'pilihan_ganda'">
                                <div class="grid grid-cols-1 gap-3"> 
                                    <template x-for="(opt, key) in currentQuestion()?.options" :key="key">
                                        <template x-if="opt.text || opt.image">
                                            <label class="flex items-start gap-4 p-3.5 rounded-2xl border-2 cursor-pointer transition-all duration-200" :class="userAnswers[currentStep] === key.toUpperCase() ? 'border-[#0052CC] bg-blue-50/50' : 'border-slate-100 hover:border-slate-200 bg-white'">
                                                <input type="radio" :value="key.toUpperCase()" x-model="userAnswers[currentStep]" @change="saveProgress()" class="hidden">
                                                <div class="mt-0.5 w-8 h-8 shrink-0 rounded-xl flex items-center justify-center font-black text-xs border-2 transition-colors" :class="userAnswers[currentStep] === key.toUpperCase() ? 'bg-[#0052CC] border-[#0052CC] text-white' : 'bg-slate-50 border-slate-200 text-slate-400'"><span x-text="key.toUpperCase()"></span></div>
                                                <div class="flex flex-col pt-1.5"><span class="font-bold text-slate-700 text-sm" x-text="opt.text"></span><template x-if="opt.image"><img :src="'/storage/' + opt.image" class="max-h-20 w-auto rounded-lg mt-2 border"></template></div>
                                            </label>
                                        </template>
                                    </template>
                                </div>
                            </template>

                            <template x-if="currentQuestion()?.type === 'ganda_kompleks'">
                                <div class="space-y-2">
                                    <template x-for="(opt, key) in currentQuestion()?.options" :key="key">
                                        <template x-if="opt.text || opt.image">
                                            <label class="flex items-start gap-3 p-3 rounded-2xl border-2 cursor-pointer" :class="(userAnswers[currentStep] || []).includes(key.toUpperCase()) ? 'border-[#0052CC] bg-blue-50/50' : 'border-slate-100 bg-white'">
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
                                                    <td class="px-2 py-3 text-center cursor-pointer" @click="userAnswers[currentStep][key.toUpperCase()] = 'benar'; saveProgress();"><div class="w-6 h-6 mx-auto rounded-full border-2 flex items-center justify-center" :class="userAnswers[currentStep][key.toUpperCase()] === 'benar' ? 'border-emerald-500 bg-emerald-100' : 'border-slate-300 bg-white'"><div x-show="userAnswers[currentStep][key.toUpperCase()] === 'benar'" class="w-2.5 h-2.5 bg-emerald-500 rounded-full"></div></div></td>
                                                    <td class="px-2 py-3 text-center cursor-pointer" @click="userAnswers[currentStep][key.toUpperCase()] = 'salah'; saveProgress();"><div class="w-6 h-6 mx-auto rounded-full border-2 flex items-center justify-center" :class="userAnswers[currentStep][key.toUpperCase()] === 'salah' ? 'border-rose-500 bg-rose-100' : 'border-slate-300 bg-white'"><div x-show="userAnswers[currentStep][key.toUpperCase()] === 'salah'" class="w-2.5 h-2.5 bg-rose-500 rounded-full"></div></div></td>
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

            <div class="bg-white border-t border-slate-200 px-8 py-4 shrink-0 z-20 shadow-[0_-10px_30px_rgba(0,0,0,0.03)]">
                <div class="max-w-5xl mx-auto w-full flex items-center justify-between">
                    <button @click="prev()" :disabled="currentStep === 0" class="px-6 py-3 bg-slate-50 text-slate-500 rounded-2xl font-bold text-sm shadow-sm disabled:opacity-40 transition-all border border-slate-200 hover:bg-slate-100 flex items-center gap-2"><i class="ph-bold ph-arrow-left text-lg"></i> Sebelumnya</button>
                    <label class="flex items-center gap-2.5 cursor-pointer group select-none bg-amber-50/50 px-6 py-3 rounded-2xl border border-amber-100 hover:bg-amber-50 transition-colors"><input type="checkbox" x-model="doubts[currentStep]" @change="saveProgress()" class="w-5 h-5 rounded border-slate-300 text-amber-500 focus:ring-amber-500 transition-all cursor-pointer"><span class="font-black text-xs uppercase tracking-widest text-amber-600 group-hover:text-amber-700 transition-colors">Ragu-ragu</span></label>
                    <div class="flex items-center gap-4">
                        <div x-show="currentStep === questions.length - 1" class="text-xs font-bold text-emerald-500 animate-pulse hidden md:flex"><i class="ph-fill ph-info"></i> Soal terakhir</div>
                        <button @click="next()" x-show="currentStep < questions.length - 1" class="px-6 py-3 bg-[#0052CC] text-white rounded-2xl font-bold text-sm shadow-xl shadow-blue-200 hover:bg-blue-700 flex items-center gap-2">Selanjutnya <i class="ph-bold ph-arrow-right text-lg"></i></button>
                    </div>
                </div>
            </div>
        </main>

        <aside class="w-[340px] bg-white border-l border-slate-200 p-8 flex flex-col shadow-2xl z-30 relative">
            <div class="mb-10 text-center p-6 bg-blue-50/50 rounded-[32px] border border-blue-100">
                <p class="text-[10px] font-black text-[#0052CC] uppercase tracking-[0.2em] mb-2 flex items-center justify-center gap-1.5"><i class="ph-bold ph-timer text-sm"></i> Waktu Tersisa</p>
                <div class="text-4xl font-black text-slate-800 tracking-tighter tabular-nums" x-text="timerDisplay">00:00:00</div>
            </div>
            <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Navigasi Soal</p>
                <div class="grid grid-cols-5 gap-3">
                    <template x-for="(q, index) in questions" :key="index">
                        <button @click="currentStep = index" class="h-11 rounded-[14px] font-black text-xs transition-all border-2 flex items-center justify-center relative" :class="getStepClass(index)"><span x-text="index + 1"></span><div x-show="doubts[index]" class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 bg-amber-400 border-2 border-white rounded-full"></div></button>
                    </template>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-slate-100">
                <button @click="finish()" class="w-full py-4 bg-emerald-500 text-white rounded-[20px] font-black text-sm uppercase tracking-widest shadow-xl shadow-emerald-200 hover:bg-emerald-600 transition-colors flex items-center justify-center gap-2"><i class="ph-bold ph-check-circle text-xl"></i> Kumpulkan</button>
            </div>
        </aside>

        {{-- 🔥 1. MODAL KONFIRMASI KUMPULKAN 🔥 --}}
        <div x-show="showConfirmModal" style="display: none;" class="fixed inset-0 z-[10000] flex items-center justify-center p-4">
            <div x-show="showConfirmModal" x-transition.opacity @click="showConfirmModal = false" class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>
            <div x-show="showConfirmModal" @click.stop x-transition class="relative bg-white rounded-[40px] shadow-2xl max-w-md w-full p-8 text-center border border-slate-100">
                <div class="w-20 h-20 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner"><i class="ph-fill ph-question text-4xl"></i></div>
                <h3 class="text-2xl font-black text-slate-800 mb-3">Kumpulkan Jawaban?</h3>
                <p class="text-sm text-slate-500 mb-6">Pastikan semua jawaban sudah kamu periksa dengan baik.</p>
                <div class="flex gap-4">
                    <button @click="showConfirmModal = false" class="flex-1 py-4 bg-slate-100 text-slate-500 rounded-2xl font-bold text-sm hover:bg-slate-200 transition-all">Cek Lagi</button>
                    <button @click="submitExam()" id="btnSubmitFinal" class="flex-1 py-4 bg-emerald-500 text-white rounded-2xl font-black text-sm shadow-xl shadow-emerald-200 hover:bg-emerald-600 transition-all flex items-center justify-center gap-2"><i class="ph-bold ph-paper-plane-right"></i> Ya, Kumpulkan</button>
                </div>
            </div>
        </div>

        {{-- 🔥 2. MODAL PERINGATAN (Pindah Tab / Screenshot) 🔥 --}}
        <div x-show="showWarningModal" style="display: none;" class="fixed inset-0 z-[10000] flex items-center justify-center p-4">
            <div x-show="showWarningModal" x-transition.opacity class="absolute inset-0 bg-slate-900/80 backdrop-blur-md"></div>
            <div x-show="showWarningModal" x-transition class="relative bg-white rounded-[32px] shadow-2xl max-w-sm w-full p-8 text-center border-2 border-amber-500">
                <div class="w-20 h-20 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
                    <i class="ph-fill ph-warning text-4xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-800 mb-2">PERINGATAN!</h3>
                <p class="text-sm text-slate-600 mb-4">Kamu terdeteksi meninggalkan halaman ujian, melakukan screenshot, atau membuka window lain!</p>
                <div class="bg-amber-50 text-amber-700 font-bold py-2 px-4 rounded-xl mb-6 text-sm border border-amber-100">
                    Pelanggaran ke: <span x-text="cheatCount" class="text-lg"></span> dari <span x-text="maxCheat"></span>
                </div>
                <button @click="dismissWarning()" class="w-full py-3.5 bg-amber-500 text-white rounded-xl font-black text-sm hover:bg-amber-600 transition-colors shadow-lg shadow-amber-200">
                    Saya Mengerti
                </button>
            </div>
        </div>

        {{-- 🔥 3. MODAL SUBMIT PAKSA (Waktu Habis / Pelanggaran Fatal) 🔥 --}}
        <div x-show="showForceSubmitModal" style="display: none;" class="fixed inset-0 z-[10000] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-md"></div>
            <div x-transition class="relative bg-white rounded-[32px] shadow-2xl max-w-sm w-full p-8 text-center border-2 border-rose-500">
                <div class="w-20 h-20 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner animate-pulse">
                    <i class="ph-fill ph-warning-circle text-4xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-800 mb-2" x-text="forceSubmitTitle"></h3>
                <p class="text-sm text-slate-600 mb-6" x-text="forceSubmitMessage"></p>
                <div class="bg-rose-50 text-rose-700 font-bold py-3 px-4 rounded-xl text-sm flex items-center justify-center gap-2">
                    <i class="ph-bold ph-spinner animate-spin text-lg"></i> Memproses...
                </div>
            </div>
        </div>

        <form id="formSubmitUjian" action="{{ route('siswa.tryout.submit', $tryout->id) }}" method="POST" class="hidden">@csrf</form>
    </div>

    <script>
        function examHandler() {
            return {
                tryoutId: null, questions: [], currentStep: 0, userAnswers: [], doubts: [], timerSeconds: 0, timerDisplay: '00:00:00', 
                
                // State Modal
                showConfirmModal: false,
                showWarningModal: false,
                showForceSubmitModal: false,
                forceSubmitTitle: '',
                forceSubmitMessage: '',
                
                // State Keamanan
                cheatCount: 0,
                maxCheat: 3,
                antiCheatEnabled: true,

                initData(questionsData, remainingSeconds, tryoutId, antiCheat) {
                    this.tryoutId = tryoutId;
                    this.antiCheatEnabled = antiCheat !== undefined ? Boolean(antiCheat) : true;
                    this.questions = (questionsData || []).map(q => {
                        if (typeof q.options === 'string') try { q.options = JSON.parse(q.options); } catch (e) { q.options = {}; }
                        return q;
                    });
                    let savedData = localStorage.getItem('exam_progress_' + this.tryoutId);
                    if (savedData) {
                        let parsed = JSON.parse(savedData);
                        let savedAnswers = parsed.answers || [];
                        this.userAnswers = this.questions.map((q, i) => {
                            let saved = savedAnswers[i];
                            if (q.type === 'ganda_kompleks') return Array.isArray(saved) ? saved : [];
                            if (q.type === 'benar_salah') return (typeof saved === 'object' && saved !== null && !Array.isArray(saved)) ? saved : {};
                            return (typeof saved === 'string') ? saved : null;
                        });
                        this.doubts = parsed.doubts || new Array(this.questions.length).fill(false);
                    } else {
                        this.userAnswers = this.questions.map(q => q.type === 'ganda_kompleks' ? [] : (q.type === 'benar_salah' ? {} : null));
                        this.doubts = new Array(this.questions.length).fill(false);
                    }
                    
                    this.timerSeconds = Math.floor(remainingSeconds);
                    if(this.timerSeconds > 0) {
                        this.startTimer();
                    } else {
                        this.timerDisplay = '00:00:00';
                        this.triggerForceSubmit('WAKTU HABIS!', 'Waktu ujian telah berakhir. Jawabanmu sedang dikumpulkan otomatis.');
                    }
                },
                saveProgress() { localStorage.setItem('exam_progress_' + this.tryoutId, JSON.stringify({ answers: this.userAnswers, doubts: this.doubts })); },
                currentQuestion() { return this.questions[this.currentStep]; },
                next() { if(this.currentStep < this.questions.length - 1) this.currentStep++; },
                prev() { if(this.currentStep > 0) this.currentStep--; },
                isAnswered(index) {
                    const ans = this.userAnswers[index], q = this.questions[index];
                    if (!ans) return false;
                    if (q.type === 'ganda_kompleks') return Array.isArray(ans) && ans.length > 0;
                    if (q.type === 'benar_salah') return Object.keys(ans).length > 0;
                    return ans !== null && ans !== '';
                },
                getStepClass(index) {
                    if (this.currentStep === index) return 'bg-[#0052CC] border-[#0052CC] text-white';
                    if (this.isAnswered(index)) return 'bg-emerald-500 border-emerald-500 text-white';
                    return 'bg-white border-slate-200 text-slate-400';
                },
                startTimer() {
                    let interval = setInterval(() => {
                        if (this.timerSeconds > 0) {
                            this.timerSeconds--;
                            let h = Math.floor(this.timerSeconds / 3600), m = Math.floor((this.timerSeconds % 3600) / 60), s = this.timerSeconds % 60;
                            this.timerDisplay = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
                        } else { 
                            clearInterval(interval); 
                            this.triggerForceSubmit('WAKTU HABIS!', 'Waktu ujian telah berakhir. Jawabanmu sedang dikumpulkan otomatis.');
                        }
                    }, 1000);
                },
                finish() { this.showConfirmModal = true; },
                
                // LOGIKA ANTI-CHEAT (DIPANGGIL DARI EVENT @blur / @focus)
                handleBlur() {
                    if (!this.antiCheatEnabled) return; // Bypass jika fitur anti-contek dinonaktifkan guru
                    if (this.showForceSubmitModal || this.showConfirmModal) return; // Abaikan jika sedang proses submit

                    this.cheatCount++;
                    document.title = "Dilarang Pindah Tab!";
                    
                    if (this.cheatCount >= this.maxCheat) {
                        this.triggerForceSubmit('PELANGGARAN FATAL!', `Kamu telah melanggar batas maksimal pindah tab (${this.maxCheat} kali). Ujian diakhiri otomatis.`);
                    } else {
                        this.showWarningModal = true;
                    }
                },
                handleFocus() {
                    if (!this.showForceSubmitModal) {
                        document.title = "{{ $tryout->title }} - Ujian Berlangsung";
                    }
                },
                dismissWarning() {
                    this.showWarningModal = false;
                },
                triggerForceSubmit(title, message) {
                    this.showConfirmModal = false;
                    this.showWarningModal = false;
                    this.forceSubmitTitle = title;
                    this.forceSubmitMessage = message;
                    this.showForceSubmitModal = true;
                    
                    setTimeout(() => { this.submitExam(); }, 2500); // Delay 2.5 detik agar terbaca
                },
                
                // SUBMIT UTAMA
                submitExam() {
                    localStorage.removeItem('exam_progress_' + this.tryoutId);
                    const form = document.getElementById('formSubmitUjian');
                    form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
                    this.questions.forEach((q, i) => {
                        const ans = this.userAnswers[i];
                        if (q.type === 'ganda_kompleks' && Array.isArray(ans)) {
                            ans.forEach(val => form.appendChild(Object.assign(document.createElement('input'), {type:'hidden', name:`answers[${q.id}][]`, value:val})));
                        } else if (q.type === 'benar_salah' && typeof ans === 'object') {
                            Object.entries(ans).forEach(([k, v]) => form.appendChild(Object.assign(document.createElement('input'), {type:'hidden', name:`answers[${q.id}][${k}]`, value:v})));
                        } else {
                            form.appendChild(Object.assign(document.createElement('input'), {type:'hidden', name:`answers[${q.id}]`, value:ans || ''}));
                        }
                    });
                    
                    let btn = document.getElementById('btnSubmitFinal');
                    if(btn) { btn.innerHTML = '<i class="ph-bold ph-circle-notch animate-spin text-xl"></i> Mengumpulkan...'; btn.disabled = true; }
                    
                    form.submit();
                }
            }
        }
    </script>

    {{-- 🔥 SISTEM KEAMANAN UJIAN (CSS & MOUSE/KEYBOARD EVENT) 🔥 --}}
    <style>
        body {
            -webkit-touch-callout: none; -webkit-user-select: none; -khtml-user-select: none;
            -moz-user-select: none; -ms-user-select: none; user-select: none;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Matikan Klik Kanan
            document.addEventListener('contextmenu', e => e.preventDefault());
            
            // Matikan Copy Paste
            ['copy', 'cut', 'paste'].forEach(event => document.addEventListener(event, e => e.preventDefault()));
            
            // Matikan Shortcut Keyboard
            document.addEventListener('keydown', function(e) {
                if (e.key === 'F12') { e.preventDefault(); return false; }
                if ((e.ctrlKey || e.metaKey) && e.shiftKey && ['I', 'J', 'C'].includes(e.key.toUpperCase())) { e.preventDefault(); return false; }
                if ((e.ctrlKey || e.metaKey) && ['C', 'V', 'X', 'P', 'S', 'U'].includes(e.key.toUpperCase())) { e.preventDefault(); return false; }
                
                // Jika mencoba Screenshot / PrintScreen, picu efek BLUR (dihitung curang)
                if (e.key === 'PrintScreen') {
                    navigator.clipboard.writeText('');
                    window.dispatchEvent(new Event('blur')); // Memanggil event blur Alpine.js
                    e.preventDefault(); return false;
                }
            });
        });
    </script>
</x-exam-layout>
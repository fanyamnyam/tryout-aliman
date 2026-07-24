<x-app-layout>
    @section('title', 'Tambah Tryout')

<div class="relative bg-slate-50/50">

    {{-- Pakai mx-auto biar ke tengah, tapi ukurannya di-pres jadi max-w-3xl --}}
    <div class="max-w-3xl mx-auto py-10 px-6">

        {{-- HEADER --}}
        <div class="flex items-start gap-4 mb-8">
            <a href="{{ route('guru.tryout.index') }}" 
               class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition-colors shrink-0 mt-1 shadow-sm bg-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-black text-[#0052CC]">Buat Tryout Baru</h1>
                <p class="text-xs text-slate-500 font-medium">Isi informasi dasar tryout terlebih dahulu</p>
            </div>
        </div>

        {{-- STEPPER --}}
        <div class="flex items-center mb-10 text-xs font-medium px-2">
            <div class="flex items-center gap-2 text-[#0052CC]">
                <div class="w-8 h-8 bg-[#0052CC] text-white rounded-full flex items-center justify-center font-bold shadow-sm ring-4 ring-blue-100">1</div>
                <span class="font-bold">Informasi</span>
            </div>
            <div class="flex-1 h-px bg-gray-200 mx-4"></div>
            <div class="flex items-center gap-2 text-slate-300">
                <div class="w-8 h-8 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center font-bold border border-slate-100">2</div>
                <span>Soal</span>
            </div>
            <div class="flex-1 h-px bg-gray-200 mx-4"></div>
            <div class="flex items-center gap-2 text-slate-300">
                <div class="w-8 h-8 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center font-bold border border-slate-100">3</div>
                <span>Preview</span>
            </div>
            <div class="flex-1 h-px bg-gray-200 mx-4"></div>
            <div class="flex items-center gap-2 text-slate-300">
                <div class="w-8 h-8 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center font-bold border border-slate-100">4</div>
                <span>Publish</span>
            </div>
        </div>

        {{-- FORM DENGAN VALIDASI CUSTOM --}}
        <form id="tryoutForm" action="{{ route('guru.tryout.store') }}" method="POST" novalidate
              class="bg-white p-8 md:p-10 rounded-[32px] shadow-md border border-slate-100">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- JUDUL --}}
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-slate-400 mb-2 uppercase tracking-widest">
                        Judul Tryout <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Tryout Bahasa Indonesia Bab 1"
                           class="input-field w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- TANGGAL --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 mb-2 uppercase tracking-widest">
                        Tanggal Tryout <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date" id="date"
                           value="{{ old('date') }}"
                           min="{{ date('Y-m-d') }}"
                           class="input-field w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- WAKTU --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 mb-2 uppercase tracking-widest">
                        Waktu Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="time" id="time"
                           value="{{ old('time') }}"
                           class="input-field w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- DURASI --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 mb-2 uppercase tracking-widest">
                        Durasi (Menit) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="duration" id="duration"
                           value="{{ old('duration') }}"
                           placeholder="Minimal 45 menit"
                           class="input-field w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- SUBJECT --}}
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 mb-2 uppercase tracking-widest">
                        Mata Pelajaran <span class="text-red-500">*</span>
                    </label>
                    <select name="subject" id="subject"
                            class="input-field w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all bg-white text-sm">
                        <option value="" disabled selected>Pilih mata pelajaran</option>
                        <option value="Bahasa Indonesia" {{ old('subject') == 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                        <option value="MTK" {{ old('subject') == 'MTK' ? 'selected' : '' }}>Matematika</option>
                    </select>
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- TOKEN --}}
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-slate-400 mb-2 uppercase tracking-widest">
                        Token Tryout (Opsional)
                    </label>
                    <input type="text" name="token" id="token"
                           value="{{ old('token') }}"
                           placeholder="Minimal 5 karakter jika diisi"
                           class="input-field w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- TOGGLE FITUR ANTI-CONTEK --}}
                <div class="md:col-span-2 bg-slate-50/80 p-5 rounded-2xl border border-slate-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div class="flex gap-3.5 items-start">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center shrink-0 mt-0.5 border border-purple-200">
                            <i class="ph-bold ph-shield-check text-xl"></i>
                        </div>
                        <div>
                            <label for="anti_cheat" class="text-xs font-black text-slate-800 uppercase tracking-wider block cursor-pointer">
                                Fitur Anti-Contek (Deteksi Pindah Tab/Window)
                            </label>
                            <p class="text-[11px] text-slate-500 font-medium leading-snug mt-0.5">
                                Jika dinonaktifkan, siswa bebas keluar-masuk window/tab browser tanpa peringatan atau submit otomatis.
                            </p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                        <input type="checkbox" name="anti_cheat" id="anti_cheat" value="1" 
                               {{ old('anti_cheat', true) ? 'checked' : '' }} 
                               class="sr-only peer">
                        <div class="w-12 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                    </label>
                </div>

            </div>

            {{-- BUTTONS --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-between items-center gap-4 pt-8 border-t border-slate-50 mt-6">
                <div class="flex gap-3 w-full sm:w-auto">
                    <a href="{{ route('guru.tryout.index') }}"
                       class="flex-1 sm:flex-none text-center px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-bold hover:bg-slate-50 transition-colors">
                        Batal
                    </a>

                    <button type="submit" name="action" value="save"
                            class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-bold hover:bg-slate-100 transition-colors">
                        Simpan
                    </button>
                </div>

                <button type="submit" name="action" value="next"
                        class="w-full sm:w-auto justify-center px-6 py-2.5 rounded-xl bg-[#0052CC] text-white text-sm font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-colors flex items-center gap-2">
                    Simpan & Lanjut ke Soal
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>

        </form>

    </div>
</div>

{{-- 🔥 JAVASCRIPT VALIDASI & UX BORDER 🔥 --}}
<script>
function updateInputBorders() {
    document.querySelectorAll('.input-field').forEach(el => {
        const isFilled = el.value.trim() !== '';
        el.classList.toggle('border-slate-400', isFilled);
    });
}

document.querySelectorAll('.input-field').forEach(el => {
    el.addEventListener('input', function() {
        this.classList.remove('border-red-500', 'bg-red-50/30');
        this.classList.add('border-slate-200');
        const errorP = this.parentElement.querySelector('.error-msg');
        if(errorP) errorP.classList.add('hidden');
        updateInputBorders();
    });
});

document.getElementById('tryoutForm').addEventListener('submit', function(e) {
    let hasError = false;

    const showError = (id, msg) => {
        const input = document.getElementById(id);
        const errorP = input.parentElement.querySelector('.error-msg');
        input.classList.remove('border-slate-200', 'border-slate-400');
        input.classList.add('border-red-500', 'bg-red-50/30');
        if(errorP) { errorP.innerText = msg; errorP.classList.remove('hidden'); }
        hasError = true;
    };

    const clearError = (id) => {
        const input = document.getElementById(id);
        const errorP = input.parentElement.querySelector('.error-msg');
        input.classList.remove('border-red-500', 'bg-red-50/30');
        input.classList.add('border-slate-200');
        if(errorP) errorP.classList.add('hidden');
    };

    ['title', 'date', 'time', 'duration', 'subject', 'token'].forEach(id => clearError(id));

    if (!document.getElementById('title').value.trim()) showError('title', 'Judul tryout wajib diisi.');
    if (!document.getElementById('date').value) showError('date', 'Pilih tanggal pelaksanaan.');
    if (!document.getElementById('time').value) showError('time', 'Atur waktu mulai tryout.');
    if (!document.getElementById('subject').value) showError('subject', 'Silakan pilih mata pelajaran.');

    const dur = document.getElementById('duration').value;
    if (!dur) showError('duration', 'Durasi wajib diisi.');
    else if (parseInt(dur) < 44) showError('duration', 'Durasi tryout minimal adalah 45 menit.');

    const token = document.getElementById('token').value.trim();
    if (token && token.length < 5) showError('token', 'Token minimal harus terdiri dari 5 karakter.');

    if (hasError) {
        e.preventDefault();
        const firstError = document.querySelector('.border-red-500');
        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

document.addEventListener('DOMContentLoaded', updateInputBorders);
</script>

</x-app-layout>
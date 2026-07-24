<x-app-layout>
    @section('title', 'Edit Tryout')

<div class="relative bg-slate-50/50">

    <div class="max-w-4xl mx-auto py-10 px-6">

        {{-- HEADER --}}
        <div class="flex items-start gap-4 mb-8">
            <a href="{{ route('guru.tryout.index') }}" 
               class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition-colors shrink-0 mt-1 shadow-sm bg-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-black text-[#0052CC]">
                    {{ isset($tryout) ? 'Edit ' . $tryout->title : 'Buat Tryout Baru' }}
                </h1>
                <p class="text-xs text-slate-500 font-medium">Perbarui informasi dasar tryout</p>
            </div>
        </div>

        {{-- STEPPER --}}
        <div class="flex items-center mb-10 text-xs font-medium px-2">
            <div class="flex items-center gap-2 text-[#0052CC]">
                <div class="w-8 h-8 bg-[#0052CC] text-white rounded-full flex items-center justify-center font-bold shadow-sm ring-4 ring-blue-100">1</div>
                <span class="font-bold">Informasi</span>
            </div>

            <div class="flex-1 h-px bg-[#0052CC]/30 mx-4"></div>

            <a href="{{ route('guru.tryout.questions', $tryout->id) }}" class="flex items-center gap-2 text-slate-400 hover:text-[#0052CC] transition-colors group">
                <div class="w-8 h-8 bg-white text-slate-400 group-hover:text-[#0052CC] rounded-full flex items-center justify-center font-bold border border-slate-200 group-hover:border-[#0052CC] transition-all">2</div>
                <span>Soal</span>
            </a>

            <div class="flex-1 h-px bg-[#0052CC]/30 mx-4"></div>

            <a href="{{ route('guru.tryout.preview', $tryout->id) }}" class="flex items-center gap-2 text-slate-400 hover:text-[#0052CC] transition-colors group">
                <div class="w-8 h-8 bg-white text-slate-400 group-hover:text-[#0052CC] rounded-full flex items-center justify-center font-bold border border-slate-200 group-hover:border-[#0052CC] transition-all">3</div>
                <span>Preview</span>
            </a>

            <div class="flex-1 h-px bg-gray-200 mx-4"></div>

            <div class="flex items-center gap-2 text-slate-300">
                <div class="w-8 h-8 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center font-bold border border-slate-100">4</div>
                <span>Publish</span>
            </div>
        </div>

        {{-- FORM --}}
        <form id="tryoutForm" action="{{ route('guru.tryout.update', $tryout->id) }}" 
              method="POST" novalidate
              class="bg-white p-8 md:p-10 rounded-[32px] shadow-md border border-slate-100">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- JUDUL --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Judul Tryout <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title"
                           value="{{ old('title', $tryout->title) }}"
                           placeholder="Contoh: Tryout Bahasa Indonesia Bab 1"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- TANGGAL --}}
                @php 
                    $dateValue = \Carbon\Carbon::parse($tryout->schedule)->format('Y-m-d');
                    $timeValue = \Carbon\Carbon::parse($tryout->schedule)->format('H:i');
                @endphp

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Tanggal Tryout <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date" id="date"
                           value="{{ $dateValue }}"
                           min="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- WAKTU --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Waktu Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="time" id="time"
                           value="{{ $timeValue }}"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- DURASI --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Durasi (Menit) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="duration" id="duration"
                           value="{{ old('duration', $tryout->duration) }}"
                           placeholder="Minimal 45 menit"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- SUBJECT --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Mata Pelajaran <span class="text-red-500">*</span>
                    </label>
                    <select name="subject" id="subject"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all bg-white text-sm">
                        <option value="Bahasa Indonesia" {{ old('subject', $tryout->subject) == 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                        <option value="MTK" {{ old('subject', $tryout->subject) == 'MTK' ? 'selected' : '' }}>Matematika</option>
                    </select>
                    <p class="error-msg text-red-500 text-[10px] mt-1 hidden italic font-medium"></p>
                </div>

                {{-- TOKEN --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Token Tryout (Opsional)
                    </label>
                    <input type="text" name="token" id="token"
                           value="{{ old('token', $tryout->token) }}"
                           placeholder="Minimal 5 karakter jika diisi"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] outline-none transition-all text-sm">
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
                               {{ old('anti_cheat', $tryout->anti_cheat ?? true) ? 'checked' : '' }} 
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

                    {{-- 🔥 Button Perbarui: Pake AJAX (Stay di Halaman) --}}
                    <button type="button" id="btnUpdate" onclick="updateInformasi(event)"
                            class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-bold hover:bg-slate-100 transition-colors">
                        Perbarui
                    </button>
                </div>

                {{-- Button Lanjut: Pake Submit Biasa (Redirect ke Step 2) --}}
                <button type="submit" name="action" value="next"
                        class="w-full sm:w-auto justify-center px-6 py-2.5 rounded-xl bg-[#0052CC] text-white text-sm font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-colors flex items-center gap-2">
                    Lanjut Edit Soal
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>

        </form>

    </div>
</div>

<script>
// --- LOGIKA VALIDASI REUSABLE ---
function validateForm() {
    let hasError = false;

    const showError = (id, msg) => {
        const input = document.getElementById(id);
        const errorP = input.parentElement.querySelector('.error-msg');
        input.classList.add('border-red-500', 'bg-red-50/30');
        if(errorP) { errorP.innerText = msg; errorP.classList.remove('hidden'); }
        hasError = true;
    };

    const clearError = (id) => {
        const input = document.getElementById(id);
        const errorP = input.parentElement.querySelector('.error-msg');
        input.classList.remove('border-red-500', 'bg-red-50/30');
        if(errorP) errorP.classList.add('hidden');
    };

    ['title', 'date', 'time', 'duration', 'subject', 'token'].forEach(id => clearError(id));

    // Validasi Basic
    if (!document.getElementById('title').value.trim()) showError('title', 'Judul wajib diisi.');
    if (!document.getElementById('date').value) showError('date', 'Pilih tanggal.');
    if (!document.getElementById('time').value) showError('time', 'Atur waktu mulai.');
    
    // Validasi Waktu Masa Lalu
    const inputDate = document.getElementById('date').value;
    const inputTime = document.getElementById('time').value;
    if (inputDate && inputTime) {
        const selected = new Date(inputDate + 'T' + inputTime);
        if (selected < new Date()) showError('time', 'Waktu sudah lewat.');
    }

    // Validasi Durasi
    const dur = document.getElementById('duration').value;
    if (!dur) showError('duration', 'Durasi wajib diisi.');
    else if (parseInt(dur) < 45) showError('duration', 'Minimal 45 menit.');

    // Validasi Token
    const token = document.getElementById('token').value.trim();
    if (token && token.length < 5) showError('token', 'Minimal 5 karakter.');

    return !hasError;
}

// --- AJAX UPDATE (STAY ON PAGE) ---
function updateInformasi(event) {
    if (!validateForm()) return;

    const btn = event.currentTarget;
    const form = document.getElementById('tryoutForm');
    const formData = new FormData(form);
    
    // Ambil URL yang benar menggunakan getAttribute
    const actionUrl = form.getAttribute('action');

    const originalContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<i class="ph-bold ph-circle-notch animate-spin text-base"></i>`;

    fetch(actionUrl, { // Pake actionUrl yang sudah diperbaiki
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(data => {
        if (data.success) {
            window.dispatchEvent(new CustomEvent('toast-event', { 
                detail: data.message 
            }));
        }
    })
    .catch(error => {
        window.dispatchEvent(new CustomEvent('toast-event', { 
            detail: 'Gagal memperbarui informasi tryout.' 
        }));
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalContent;
    });
}

// --- SUBMIT BIASA (FOR NEXT STEP) ---
document.getElementById('tryoutForm').addEventListener('submit', function(e) {
    const btnNext = document.querySelector('button[value="next"]');
    // Jika tombol yang diklik adalah Lanjut, jalankan validasi
    if (e.submitter && e.submitter.value === 'next') {
        if (!validateForm()) {
            e.preventDefault();
            const firstError = document.querySelector('.border-red-500');
            if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
});

// Clear error on typing
document.querySelectorAll('input, select').forEach(el => {
    el.addEventListener('input', function() {
        this.classList.remove('border-red-500', 'bg-red-50/30');
        const errorP = this.parentElement.querySelector('.error-msg');
        if(errorP) errorP.classList.add('hidden');
    });
});
</script>

</x-app-layout>
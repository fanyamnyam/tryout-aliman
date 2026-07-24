<x-app-layout>
    @section('title', 'Bank Soal')

<div class="relative bg-slate-50/50">

    <div class="max-w-5xl ml-10 py-10 px-6">

        {{-- HEADER --}}
        @php
            \Carbon\Carbon::setLocale('id'); 
            $tgl = \Carbon\Carbon::parse($tryout->schedule)->translatedFormat('d F Y');
            $jam = \Carbon\Carbon::parse($tryout->schedule)->format('H:i');
        @endphp

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
            <div class="flex items-start gap-4">
                <a href="{{ route('guru.tryout.index') }}" class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition-colors shrink-0 mt-1 shadow-sm bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-black text-[#0052CC]">Kelola Tryout</h1>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-12 gap-y-1.5 mt-2 text-xs font-semibold text-slate-500">
                        <div class="flex items-center gap-2"><span>📝</span> {{ $tryout->title }}</div>
                        <div class="flex items-center gap-2"><span>⏰</span> {{ $jam }} WIB</div>
                        <div class="flex items-center gap-2"><span>📅</span> {{ $tgl }}</div>
                        <div class="flex items-center gap-2"><span>⏳</span> {{ $tryout->duration }} Menit</div>
                    </div>
                </div>
            </div>

            <a href="{{ route('guru.tryout.preview', $tryout->id) }}" class="inline-flex items-center justify-center gap-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white px-5 py-2.5 rounded-xl font-bold text-sm transition-colors border border-emerald-200 shadow-sm shrink-0">
                <i class="ph-bold ph-eye text-lg"></i>
                Preview Soal
            </a>
        </div>

        {{-- STEPPER --}}
        <div class="flex items-center mb-10 text-xs font-medium px-2">
            <a href="{{ route('guru.tryout.edit', $tryout->id) }}" class="flex items-center gap-2 text-[#0052CC] hover:opacity-80 transition-opacity">
                <div class="w-8 h-8 bg-[#0052CC] text-white rounded-full flex items-center justify-center font-bold shadow-sm">1</div>
                <span>Informasi</span>
            </a>
            <div class="flex-1 h-px bg-[#0052CC]/30 mx-4"></div>
            
            <div class="flex items-center gap-2 text-[#0052CC]">
                <div class="w-8 h-8 bg-[#0052CC] text-white rounded-full flex items-center justify-center font-bold shadow-sm ring-4 ring-blue-100">2</div>
                <span class="font-bold">Soal</span>
            </div>
            <div class="flex-1 h-px bg-gray-200 mx-4"></div>
            
            <a href="{{ route('guru.tryout.preview', $tryout->id) }}" class="flex items-center gap-2 text-slate-400 hover:text-[#0052CC] transition-colors">
                <div class="w-8 h-8 bg-slate-100 text-slate-500 rounded-full flex items-center justify-center font-bold border border-slate-200">3</div>
                <span>Preview</span>
            </a>
            <div class="flex-1 h-px bg-gray-200 mx-4"></div>
            
            <div class="flex items-center gap-2 text-slate-300">
                <div class="w-8 h-8 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center font-bold border border-slate-100">4</div>
                <span>Publish</span>
            </div>
        </div>

        <div class="flex flex-col md:flex-row gap-8 mb-20">

            {{-- FORM SOAL DENGAN ALPINE.JS --}}
            <div class="flex-1">
                {{-- 🔥 ALPINE DATA DINAMIS --}}
                <form id="questionForm" 
                      x-data="{ jenisSoal: 'pilihan_ganda', jumlahOpsi: 3 }" 
                      @set-form-data.window="jenisSoal = $event.detail.type; jumlahOpsi = $event.detail.jumlahOpsi"
                      action="{{ route('guru.tryout.questions.store', $tryout->id) }}" method="POST" enctype="multipart/form-data" class="bg-white px-8 pb-8 pt-5 rounded-[32px] shadow-md border border-slate-100 space-y-6">

                    @csrf
                    <input type="hidden" name="question_id" id="question_id">
                    <input type="hidden" name="remove_question_image" id="remove_question_image" value="0">
                    <input type="hidden" name="remove_explanation_image" id="remove_explanation_image" value="0">
                    {{-- Hidden input agar JS biasa bisa membaca jumlah opsi yang aktif --}}
                    <input type="hidden" id="hidden_jumlah_opsi" name="jumlah_opsi" :value="jumlahOpsi">

                    {{-- 🔥 HEADER FORM & DROPDOWN JENIS SOAL --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-5 mb-2 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-[#0052CC]">
                                <i class="ph-bold ph-pencil-simple-line text-xl"></i>
                            </div>
                            <h2 id="formTitle" class="text-2xl font-black text-slate-800 tracking-tight">Soal {{ $questions->count() + 1 }}</h2>
                        </div>
                        
                        <div class="relative group shrink-0">
                            <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-[10px] font-bold text-[#0052CC] uppercase tracking-widest z-10">
                                Jenis Soal
                            </label>
                            <select name="type" id="question_type" x-model="jenisSoal" @change="validateForm()"
                                    class="appearance-none bg-white border-2 border-slate-200 text-slate-700 font-bold text-sm px-5 py-3 pr-11 rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-50 focus:border-[#0052CC] hover:border-slate-300 cursor-pointer transition-all shadow-sm w-full sm:w-[260px]">
                                <option value="pilihan_ganda">Pilihan Ganda Biasa</option>
                                <option value="ganda_kompleks">Ganda Kompleks (Banyak Jawaban)</option>
                                <option value="benar_salah">Benar / Salah</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400 group-hover:text-[#0052CC] transition-colors">
                                <i class="ph-bold ph-caret-down text-sm"></i>
                            </div>
                        </div>
                    </div>

                    {{-- PERTANYAAN --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pertanyaan <span class="text-red-500">*</span></label>
                            
                            {{-- TOOLBAR FORMATTING --}}
                            <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl border border-slate-200">
                                <button type="button" onclick="insertFormat('question', '<b>', '</b>')" 
                                        class="w-7 h-7 bg-white hover:bg-slate-50 text-slate-700 font-black text-xs rounded-lg border border-slate-200 flex items-center justify-center transition-all shadow-sm" title="Tebal (Bold)">
                                    B
                                </button>
                                <button type="button" onclick="insertFormat('question', '<i>', '</i>')" 
                                        class="w-7 h-7 bg-white hover:bg-slate-50 text-slate-700 italic font-bold text-xs rounded-lg border border-slate-200 flex items-center justify-center transition-all shadow-sm" title="Miring (Italic)">
                                    I
                                </button>
                                <button type="button" onclick="insertFormat('question', '<u>', '</u>')" 
                                        class="w-7 h-7 bg-white hover:bg-slate-50 text-slate-700 underline font-bold text-xs rounded-lg border border-slate-200 flex items-center justify-center transition-all shadow-sm" title="Garis Bawah (Underline)">
                                    U
                                </button>
                                <button type="button" onclick="insertTab('question')" 
                                        class="px-2 h-7 bg-white hover:bg-slate-50 text-slate-600 font-bold text-[10px] uppercase rounded-lg border border-slate-200 flex items-center justify-center transition-all shadow-sm gap-1" title="Indendasi / Tab">
                                    <i class="ph-bold ph-text-indent text-xs"></i> Tab
                                </button>
                            </div>
                        </div>
                        <textarea name="question" id="question" 
                                  oninput="autoResize(this); updateLivePreview('question'); validateForm(); saveToLocalStorage();" 
                                  placeholder="Ketikkan soal..." 
                                  class="input-field w-full border border-slate-200 rounded-2xl p-4 text-sm transition-all focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] min-h-[100px] max-h-[350px] resize-none overflow-y-auto"></textarea>
                        <div id="live_preview_question" class="mt-2 p-3 bg-blue-50/40 rounded-xl border border-blue-100/60 text-xs text-slate-700 whitespace-pre-line hidden"></div>
                    </div>

                    {{-- DRAG & DROP SOAL --}}
                    <div class="relative group/upload">
                        <label id="dropzone-question" class="block border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center cursor-pointer hover:bg-slate-50 hover:border-[#0052CC]/50 transition-all text-slate-500">
                            <img id="preview-question" class="max-w-[200px] max-h-48 object-contain mx-auto mb-2 hidden rounded-xl shadow-sm border border-slate-100">
                            <p id="filename-question" class="text-[10px] font-semibold text-[#0052CC] text-center mb-3 hidden break-words px-4"></p>
                            <img src="{{ asset('images/upload.png') }}" id="icon-question" class="w-10 mx-auto mb-3 opacity-60 group-hover/upload:opacity-100 transition-opacity">
                            <p id="text-question" class="font-medium text-xs">Upload gambar soal <span class="text-[10px] font-normal text-slate-400 block mt-1">(Max 2MB. Klik atau Drag & Drop gambar)</span></p>
                            <input type="file" name="question_image" id="question_image" accept="image/*" class="hidden">
                        </label>
                        <button type="button" onclick="removeImage('question')" id="remove-question" class="hidden absolute top-3 right-3 bg-white text-red-500 hover:bg-red-500 hover:text-white border border-slate-200 rounded-full p-1.5 shadow-sm transition-all">
                            <i class="ph-bold ph-x text-xs"></i>
                        </button>
                    </div>

                    {{-- 🔥 AREA OPSI & JAWABAN DINAMIS --}}
                    <div class="bg-slate-50/50 p-6 rounded-[24px] border border-slate-100">
                        <label class="text-[10px] font-bold text-slate-400 mb-4 block uppercase tracking-widest">
                            Pilihan Jawaban & Kunci 
                            <span x-show="jenisSoal === 'ganda_kompleks'" x-cloak class="text-[#0052CC] normal-case tracking-normal font-semibold ml-1">(Centang semua yang benar)</span>
                            <span x-show="jenisSoal === 'benar_salah'" x-cloak class="text-[#0052CC] normal-case tracking-normal font-semibold ml-1">(Pilih B/S untuk tiap pernyataan)</span>
                            <span class="text-red-500">*</span>
                        </label>
                        
                        <div class="space-y-3">
                            {{-- LOOP SAMPAI 5 (E), TAPI DI-HIDE OLEH ALPINE JIKA TIDAK DIPERLUKAN --}}
                            @foreach(['A','B','C','D','E'] as $index => $opt)
                            @php $lowerOpt = strtolower($opt); @endphp
                            
                            {{-- Aturan Muncul: Jika PG, hanya muncul 4 (0,1,2,3). Jika lain, muncul sesuai jumlahOpsi --}}
                            <div x-show="jenisSoal === 'pilihan_ganda' ? {{ $index }} < 4 : {{ $index }} < jumlahOpsi" x-transition.opacity.duration.300ms
                                 class="flex flex-col gap-3 bg-white p-3 rounded-2xl border border-slate-200 focus-within:border-[#0052CC] focus-within:ring-2 focus-within:ring-[#0052CC]/10 transition-all shadow-sm">
                                <div class="flex gap-3 items-center">
                                    
                                    {{-- KIRI: PENENTU JAWABAN --}}
                                    <div class="pl-2 flex items-center justify-center shrink-0 min-w-[28px]">
                                        {{-- 1. Pilihan Ganda --}}
                                        <div x-show="jenisSoal === 'pilihan_ganda'">
                                            <input type="radio" name="correct_pg" value="{{ $opt }}" class="w-5 h-5 text-[#0052CC] focus:ring-[#0052CC] cursor-pointer">
                                        </div>
                                        {{-- 2. Ganda Kompleks --}}
                                        <div x-show="jenisSoal === 'ganda_kompleks'" x-cloak>
                                            <input type="checkbox" name="correct_pgk_{{ $lowerOpt }}" value="1" class="w-5 h-5 text-[#0052CC] focus:ring-[#0052CC] rounded cursor-pointer">
                                        </div>
                                        {{-- 3. Benar Salah --}}
                                        <div x-show="jenisSoal === 'benar_salah'" x-cloak class="flex gap-2">
                                            <label class="flex items-center gap-1 cursor-pointer hover:bg-slate-50 p-1 rounded transition-colors text-[10px] font-black text-slate-500 border border-slate-200">
                                                <input type="radio" name="correct_bs_{{ $lowerOpt }}" value="benar" class="w-3.5 h-3.5 text-emerald-500 focus:ring-emerald-500"> B
                                            </label>
                                            <label class="flex items-center gap-1 cursor-pointer hover:bg-slate-50 p-1 rounded transition-colors text-[10px] font-black text-slate-500 border border-slate-200">
                                                <input type="radio" name="correct_bs_{{ $lowerOpt }}" value="salah" class="w-3.5 h-3.5 text-rose-500 focus:ring-rose-500"> S
                                            </label>
                                        </div>
                                    </div>

                                    {{-- LABEL ABJAD / ANGKA --}}
                                    <span class="font-black text-slate-700 w-6 text-center text-sm shrink-0" x-text="jenisSoal === 'benar_salah' ? '{{ $index + 1 }}' : '{{ $opt }}'"></span>
                                    
                                    {{-- TEKS OPSI --}}
                                    <textarea name="opt_{{ $lowerOpt }}" id="opt_{{ $lowerOpt }}" rows="1" 
                                              oninput="autoResize(this); updateLivePreview('opt_{{ $lowerOpt }}'); validateForm(); saveToLocalStorage();" 
                                              :placeholder="jenisSoal === 'benar_salah' ? 'Isi pernyataan {{ $index + 1 }}...' : 'Isi teks pilihan {{ $opt }}...'" 
                                              class="input-field flex-1 border-none focus:ring-0 px-2 py-1.5 text-sm text-slate-700 bg-transparent min-w-0 min-h-[38px] max-h-[160px] resize-none overflow-y-auto"></textarea>
                                    
                                    {{-- TOOLBAR FORMATTING OPSI --}}
                                    <div class="flex items-center gap-0.5 bg-slate-100 p-0.5 rounded-lg border border-slate-200 shrink-0">
                                        <button type="button" onclick="insertFormat('opt_{{ $lowerOpt }}', '<b>', '</b>')" class="w-6 h-6 bg-white hover:bg-slate-50 text-slate-700 font-black text-[11px] rounded border border-slate-200 flex items-center justify-center transition-all shadow-sm" title="Bold (Tebal)">B</button>
                                        <button type="button" onclick="insertFormat('opt_{{ $lowerOpt }}', '<i>', '</i>')" class="w-6 h-6 bg-white hover:bg-slate-50 text-slate-700 italic font-bold text-[11px] rounded border border-slate-200 flex items-center justify-center transition-all shadow-sm" title="Italic (Miring)">I</button>
                                    </div>

                                    {{-- UPLOAD GAMBAR OPSI --}}
                                    <label class="cursor-pointer text-slate-400 hover:text-[#0052CC] p-1.5 rounded-xl hover:bg-blue-50 transition-colors shrink-0 group/icon" title="Unggah Gambar">
                                        <i class="ph-bold ph-image text-xl group-hover/icon:scale-110 transition-transform"></i>
                                        <input type="file" name="image_{{ $lowerOpt }}" id="image_{{ $lowerOpt }}" accept="image/*" class="hidden" onchange="previewOptionImage(this, '{{ $lowerOpt }}')">
                                    </label>
                                    <input type="hidden" name="remove_image_{{ $lowerOpt }}" id="remove_image_{{ $lowerOpt }}" value="0">

                                    {{-- 🔥 TOMBOL HAPUS OPSI (Hanya di D dan E, dan hanya muncul jika dia opsi yang terakhir) --}}
                                    @if($index >= 3)
                                    <button type="button" 
                                            x-show="jenisSoal !== 'pilihan_ganda' && jumlahOpsi > 3 && {{ $index }} === jumlahOpsi - 1" x-cloak
                                            @click="hapusOpsi('{{ $lowerOpt }}'); jumlahOpsi--; setTimeout(() => { validateForm(); updateInputBorders(); saveToLocalStorage(); }, 50);"
                                            class="text-rose-400 hover:text-white hover:bg-rose-500 p-1.5 rounded-xl transition-all shrink-0 focus:outline-none" title="Hapus Opsi">
                                        <i class="ph-bold ph-trash text-lg"></i>
                                    </button>
                                    @endif
                                </div>
                                
                                {{-- Preview Gambar Opsi --}}
                                <div id="preview_container_{{ $lowerOpt }}" class="hidden ml-16 relative w-max">
                                    <img id="preview_img_{{ $lowerOpt }}" class="h-16 w-auto object-contain rounded-lg border border-slate-200 shadow-sm">
                                    <button type="button" onclick="removeOptionImage('{{ $lowerOpt }}')" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 shadow-sm hover:bg-red-600 transition-colors">
                                        <i class="ph-bold ph-x text-[10px]"></i>
                                    </button>
                                </div>
                                {{-- Live Format Preview Opsi --}}
                                <div id="live_preview_opt_{{ $lowerOpt }}" class="hidden ml-16 text-xs text-slate-600 font-medium whitespace-pre-line p-2 bg-blue-50/50 rounded-lg border border-blue-100"></div>
                            </div>
                            @endforeach
                        </div>

                        {{-- 🔥 TOMBOL TAMBAH OPSI DINAMIS --}}
                        <div x-show="jenisSoal !== 'pilihan_ganda' && jumlahOpsi < 5" x-cloak
                             @click="jumlahOpsi++; validateForm(); setTimeout(()=>updateInputBorders(),50);" 
                             class="border-2 border-dashed border-[#0052CC]/30 bg-blue-50/30 rounded-2xl p-3.5 text-center cursor-pointer hover:bg-blue-50 hover:border-[#0052CC] transition-all group mt-3">
                            <span class="font-bold text-xs text-[#0052CC] group-hover:text-blue-700" 
                                  x-text="jenisSoal === 'benar_salah' ? '+ Tambah Pernyataan Baru' : '+ Tambah Opsi Baru'"></span>
                        </div>
                    </div>

                    {{-- PEMBAHASAN --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pembahasan <span class="text-red-500">*</span></label>
                            
                            {{-- TOOLBAR FORMATTING PEMBAHASAN --}}
                            <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl border border-slate-200">
                                <button type="button" onclick="insertFormat('explanation', '<b>', '</b>')" 
                                        class="w-7 h-7 bg-white hover:bg-slate-50 text-slate-700 font-black text-xs rounded-lg border border-slate-200 flex items-center justify-center transition-all shadow-sm" title="Tebal (Bold)">
                                    B
                                </button>
                                <button type="button" onclick="insertFormat('explanation', '<i>', '</i>')" 
                                        class="w-7 h-7 bg-white hover:bg-slate-50 text-slate-700 italic font-bold text-xs rounded-lg border border-slate-200 flex items-center justify-center transition-all shadow-sm" title="Miring (Italic)">
                                    I
                                </button>
                                <button type="button" onclick="insertFormat('explanation', '<u>', '</u>')" 
                                        class="w-7 h-7 bg-white hover:bg-slate-50 text-slate-700 underline font-bold text-xs rounded-lg border border-slate-200 flex items-center justify-center transition-all shadow-sm" title="Garis Bawah (Underline)">
                                    U
                                </button>
                                <button type="button" onclick="insertTab('explanation')" 
                                        class="px-2 h-7 bg-white hover:bg-slate-50 text-slate-600 font-bold text-[10px] uppercase rounded-lg border border-slate-200 flex items-center justify-center transition-all shadow-sm gap-1" title="Indendasi / Tab">
                                    <i class="ph-bold ph-text-indent text-xs"></i> Tab
                                </button>
                            </div>
                        </div>
                        <textarea name="explanation" id="explanation" 
                                  oninput="autoResize(this); updateLivePreview('explanation'); validateForm(); saveToLocalStorage();" 
                                  placeholder="Ketikkan pembahasan..." 
                                  class="input-field w-full border border-slate-200 rounded-2xl p-4 text-sm transition-all focus:ring-2 focus:ring-[#0052CC]/20 focus:border-[#0052CC] min-h-[100px] max-h-[300px] resize-none overflow-y-auto"></textarea>
                        <div id="live_preview_explanation" class="mt-2 p-3 bg-blue-50/40 rounded-xl border border-blue-100/60 text-xs text-slate-700 whitespace-pre-line hidden"></div>
                    </div>

                    {{-- DRAG & DROP PEMBAHASAN --}}
                    <div class="relative group/upload">
                        <label id="dropzone-explanation" class="block border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center cursor-pointer hover:bg-slate-50 hover:border-[#0052CC]/50 transition-all text-slate-500">
                            <img id="preview-explanation" class="max-w-[200px] max-h-48 object-contain mx-auto mb-2 hidden rounded-xl shadow-sm border border-slate-100">
                            <p id="filename-explanation" class="text-[10px] font-semibold text-[#0052CC] text-center mb-3 hidden break-words px-4"></p>
                            <img src="{{ asset('images/upload.png') }}" id="icon-explanation" class="w-10 mx-auto mb-3 opacity-60 group-hover/upload:opacity-100 transition-opacity">
                            <p id="text-explanation" class="font-medium text-xs">Upload gambar pembahasan <span class="text-[10px] font-normal text-slate-400 block mt-1">(Max 2MB. Klik atau Drag & Drop gambar)</span></p>
                            <input type="file" name="explanation_image" id="explanation_image" accept="image/*" class="hidden">
                        </label>
                        <button type="button" onclick="removeImage('explanation')" id="remove-explanation" class="hidden absolute top-3 right-3 bg-white text-red-500 hover:bg-red-500 hover:text-white border border-slate-200 rounded-full p-1.5 shadow-sm transition-all">
                            <i class="ph-bold ph-x text-xs"></i>
                        </button>
                    </div>

                    <button type="submit" id="submitBtn" class="w-full bg-[#0052CC] hover:bg-blue-700 text-white py-3.5 rounded-2xl font-bold text-sm opacity-50 transition-colors shadow-lg shadow-blue-200" disabled>+ Simpan Soal</button>
                </form>
            </div>

            {{-- SIDEBAR LIST --}}
            <div class="w-full md:w-[280px] shrink-0">
                <div id="sortable-list" class="space-y-3">
                    @foreach($questions as $index => $q)
                    <div data-id="{{ $q->id }}" data-question='@json($q)' data-number="{{ $index + 1 }}" onclick="loadQuestion(this)" class="question-card relative bg-white border border-slate-200 rounded-2xl p-4 cursor-pointer hover:border-[#0052CC] hover:shadow-md transition-all duration-200 group">
                        <div class="flex items-start gap-2">
                            <div class="mt-0.5 drag-handle cursor-grab active:cursor-grabbing text-slate-300 hover:text-[#0052CC] p-1 -ml-1 rounded transition-colors" onclick="event.stopPropagation()"><i class="ph-bold ph-dots-six-vertical text-lg"></i></div>
                            <div class="pr-6 overflow-hidden text-left">
                                <p class="font-bold text-xs text-slate-800 soal-number-text">Soal {{ $index + 1 }}</p>
                                <p class="text-[10px] text-slate-400 truncate mt-1">{{ Str::limit($q->question, 30) }}</p>
                            </div>
                        </div>
                        <button type="button" onclick="openDeleteModal(event, '{{ $q->id }}')" class="absolute top-3 right-3 text-red-400 hover:text-white hover:bg-red-500 p-1.5 rounded-lg transition-all bg-red-50/50 shadow-sm">
                            <i class="ph-bold ph-trash text-xs"></i>
                        </button>
                    </div>
                    @endforeach
                </div>

                {{-- DRAFT CARD (SOAL BARU) --}}
                <div id="draft-card" onclick="resetForm()" class="relative bg-white border border-slate-200 rounded-2xl p-4 cursor-pointer transition-all duration-200 hidden mt-3">
                    <div class="pl-7 pr-8 text-left">
                        <p class="font-bold text-xs text-[#0052CC] soal-number-text">Soal {{ $questions->count() + 1 }}</p>
                        <p class="text-[10px] text-[#0052CC]/70 truncate mt-1 italic">Menulis soal baru...</p>
                    </div>
                    <button type="button" onclick="clearDraft(event)" class="absolute top-3 right-3 text-red-400 hover:text-white hover:bg-red-500 p-1.5 rounded-lg transition-all bg-red-50/50 shadow-sm">
                        <i class="ph-bold ph-trash text-xs"></i>
                    </button>
                </div>
                
                {{-- TAMBAH SOAL --}}
                <div onclick="resetForm()" class="border-2 border-dashed border-[#0052CC]/30 bg-blue-50/30 rounded-2xl p-4 text-center cursor-pointer hover:bg-blue-50 hover:border-[#0052CC] transition-all group mt-3">
                    <span class="font-bold text-xs text-[#0052CC] group-hover:text-blue-700">+ Tambah Soal Baru</span>
                </div>

                {{-- TOMBOL SIMPAN DRAFT TRYOUT --}}
                <button type="button" onclick="saveDraft(event)" class="w-full mt-3 flex items-center justify-center gap-2 bg-[#0052CC] border border-[#0052CC] text-white hover:bg-blue-700 py-3 rounded-2xl font-bold text-xs transition-colors shadow-md shadow-blue-200">
                    <i class="ph-bold ph-floppy-disk text-base"></i>
                    Simpan Draft Tryout
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL DELETE --}}
    <div id="deleteModal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeDeleteModal()"></div>
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="relative bg-white rounded-[32px] text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-md w-full p-8 border border-slate-100">
                <div class="flex items-center justify-center w-14 h-14 mx-auto bg-red-50 rounded-2xl mb-5 border border-red-100"><i class="ph-bold ph-warning-octagon text-red-500 text-2xl"></i></div>
                <h3 class="text-xl font-black text-slate-900 text-center mb-2">Hapus Soal?</h3>
                <p class="text-xs text-slate-500 text-center mb-8 leading-relaxed">Apakah Anda yakin ingin menghapus <strong id="delete-soal-label" class="text-slate-800">Soal ini</strong> secara permanen?</p>
                <form id="deleteForm" method="POST" action="">
                    @csrf @method('DELETE')
                    <div class="flex gap-3">
                        <button type="button" onclick="closeDeleteModal()" class="flex-1 py-3 bg-slate-100 text-slate-700 rounded-xl font-bold text-sm hover:bg-slate-200 transition-colors">Batal</button>
                        <button type="submit" class="flex-1 py-3 bg-red-600 text-white rounded-xl font-bold text-sm hover:bg-red-700 transition-colors shadow-lg shadow-red-200">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style> [x-cloak] { display: none !important; } </style>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
// --- HELPER FORMATTING TOOLBAR & AUTO-RESIZE ---
function autoResize(el) {
    if (!el) return;
    el.style.height = 'auto';
    const computedMax = parseInt(window.getComputedStyle(el).maxHeight) || 300;
    el.style.height = Math.min(el.scrollHeight, computedMax) + 'px';
}

function updateLivePreview(fieldId) {
    const input = document.getElementById(fieldId);
    const preview = document.getElementById('live_preview_' + fieldId);
    if (!input || !preview) return;
    const val = input.value.trim();
    if (val && (val.includes('<b') || val.includes('<i') || val.includes('<u') || val.includes('\n'))) {
        preview.innerHTML = '<span class="font-bold text-[10px] text-[#0052CC] block mb-1 uppercase tracking-wider">Tampilan Format Live:</span>' + val;
        preview.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
    }
}

function updateAllPreviewsAndResize() {
    ['question', 'explanation', 'opt_a', 'opt_b', 'opt_c', 'opt_d', 'opt_e'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            autoResize(el);
            updateLivePreview(id);
        }
    });
}

function insertFormat(fieldId, tagOpen, tagClose) {
    const textarea = document.getElementById(fieldId);
    if (!textarea) return;
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = textarea.value;
    const selected = text.substring(start, end);
    const replacement = tagOpen + (selected || '') + tagClose;
    textarea.value = text.substring(0, start) + replacement + text.substring(end);
    textarea.selectionStart = start + tagOpen.length;
    textarea.selectionEnd = start + tagOpen.length + (selected ? selected.length : 0);
    textarea.focus();
    autoResize(textarea);
    updateLivePreview(fieldId);
    if (typeof saveToLocalStorage === 'function') saveToLocalStorage();
}

function insertTab(fieldId) {
    const textarea = document.getElementById(fieldId);
    if (!textarea) return;
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = textarea.value;
    const tabStr = "\t";
    textarea.value = text.substring(0, start) + tabStr + text.substring(end);
    textarea.selectionStart = textarea.selectionEnd = start + tabStr.length;
    textarea.focus();
    autoResize(textarea);
    updateLivePreview(fieldId);
    if (typeof saveToLocalStorage === 'function') saveToLocalStorage();
}

document.addEventListener('DOMContentLoaded', function() {
    ['question', 'explanation', 'opt_a', 'opt_b', 'opt_c', 'opt_d', 'opt_e'].forEach(id => {
        const textarea = document.getElementById(id);
        if (textarea) {
            textarea.addEventListener('keydown', function(e) {
                if (e.key === 'Tab') {
                    e.preventDefault();
                    insertTab(id);
                }
            });
        }
    });
    setTimeout(updateAllPreviewsAndResize, 100);
});

// --- GLOBAL STATE ---
let unsavedNewQuestion = null; 

function getDraftStorageKey() {
    const qId = document.getElementById('question_id').value || 'new';
    return `draft_to_{{ $tryout->id }}_q_${qId}`;
}

document.getElementById('questionForm').addEventListener('submit', function() {
    localStorage.removeItem(getDraftStorageKey());
    unsavedNewQuestion = null; 
});

// --- LOCAL STORAGE AUTOSAVE DENGAN BANYAK TIPE ---
function saveToLocalStorage() {
    const data = getFormData();
    if (data.question || data.explanation || data.opt_a || data.opt_b || data.opt_c || data.opt_d || data.opt_e) {
        localStorage.setItem(getDraftStorageKey(), JSON.stringify(data));
    } else {
        localStorage.removeItem(getDraftStorageKey()); 
    }
}

function restoreFromLocalStorage() {
    const savedDraft = localStorage.getItem(getDraftStorageKey());
    if (savedDraft) {
        const data = JSON.parse(savedDraft);
        setFormData(data); 
        validateForm();
        updateInputBorders();
        syncDraftCard(); 
    }
}

function updateInputBorders() {
    document.querySelectorAll('.input-field').forEach(el => {
        const isFilled = el.value.trim() !== '';
        const container = el.closest('.flex.gap-3.items-center') || el;
        if(isFilled) {
            container.classList.add('border-slate-400');
            container.classList.remove('border-slate-200');
        } else {
            container.classList.remove('border-slate-400');
            container.classList.add('border-slate-200');
        }
    });
}

// 🔥 FUNGSI HAPUS OPSI (Mereset data opsi yg dihapus)
function hapusOpsi(opt) {
    document.getElementById('opt_' + opt).value = "";
    
    document.getElementById('image_' + opt).value = "";
    document.getElementById('preview_container_' + opt).classList.add('hidden');
    document.getElementById('remove_image_' + opt).value = "1";
    
    const cb = document.querySelector(`input[name="correct_pgk_${opt}"]`);
    if (cb) cb.checked = false;
    
    document.querySelectorAll(`input[name="correct_bs_${opt}"]`).forEach(r => r.checked = false);
    updateLivePreview('opt_' + opt);
}

// 🔥 GET DATA (Mendukung hingga Opsi E)
function getFormData() {
    return {
        type: document.getElementById('question_type').value,
        jumlah_opsi: parseInt(document.getElementById('hidden_jumlah_opsi').value) || 3,
        question: document.getElementById('question').value,
        explanation: document.getElementById('explanation').value,
        opt_a: document.getElementById('opt_a').value,
        opt_b: document.getElementById('opt_b').value,
        opt_c: document.getElementById('opt_c').value,
        opt_d: document.getElementById('opt_d').value,
        opt_e: document.getElementById('opt_e').value, // OPSI E
        
        correct_pg: document.querySelector('input[name="correct_pg"]:checked')?.value || null,
        correct_pgk_a: document.querySelector('input[name="correct_pgk_a"]').checked,
        correct_pgk_b: document.querySelector('input[name="correct_pgk_b"]').checked,
        correct_pgk_c: document.querySelector('input[name="correct_pgk_c"]').checked,
        correct_pgk_d: document.querySelector('input[name="correct_pgk_d"]').checked,
        correct_pgk_e: document.querySelector('input[name="correct_pgk_e"]').checked,
        correct_bs_a: document.querySelector('input[name="correct_bs_a"]:checked')?.value || null,
        correct_bs_b: document.querySelector('input[name="correct_bs_b"]:checked')?.value || null,
        correct_bs_c: document.querySelector('input[name="correct_bs_c"]:checked')?.value || null,
        correct_bs_d: document.querySelector('input[name="correct_bs_d"]:checked')?.value || null,
        correct_bs_e: document.querySelector('input[name="correct_bs_e"]:checked')?.value || null,
    };
}

// 🔥 SET DATA (Mendukung hingga Opsi E & Trigger Alpine)
function setFormData(data) {
    if (!data) return;
    
    // Update Alpine State
    window.dispatchEvent(new CustomEvent('set-form-data', { detail: {
        type: data.type || 'pilihan_ganda',
        jumlahOpsi: data.jumlah_opsi || 3
    }}));
    
    document.getElementById('question').value = data.question || "";
    document.getElementById('explanation').value = data.explanation || "";
    document.getElementById('opt_a').value = data.opt_a || "";
    document.getElementById('opt_b').value = data.opt_b || "";
    document.getElementById('opt_c').value = data.opt_c || "";
    document.getElementById('opt_d').value = data.opt_d || "";
    document.getElementById('opt_e').value = data.opt_e || "";

    setTimeout(updateAllPreviewsAndResize, 50);

    // Reset pilihan sebelumnya
    document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(el => el.checked = false);

    if (data.correct_pg) { const r = document.querySelector(`input[name="correct_pg"][value="${data.correct_pg}"]`); if(r) r.checked = true; }
    
    if (data.correct_pgk_a) document.querySelector('input[name="correct_pgk_a"]').checked = true;
    if (data.correct_pgk_b) document.querySelector('input[name="correct_pgk_b"]').checked = true;
    if (data.correct_pgk_c) document.querySelector('input[name="correct_pgk_c"]').checked = true;
    if (data.correct_pgk_d) document.querySelector('input[name="correct_pgk_d"]').checked = true;
    if (data.correct_pgk_e) document.querySelector('input[name="correct_pgk_e"]').checked = true;

    if (data.correct_bs_a) { const r = document.querySelector(`input[name="correct_bs_a"][value="${data.correct_bs_a}"]`); if(r) r.checked = true; }
    if (data.correct_bs_b) { const r = document.querySelector(`input[name="correct_bs_b"][value="${data.correct_bs_b}"]`); if(r) r.checked = true; }
    if (data.correct_bs_c) { const r = document.querySelector(`input[name="correct_bs_c"][value="${data.correct_bs_c}"]`); if(r) r.checked = true; }
    if (data.correct_bs_d) { const r = document.querySelector(`input[name="correct_bs_d"][value="${data.correct_bs_d}"]`); if(r) r.checked = true; }
    if (data.correct_bs_e) { const r = document.querySelector(`input[name="correct_bs_e"][value="${data.correct_bs_e}"]`); if(r) r.checked = true; }
}

// --- IMAGE HANDLING ---
function formatBytes(bytes, decimals = 2) {
    if (!+bytes) return '0 Bytes';
    const k = 1024, dm = decimals < 0 ? 0 : decimals, sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
}

function setupDragAndDrop(dropzoneId, inputId) {
    const dropzone = document.getElementById(dropzoneId);
    const input = document.getElementById(inputId);
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(e => dropzone.addEventListener(e, ev => { ev.preventDefault(); ev.stopPropagation(); }, false));
    ['dragenter', 'dragover'].forEach(e => dropzone.addEventListener(e, () => dropzone.classList.add('border-[#0052CC]', 'bg-blue-50'), false));
    ['dragleave', 'drop'].forEach(e => dropzone.addEventListener(e, () => dropzone.classList.remove('border-[#0052CC]', 'bg-blue-50'), false));
    dropzone.addEventListener('drop', (e) => {
        if (e.dataTransfer.files.length > 0) { 
            input.files = e.dataTransfer.files; 
            input.dispatchEvent(new Event('change')); 
        }
    }, false);
}

setupDragAndDrop('dropzone-question', 'question_image');
setupDragAndDrop('dropzone-explanation', 'explanation_image');

function handleImageChange(inputId, previewId, iconId, removeBtnId, textId, filenameId){
    document.getElementById(inputId).addEventListener('change', function(e){
        const file = e.target.files[0];
        if(!file) return;
        if(file.size > 2 * 1024 * 1024) { 
            window.dispatchEvent(new CustomEvent('toast-event', { detail: { message: 'Ukuran maksimal 2MB.', type: 'error' } }));
            this.value = ''; return; 
        }
        document.getElementById(previewId).src = URL.createObjectURL(file);
        document.getElementById(previewId).classList.remove('hidden');
        document.getElementById(iconId).classList.add('hidden');
        document.getElementById(removeBtnId).classList.remove('hidden');
        document.getElementById(textId).classList.add('hidden');
        document.getElementById(filenameId).innerText = `${file.name} (${formatBytes(file.size)})`;
        document.getElementById(filenameId).classList.remove('hidden');
        const type = inputId.split('_')[0];
        document.getElementById('remove_' + type + '_image').value = "0";
        validateForm();
    });
}

handleImageChange('question_image','preview-question','icon-question','remove-question','text-question','filename-question');
handleImageChange('explanation_image','preview-explanation','icon-explanation','remove-explanation','text-explanation','filename-explanation');

function removeImage(type){
    document.getElementById(type + '_image').value = "";
    document.getElementById('preview-' + type).classList.add('hidden');
    document.getElementById('icon-' + type).classList.remove('hidden');
    document.getElementById('remove-' + type).classList.add('hidden');
    document.getElementById('text-' + type).classList.remove('hidden');
    document.getElementById('filename-' + type).classList.add('hidden');
    document.getElementById('remove_' + type + '_image').value = "1";
    validateForm();
}

function previewOptionImage(input, opt) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (file.size > 2 * 1024 * 1024) {
            window.dispatchEvent(new CustomEvent('toast-event', { detail: { message: 'Maksimal 2MB.', type: 'error' } }));
            input.value = ''; return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview_img_' + opt).src = e.target.result;
            document.getElementById('preview_container_' + opt).classList.remove('hidden');
            document.getElementById('remove_image_' + opt).value = "0";
            validateForm();
        }
        reader.readAsDataURL(file);
    }
}

function removeOptionImage(opt) {
    document.getElementById('image_' + opt).value = "";
    document.getElementById('preview_container_' + opt).classList.add('hidden');
    document.getElementById('remove_image_' + opt).value = "1";
    validateForm();
}

// 🔥 VALIDASI DIPERBARUI: Mengecek kelengkapan sesuai jumlahOpsi dinamis
function isValid(){
    const type = document.getElementById('question_type').value;
    const count = type === 'pilihan_ganda' ? 4 : parseInt(document.getElementById('hidden_jumlah_opsi').value);
    const q = document.getElementById('question').value.trim();
    const ex = document.getElementById('explanation').value.trim();
    
    const isOptValid = (opt) => {
        const textHasValue = document.getElementById('opt_' + opt).value.trim() !== '';
        const imgHasValue = !document.getElementById('preview_container_' + opt).classList.contains('hidden');
        return textHasValue || imgHasValue;
    };
    
    const opts = ['a','b','c','d','e'];
    let optsValid = true;
    for(let i=0; i<count; i++) {
        if(!isOptValid(opts[i])) {
            optsValid = false; break;
        }
    }

    if (!q || !ex || !optsValid) return false;

    if (type === 'pilihan_ganda') {
        return !!document.querySelector('input[name="correct_pg"]:checked');
    } else if (type === 'ganda_kompleks') {
        let hasChecked = false;
        for(let i=0; i<count; i++) {
            if(document.querySelector(`input[name="correct_pgk_${opts[i]}"]`).checked) hasChecked = true;
        }
        return hasChecked;
    } else if (type === 'benar_salah') {
        let allChecked = true;
        for(let i=0; i<count; i++) {
            if(!document.querySelector(`input[name="correct_bs_${opts[i]}"]:checked`)) allChecked = false;
        }
        return allChecked;
    }
    return false;
}

function isDirty() {
    const data = getFormData();
    return data.question || data.explanation || data.opt_a || data.opt_b || data.opt_c || data.opt_d || data.opt_e || data.correct_pg || data.correct_pgk_a || data.correct_pgk_b || data.correct_pgk_c || data.correct_pgk_d || data.correct_pgk_e || data.correct_bs_a || data.correct_bs_b || data.correct_bs_c || data.correct_bs_d || data.correct_bs_e;
}

function validateForm(){
    const valid = isValid();
    const btn = document.getElementById('submitBtn');
    btn.disabled = !valid;
    btn.classList.toggle('opacity-50', !valid);
}

['question','explanation','opt_a','opt_b','opt_c','opt_d','opt_e'].forEach(id => {
    document.getElementById(id).addEventListener('input', () => { validateForm(); updateInputBorders(); saveToLocalStorage(); });
});
document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(r => r.addEventListener('change', () => {
    validateForm(); saveToLocalStorage(); 
}));

// 🔥 LOAD QUESTION: Menerjemahkan data JSON jadi UI Dinamis
function loadQuestion(el){
    if (!document.getElementById('question_id').value && isDirty()) {
        unsavedNewQuestion = getFormData();
        localStorage.setItem('draft_to_{{ $tryout->id }}_q_new', JSON.stringify(unsavedNewQuestion));
    }

    document.querySelectorAll('.question-card').forEach(card => card.classList.remove('ring-2', 'ring-[#0052CC]', 'bg-blue-50', 'border-transparent'));
    document.getElementById('draft-card').classList.remove('ring-2', 'ring-[#0052CC]', 'bg-blue-50', 'border-transparent');
    el.classList.add('ring-2', 'ring-[#0052CC]', 'bg-blue-50', 'border-transparent');

    if (!unsavedNewQuestion) document.getElementById('draft-card').classList.add('hidden');

    const q = JSON.parse(el.dataset.question);
    localStorage.setItem('active_to_{{ $tryout->id }}', q.id);

    removeImage('question');
    removeImage('explanation');
    ['a','b','c','d','e'].forEach(opt => removeOptionImage(opt));
    document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(i => i.checked = false);
    
    document.getElementById('question_id').value = q.id;
    document.getElementById('remove_question_image').value = "0";
    document.getElementById('remove_explanation_image').value = "0";
    document.getElementById('question').value = q.question ?? "";
    document.getElementById('explanation').value = q.explanation ?? "";
    
    let loadedJumlahOpsi = 3;
    if(q.options) {
        let optArray = Array.isArray(q.options) ? q.options : Object.values(q.options);
        loadedJumlahOpsi = Math.max(3, optArray.length);
        
        ['a','b','c','d','e'].forEach(opt => {
            if(Array.isArray(q.options)) { // Kompatibilitas Data lama
                const optionData = q.options.find(o => o.option_label.toLowerCase() === opt);
                if(optionData) {
                    document.getElementById('opt_' + opt).value = optionData.option_text ?? "";
                    if(optionData.is_correct) document.querySelector(`input[name="correct_pg"][value="${optionData.option_label}"]`).checked = true;
                    if(optionData.option_image) {
                        document.getElementById('preview_img_' + opt).src = '/storage/' + optionData.option_image;
                        document.getElementById('preview_container_' + opt).classList.remove('hidden');
                    }
                }
            } else if (typeof q.options === 'object') { // Data baru (JSON)
                const optionData = q.options[opt];
                if(optionData) {
                    document.getElementById('opt_' + opt).value = optionData.text ?? "";
                    if(optionData.image) {
                        document.getElementById('preview_img_' + opt).src = '/storage/' + optionData.image;
                        document.getElementById('preview_container_' + opt).classList.remove('hidden');
                    }
                }
            }
        });
    }

    // Trigger Update Tampilan Alpine
    window.dispatchEvent(new CustomEvent('set-form-data', { detail: {
        type: q.type || 'pilihan_ganda',
        jumlahOpsi: loadedJumlahOpsi
    }}));

    if (q.correct_answer) {
        if (q.type === 'pilihan_ganda' || !q.type) {
            const rad = document.querySelector(`input[name="correct_pg"][value="${q.correct_answer}"]`);
            if (rad) rad.checked = true;
        } else if (q.type === 'ganda_kompleks') {
            q.correct_answer.forEach(ans => {
                const cb = document.querySelector(`input[name="correct_pgk_${ans.toLowerCase()}"]`);
                if(cb) cb.checked = true;
            });
        } else if (q.type === 'benar_salah') {
            ['a','b','c','d','e'].forEach(opt => {
                const ans = q.correct_answer[opt.toUpperCase()];
                if (ans) {
                    const r = document.querySelector(`input[name="correct_bs_${opt}"][value="${ans}"]`);
                    if(r) r.checked = true;
                }
            });
        }
    }

    if(q.question_image) {
        document.getElementById('preview-question').src = '/storage/' + q.question_image;
        document.getElementById('preview-question').classList.remove('hidden');
        document.getElementById('icon-question').classList.add('hidden');
        document.getElementById('remove-question').classList.remove('hidden');
        document.getElementById('text-question').classList.add('hidden');
        document.getElementById('filename-question').innerText = q.question_image.split('/').pop();
        document.getElementById('filename-question').classList.remove('hidden');
    }
    if(q.explanation_image) {
        document.getElementById('preview-explanation').src = '/storage/' + q.explanation_image;
        document.getElementById('preview-explanation').classList.remove('hidden');
        document.getElementById('icon-explanation').classList.add('hidden');
        document.getElementById('remove-explanation').classList.remove('hidden');
        document.getElementById('text-explanation').classList.add('hidden');
        document.getElementById('filename-explanation').innerText = q.explanation_image.split('/').pop();
        document.getElementById('filename-explanation').classList.remove('hidden');
    }

    document.getElementById('formTitle').innerText = "Soal " + el.dataset.number;
    document.getElementById('submitBtn').innerText = "Update Soal";
    validateForm();
    updateInputBorders();
    setTimeout(restoreFromLocalStorage, 50); 
}

function resetForm() {
    document.getElementById('questionForm').reset();
    document.getElementById('question_id').value = "";
    localStorage.removeItem('active_to_{{ $tryout->id }}');
    
    // Kembalikan UI ke Pilihan Ganda & 3 Opsi default
    window.dispatchEvent(new CustomEvent('set-form-data', { detail: {
        type: 'pilihan_ganda',
        jumlahOpsi: 3
    }}));

    document.querySelectorAll('.question-card').forEach(card => card.classList.remove('ring-2', 'ring-[#0052CC]', 'bg-blue-50', 'border-transparent'));
    const draft = document.getElementById('draft-card');
    draft.classList.remove('hidden');
    draft.classList.add('ring-2', 'ring-[#0052CC]', 'bg-blue-50', 'border-transparent');
    
    removeImage('question');
    removeImage('explanation');
    ['a','b','c','d','e'].forEach(opt => removeOptionImage(opt));

    if (unsavedNewQuestion) { setFormData(unsavedNewQuestion); syncDraftCard(); }
    
    const count = document.querySelectorAll('#sortable-list .question-card').length;
    document.getElementById('formTitle').innerText = "Soal " + (count + 1);
    document.getElementById('submitBtn').innerText = "+ Simpan Soal";
    
    validateForm(); updateInputBorders();
    setTimeout(restoreFromLocalStorage, 100);
}

// --- LIVE SYNC & DRAFT ---
function syncDraftCard() {
    const qId = document.getElementById('question_id').value;
    const draftCard = document.getElementById('draft-card');
    const questionText = document.getElementById('question').value;
    
    if (!qId) {
        const previewText = draftCard.querySelector('.truncate');
        if (questionText.trim() !== "") {
            draftCard.classList.remove('hidden');
            previewText.innerText = questionText;
            previewText.classList.remove('italic');
            unsavedNewQuestion = getFormData();
        } else {
            if (!draftCard.classList.contains('ring-2')) draftCard.classList.add('hidden');
            previewText.innerText = "Menulis soal baru...";
            previewText.classList.add('italic');
        }
    }
}

document.getElementById('question').addEventListener('input', syncDraftCard);

function clearDraft(event) {
    if (event) event.stopPropagation();
    localStorage.removeItem(getDraftStorageKey()); 
    unsavedNewQuestion = null;
    resetForm();
    document.getElementById('draft-card').classList.add('hidden');
    window.dispatchEvent(new CustomEvent('toast-event', { detail: { message: 'Draft soal dibersihkan', type: 'success' } }));
}

function saveDraft(event) {
    const form = document.getElementById('questionForm');
    const formData = new FormData(form);
    const btn = event.currentTarget; 
    const qId = document.getElementById('question_id').value;
    let activeNumber = qId ? document.querySelector(`.question-card[data-id="${qId}"]`)?.dataset.number : document.querySelectorAll('#sortable-list .question-card').length + 1;

    if (isDirty() && !isValid()) {
        window.dispatchEvent(new CustomEvent('toast-event', { detail: { message: `Lengkapi soal (${activeNumber}) sebelum menyimpan draft tryout`, type: 'error' } }));
        return;
    }

    const originalContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<i class="ph-bold ph-circle-notch animate-spin text-base"></i> Menyimpan...`;

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(response => {
        if (response.ok) {
            localStorage.removeItem(getDraftStorageKey());
            unsavedNewQuestion = null;
            window.dispatchEvent(new CustomEvent('toast-event', { detail: { message: 'Draft tryout berhasil disimpan', type: 'success' } }));
        } else {
            window.dispatchEvent(new CustomEvent('toast-event', { detail: { message: 'Gagal menyimpan draft tryout.', type: 'error' } }));
        }
    }).finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalContent;
    });
}

// --- SORTABLE & INIT ---
document.addEventListener('DOMContentLoaded', function () {
    const sortableList = document.getElementById('sortable-list');
    new Sortable(sortableList, {
        handle: '.drag-handle',
        animation: 200,
        filter: 'button, input, textarea, a',
        preventOnFilter: false,
        onEnd: function () {
            const items = [...document.querySelectorAll('#sortable-list .question-card')];
            const orders = items.map(card => card.dataset.id);
            items.forEach((card, index) => {
                const num = index + 1;
                card.dataset.number = num;
                card.querySelector('.soal-number-text').innerText = 'Soal ' + num;
            });
            fetch(`/guru/tryout/{{ $tryout->id }}/questions/reorder`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ orders: orders })
            });
        }
    });

    const lastActiveId = localStorage.getItem('active_to_{{ $tryout->id }}');
    if (lastActiveId) {
        const activeCard = document.querySelector(`.question-card[data-id="${lastActiveId}"]`);
        if (activeCard) loadQuestion(activeCard);
        else resetForm();
    } else resetForm();
});

function openDeleteModal(event, questionId) {
    event.stopPropagation();
    const card = event.target.closest('.question-card');
    document.getElementById('delete-soal-label').innerText = "Soal " + card.dataset.number;
    document.getElementById('deleteForm').action = `/guru/tryout/{{ $tryout->id }}/questions/${questionId}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() { document.getElementById('deleteModal').classList.add('hidden'); }
</script>

</x-app-layout>
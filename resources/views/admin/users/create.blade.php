<x-app-layout>
    @section('title', 'Tambah Pengguna')
    <div class="max-w-4xl mx-auto py-10">
        
        {{-- HEADER DENGAN TOMBOL BACK --}}
        <div class="flex items-center gap-4 mb-10">
            <a href="{{ route('admin.users.index', ['role' => $role]) }}" 
               class="w-12 h-12 flex items-center justify-center border-2 border-slate-200 rounded-full text-slate-500 hover:bg-slate-50 hover:text-[#0052CC] hover:border-[#0052CC]/30 transition-all shadow-sm shrink-0" 
               title="Kembali ke Data {{ ucfirst($role) }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-3xl font-black text-[#0052CC] tracking-tight">
                Tambah Data {{ ($role == 'orang_tua' || $role == 'orang_tua') ? 'Orang Tua' : ucfirst(str_replace('_', ' ', $role)) }}
            </h1>
        </div>

        <div class="bg-white p-10 rounded-[40px] shadow-sm border border-slate-100">
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-8" autocomplete="off">
                @csrf
                <input type="hidden" name="role" value="{{ $role }}">

                {{-- ==========================================================
                     1. BLOK KHUSUS ORANG TUA 
                     ========================================================== --}}
                @if($role == 'orang_tua' || $role == 'orang_tua')
                    
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">NISN Anak <span class="text-red-500">*</span></label>
                        <input type="text" name="student_nisn" value="{{ old('student_nisn') }}" 
                            placeholder="Masukkan NISN anak" 
                            class="w-full px-6 py-4 bg-slate-50 border @error('student_nisn') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition-all text-slate-700">
                        @error('student_nisn') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Username Orang Tua <span class="text-red-500">*</span></label>
                        <input type="text" name="username" value="{{ old('username') }}" 
                            placeholder="Buat username untuk orang tua" 
                            class="w-full px-6 py-4 bg-slate-50 border @error('username') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition-all text-slate-700">
                        @error('username') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Password <span class="text-red-500">*</span></label>
                        <div x-data="{ showPassword: false }" class="relative">
                            <input :type="showPassword ? 'text' : 'password'" name="password" 
                                placeholder="Buat password untuk orang tua" 
                                autocomplete="new-password"
                                class="w-full px-6 py-4 bg-slate-50 border @error('password') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none pr-16 focus:ring-2 focus:ring-blue-500 transition-all text-slate-700">
                            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-6 flex items-center hover:scale-110 transition-transform">
                                <img src="{{ asset('images/show-pass.png') }}" class="w-6 h-6" x-show="!showPassword" x-cloak>
                                <img src="{{ asset('images/hide-pass.png') }}" class="w-6 h-6" x-show="showPassword" x-cloak>
                            </button>
                        </div>
                        @error('password') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                {{-- ==========================================================
                     2. BLOK UNTUK ROLE LAIN (Siswa, Guru, Admin)
                     ========================================================== --}}
                @else
                    
                    {{-- 1. IDENTITAS (NISN/Nomor Telepon/USERNAME) --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">
                            @if($role == 'admin') Username @elseif($role == 'guru') Nomor Telepon @else NISN @endif <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="username" value="{{ old('username') }}" 
                            placeholder="Masukkan {{ $role == 'admin' ? 'username' : ($role == 'guru' ? 'nomor telepon' : 'NISN sebanyak 9 sampai 11 digit') }}" 
                            class="w-full px-6 py-4 bg-slate-50 border @error('username') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition-all text-slate-700">
                        @error('username') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- 2. NAMA LENGKAP --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" 
                            placeholder="Masukkan nama lengkap"
                            class="w-full px-6 py-4 bg-slate-50 border @error('name') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition-all text-slate-700">
                        @error('name') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- 3. JENIS KELAMIN | ANGKATAN (2 KOLOM) --}}
                    <div class="grid grid-cols-1 {{ $role == 'siswa' ? 'md:grid-cols-2' : '' }} gap-8">
                        {{-- Jenis Kelamin --}}
                        <div class="space-y-2">
                            <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <div class="relative" x-data="{ val: '{{ old('gender') }}' }">
                                <select name="gender" 
                                    @change="val = $event.target.value"
                                    :class="val ? 'text-slate-700' : 'text-slate-400'"
                                    class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl appearance-none bg-none outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer transition-all">
                                    <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Pilih Jenis Kelamin</option>    
                                    <option value="L" class="text-slate-700" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" class="text-slate-700" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-6 pointer-events-none text-[#0052CC]">
                                    <i class="ph-bold ph-caret-down text-xs"></i>
                                </div>
                            </div>
                            @error('gender') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Angkatan (Hanya Siswa) --}}
                        @if($role == 'siswa')
                            <div class="space-y-2">
                                <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Angkatan <span class="text-red-500">*</span></label>
                                <div class="relative" x-data="{ val: '{{ old('angkatan') }}' }">
                                    <select name="angkatan" 
                                        @change="val = $event.target.value"
                                        :class="val ? 'text-slate-700' : 'text-slate-400'"
                                        class="w-full px-6 py-4 bg-slate-50 border @error('angkatan') border-rose-500 @else border-slate-200 @enderror rounded-2xl appearance-none bg-none outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer transition-all">
                                        
                                        <option value="" disabled {{ !old('angkatan') ? 'selected' : '' }}>Pilih Angkatan</option> 
                                        @php $currentYear = date('Y'); @endphp
                                        @for($i = $currentYear - 2; $i <= $currentYear + 2; $i++)
                                            <option value="{{ $i }}" class="text-slate-700" {{ old('angkatan') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-6 pointer-events-none text-[#0052CC]">
                                        <i class="ph-bold ph-caret-down text-xs"></i>
                                    </div>
                                </div>
                                @error('angkatan') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endif
                    </div>

                    {{-- 4. KELAS (HANYA SISWA) --}}
                    @if($role == 'siswa')
                        <div class="space-y-2">
                            <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Kelas <span class="text-red-500">*</span></label>
                            <div class="relative" x-data="{ val: '{{ old('class') }}' }">
                                <select name="class" 
                                    @change="val = $event.target.value"
                                    :class="val ? 'text-slate-700' : 'text-slate-400'"
                                    class="w-full px-6 py-4 bg-slate-50 border @error('class') border-rose-500 @else border-slate-200 @enderror rounded-2xl appearance-none bg-none outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer transition-all">
                                    <option value="" disabled {{ !old('class') ? 'selected' : '' }}>Pilih Kelas</option>
                                    <option value="6 Ibnu Sina" class="text-slate-700" {{ old('class') == '6 Ibnu Sina' ? 'selected' : '' }}>6 Ibnu Sina</option>
                                    <option value="6 Mushab" class="text-slate-700" {{ old('class') == '6 Mushab' ? 'selected' : '' }}>6 Mushab</option>
                                    <option value="6 Sholahuddin" class="text-slate-700" {{ old('class') == '6 Sholahuddin' ? 'selected' : '' }}>6 Sholahuddin</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-6 pointer-events-none text-[#0052CC]">
                                    <i class="ph-bold ph-caret-down text-xs"></i>
                                </div>
                            </div>
                            @error('class') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    {{-- 5. PASSWORD LOGIN --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Password Login <span class="text-red-500">*</span></label>
                        <div x-data="{ showPassword: false }" class="relative w-full">
                            <input :type="showPassword ? 'text' : 'password'" name="password" 
                                placeholder="Buat password login akun ini" 
                                autocomplete="new-password"
                                class="w-full px-6 py-4 bg-slate-50 border @error('password') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none pr-16 focus:ring-2 focus:ring-blue-500 transition-all text-slate-700">
                            
                            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-6 flex items-center hover:scale-110 transition-transform">
                                <img src="{{ asset('images/show-pass.png') }}" class="w-6 h-6" x-show="!showPassword" x-cloak>
                                <img src="{{ asset('images/hide-pass.png') }}" class="w-6 h-6" x-show="showPassword" x-cloak>
                            </button>
                        </div>
                        @error('password') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div class="flex justify-end pt-6 border-t border-slate-50">
                    <button type="submit" class="bg-[#0052CC] hover:bg-blue-700 text-white px-12 py-4 rounded-2xl font-black shadow-lg shadow-blue-200 transition-colors">
                        Simpan Data {{ ($role == 'orang_tua' || $role == 'orang_tua') ? 'Orang Tua' : ucfirst(str_replace('_', ' ', $role)) }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<style> [x-cloak] { display: none !important; } </style>
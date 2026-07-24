<x-app-layout>
    @section('title', 'Edit Pengguna')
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
                Edit Data {{ ($role == 'orang_tua' || $role == 'orang_tua') ? 'Orang Tua' : ucfirst(str_replace('_', ' ', $role)) }}
            </h1>
        </div>

        <div class="bg-white p-10 rounded-[40px] shadow-sm border border-slate-100">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-8" autocomplete="off">
                @csrf
                @method('PUT')
                <input type="hidden" name="role" value="{{ $role }}">

                {{-- ==========================================================
                     1. BLOK KHUSUS ORANG TUA 
                     ========================================================== --}}
                @if($role == 'orang_tua' || $role == 'orang_tua')
                    
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">NISN Anak <span class="text-red-500">*</span></label>
                        <input type="text" name="student_nisn" value="{{ old('student_nisn', $user->student_nisn) }}" 
                            placeholder="Masukkan NISN anak" 
                            class="w-full px-6 py-4 bg-slate-50 border @error('student_nisn') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        @error('student_nisn') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Username Orang Tua <span class="text-red-500">*</span></label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" 
                            placeholder="Buat username untuk orang tua" 
                            class="w-full px-6 py-4 bg-slate-50 border @error('username') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        @error('username') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                {{-- ==========================================================
                     2. BLOK UNTUK ROLE LAIN (Siswa, Guru, Admin)
                     ========================================================== --}}
                @else
                    
                    {{-- 1. IDENTITAS (NISN/NIP/USERNAME) --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">
                            @if($role == 'admin') Username @elseif($role == 'guru') NIP @else NISN @endif <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" 
                            placeholder="Masukkan {{ $role == 'admin' ? 'username' : ($role == 'guru' ? 'nomor telepon' : '10 digit NISN') }}" 
                            class="w-full px-6 py-4 bg-slate-50 border @error('username') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        @error('username') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- 2. NAMA LENGKAP --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                            placeholder="Masukkan nama lengkap"
                            class="w-full px-6 py-4 bg-slate-50 border @error('name') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        @error('name') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- 3. JENIS KELAMIN | ANGKATAN (2 KOLOM) --}}
                    <div class="grid grid-cols-1 {{ $role == 'siswa' ? 'md:grid-cols-2' : '' }} gap-8">
                        {{-- Jenis Kelamin --}}
                        <div class="space-y-2">
                            <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="gender" class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl appearance-none bg-none outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                    <option value="L" {{ old('gender', $user->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('gender', $user->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-6 pointer-events-none text-[#0052CC]">
                                    <i class="ph-bold ph-caret-down text-xs"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Angkatan (Hanya Siswa) --}}
                        @if($role == 'siswa')
                            <div class="space-y-2">
                                <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Angkatan <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select name="angkatan" class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl appearance-none bg-none outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                        <option value="">Pilih Angkatan</option>
                                        @php $currentYear = date('Y'); @endphp
                                        @for($i = $currentYear - 2; $i <= $currentYear + 2; $i++)
                                            <option value="{{ $i }}" {{ old('angkatan', $user->angkatan) == $i ? 'selected' : '' }}>{{ $i }}</option>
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
                            <div class="relative">
                                <select name="class" class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl appearance-none bg-none outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                    <option value="" disabled {{ old('class', $user->class) ? '' : 'selected' }}>Pilih Kelas</option>
                                    <option value="6 Ibnu Sina" {{ old('class', $user->class) == '6 Ibnu Sina' ? 'selected' : '' }}>6 Ibnu Sina</option>
                                    <option value="6 Mushab" {{ old('class', $user->class) == '6 Mushab' ? 'selected' : '' }}>6 Mushab</option>
                                    <option value="6 Sholahuddin" {{ old('class', $user->class) == '6 Sholahuddin' ? 'selected' : '' }}>6 Sholahuddin</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-6 pointer-events-none text-[#0052CC]">
                                    <i class="ph-bold ph-caret-down text-xs"></i>
                                </div>
                            </div>
                            @error('class') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    @endif

                @endif

                {{-- 5. PASSWORD LOGIN (BERLAKU UNTUK SEMUA ROLE) --}}
                <div class="space-y-2">
                    <label class="block text-sm font-black text-[#0052CC] uppercase tracking-wider">Password Login <span class="text-red-500">*</span></label>
                    <div x-data="{ showPassword: false }" class="relative w-full">
                        {{-- 🔥 Menarik data dari password_asli untuk dilihat admin --}}
                        <input :type="showPassword ? 'text' : 'password'" name="password" value="{{ old('password', $user->password_asli) }}"
                            placeholder="Buat password login akun ini" 
                            autocomplete="new-password"
                            class="w-full px-6 py-4 bg-slate-50 border @error('password') border-rose-500 @else border-slate-200 @enderror rounded-2xl outline-none pr-16 focus:ring-2 focus:ring-blue-500 transition-all text-slate-700 font-bold">
                        
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-6 flex items-center hover:scale-110 transition-transform">
                            <img src="{{ asset('images/show-pass.png') }}" class="w-6 h-6" x-show="!showPassword" x-cloak>
                            <img src="{{ asset('images/hide-pass.png') }}" class="w-6 h-6" x-show="showPassword" x-cloak>
                        </button>
                    </div>
                    @error('password') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    <p class="text-[10px] text-slate-400 font-medium italic mt-1">*Klik ikon mata untuk melihat atau mengubah password saat ini.</p>
                </div>

                {{-- BUTTONS --}}
                <div class="flex justify-end gap-4 pt-6 border-t border-slate-50">
                    <a href="{{ route('admin.users.index', ['role' => $role]) }}" class="px-8 py-4 rounded-2xl font-bold text-slate-400 hover:text-slate-600 transition-all">
                        Batalkan
                    </a>
                    <button type="submit" class="bg-[#0052CC] hover:bg-blue-700 text-white px-12 py-4 rounded-2xl font-black shadow-lg shadow-blue-200 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<style> [x-cloak] { display: none !important; } </style>
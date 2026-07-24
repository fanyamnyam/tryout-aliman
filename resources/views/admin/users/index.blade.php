<x-app-layout>
    @section('title', 'Kelola Pengguna')
    <div class="max-w-7xl mx-auto" x-data="{ openDeleteModal: false, deleteUrl: '', userName: '' }">
        
        {{-- 🔥 STICKY HEADER & FILTER --}}
        <div class="sticky top-0 z-40 bg-slate-50/90 backdrop-blur-xl pt-8 pb-6 -mt-8 mb-8 border-b border-slate-200/50">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                
                {{-- JUDUL DAN RANGKUMAN JUMLAH DATA --}}
                <div>
                    <h1 class="text-3xl font-black text-[#0052CC] tracking-tight mb-1">
                        Kelola Data {{ ($role == 'orang_tua' || $role == 'orang_tua') ? 'Orang Tua' : ucfirst(str_replace('_', ' ', $role)) }}
                    </h1>
                    <p class="text-sm font-bold text-slate-500">
                        Menampilkan <span class="text-[#0052CC]">{{ $users->count() }}</span> data {{ ($role == 'orang_tua' || $role == 'orang_tua') ? 'orang tua' : str_replace('_', ' ', $role) }}
                    </p>
                </div>
                
                <div class="flex items-center gap-4">
                    {{-- DROPDOWN FILTER HANYA MUNCUL UNTUK SISWA --}}
                    {{-- 🔥 Syarat isNotEmpty() dihapus agar filter tetap muncul meski data sedang kosong akibat filter --}}
                    @if($role == 'siswa')
                        <form action="{{ route('admin.users.index') }}" method="GET" id="filterForm" class="flex flex-wrap items-center gap-3">
                            <input type="hidden" name="role" value="siswa">
                            <input type="hidden" name="sort" value="{{ request('sort', 'created_at') }}">
                            <input type="hidden" name="direction" value="{{ request('direction', 'desc') }}">
                            
                            {{-- Filter Kelas --}}
                            <div class="relative">
                                <select name="class" onchange="this.form.submit()" 
                                    class="appearance-none bg-white border border-blue-200 text-[#0052CC] px-6 py-2 pr-10 rounded-full font-bold text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer min-w-[160px]">
                                    <option value="">Seluruh Kelas</option>
                                    <option value="6 Ibnu Sina" {{ request('class') == '6 Ibnu Sina' ? 'selected' : '' }}>6 Ibnu Sina</option>
                                    <option value="6 Mushab" {{ request('class') == '6 Mushab' ? 'selected' : '' }}>6 Mushab</option>
                                    <option value="6 Sholahuddin" {{ request('class') == '6 Sholahuddin' ? 'selected' : '' }}>6 Sholahuddin</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-[#0052CC]">
                                    <i class="ph-bold ph-caret-down text-[10px]"></i>
                                </div>
                            </div>

                            {{-- Filter Angkatan --}}
                            <div class="relative">
                                <select name="angkatan" onchange="this.form.submit()" 
                                    class="appearance-none bg-white border border-blue-200 text-[#0052CC] px-6 py-2 pr-10 rounded-full font-bold text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer min-w-[180px]">
                                    <option value="">Seluruh Angkatan</option>
                                    @php $currentYear = date('Y'); @endphp
                                    @for($i = $currentYear - 2; $i <= $currentYear + 2; $i++)
                                        <option value="{{ $i }}" {{ request('angkatan') == $i ? 'selected' : '' }}>Angkatan {{ $i }}</option>
                                    @endfor
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-[#0052CC]">
                                    <i class="ph-bold ph-caret-down text-[10px]"></i>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- 🔥 PERBAIKAN LOGIKA EMPTY STATE --}}
        @if($users->isEmpty())
            <div class="flex flex-col items-center justify-center min-h-[50vh] pb-24">
                <div class="w-72 h-72 mb-8">
                    <img src="{{ asset('images/emptydata.png') }}" alt="Empty Data" class="w-full h-full object-contain drop-shadow-xl">
                </div>
                
                {{-- Cek apakah kosong karena filter atau memang database kosong --}}
                @if(request('class') || request('angkatan'))
                    <h2 class="text-2xl font-bold text-slate-700 mb-2 tracking-tight">Data tidak ditemukan</h2>
                    <p class="text-slate-500 font-medium mb-6">Tidak ada siswa yang cocok dengan filter kelas atau angkatan tersebut.</p>
                    <a href="{{ route('admin.users.index', ['role' => $role]) }}" class="text-[#0052CC] font-bold hover:underline transition-all">
                        Reset Filter
                    </a>
                @else
                    <h2 class="text-2xl font-bold text-slate-700 mb-6 tracking-tight">Belum ada data {{ str_replace('_', ' ', $role) }}</h2>
                    <a href="{{ route('admin.users.create', ['role' => $role]) }}" class="flex items-center gap-2 bg-[#0052CC] hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold transition-colors shadow-lg shadow-blue-200">
                        Tambah data <span class="text-xl">+</span>
                    </a>
                @endif
            </div>
        @else
            {{-- 🔥 TAMBAH mb-36 AGAR TABEL BISA DI-SCROLL LEBIH JAUH KE BAWAH --}}
            <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 mb-36">
                <div class="overflow-x-auto w-full rounded-[32px]">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="bg-blue-100/50">
                                <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest">No</th>
                                
                                <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'username', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-2 group">
                                        @if($role == 'orang_tua' || $role == 'orang_tua') Username orang_tua @elseif($role == 'admin') Username @elseif($role == 'guru') Nomor Telepon @else NISN @endif
                                        <i class="ph-bold ph-arrows-down-up opacity-50 group-hover:opacity-100 transition-opacity"></i>
                                    </a>
                                </th>

                                @if($role == 'orang_tua' || $role == 'orang_tua')
                                    <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'student_nisn', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-2 group">
                                            NISN Anak <i class="ph-bold ph-arrows-down-up opacity-50 group-hover:opacity-100"></i>
                                        </a>
                                    </th>
                                    <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'nama_anak', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-2 group">
                                            Nama Lengkap Anak <i class="ph-bold ph-arrows-down-up opacity-50 group-hover:opacity-100"></i>
                                        </a>
                                    </th>
                                    <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest">Kelas</th>
                                @else
                                    <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-2 group">
                                            Nama Lengkap <i class="ph-bold ph-arrows-down-up opacity-50 group-hover:opacity-100"></i>
                                        </a>
                                    </th>
                                    <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest">Jenis Kelamin</th>
                                    
                                    @if($role == 'siswa')
                                        <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest">
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'class', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-2 group">
                                                Kelas <i class="ph-bold ph-arrows-down-up opacity-50 group-hover:opacity-100"></i>
                                            </a>
                                        </th>
                                        <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest">
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'angkatan', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-2 group">
                                                Angkatan <i class="ph-bold ph-arrows-down-up opacity-50 group-hover:opacity-100"></i>
                                            </a>
                                        </th>
                                    @endif
                                @endif
                                
                                <th class="px-6 py-5 text-[#1E3A8A] font-black text-sm uppercase tracking-widest text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($users as $index => $user)
                            <tr class="hover:bg-blue-50/30 transition-colors">
                                <td class="px-6 py-4 text-slate-600 font-medium">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-slate-600 font-bold tracking-tight">{{ $user->username }}</td>
                                
                                @if($role == 'orang_tua' || $role == 'orang_tua')
                                    <td class="px-6 py-4 text-slate-600 font-medium">{{ $user->student_nisn }}</td>
                                    <td class="px-6 py-4 text-slate-800 font-bold">{{ $user->student->name ?? 'Siswa Tidak Ditemukan' }}</td>
                                    <td class="px-6 py-4 text-slate-600 font-medium">{{ $user->student->class ?? '-' }}</td>
                                @else
                                    <td class="px-6 py-4 text-slate-800 font-bold">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-slate-600 uppercase font-bold">{{ $user->gender ?? '-' }}</td>
                                    
                                    @if($role == 'siswa')
                                        <td class="px-6 py-4 text-slate-600 font-medium">{{ $user->class ?? '-' }}</td>
                                        <td class="px-6 py-4 text-slate-600 font-bold">{{ $user->angkatan ?? '-' }}</td>
                                    @endif
                                @endif

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-4">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="hover:scale-110 transition-transform">
                                            <img src="{{ asset('images/edit.png') }}" alt="Edit" class="w-6 h-6">
                                        </a>
                                        <button type="button" 
                                                @click="openDeleteModal = true; deleteUrl = '{{ route('admin.users.destroy', $user->id) }}'; userName = '{{ $user->username }}'"
                                                class="hover:scale-110 transition-transform">
                                            <img src="{{ asset('images/delete.png') }}" alt="Hapus" class="w-6 h-6">
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- 🔥 TOMBOL TAMBAH DATA (Di luar kondisi IF agar tetap muncul) --}}
        <div class="fixed bottom-10 right-10 z-50">
            <a href="{{ route('admin.users.create', ['role' => $role]) }}" class="flex items-center gap-2 bg-[#0052CC] hover:bg-blue-700 text-white px-8 py-4 rounded-2xl font-black shadow-2xl shadow-blue-300 transition-colors">
                Tambah data <span class="text-xl">+</span>
            </a>
        </div>

        {{-- Modal Hapus --}}
        <div x-show="openDeleteModal" @click="openDeleteModal = false" class="fixed inset-0 z-[99] flex items-center justify-center bg-black/50 backdrop-blur-sm" x-transition x-cloak>
            <div class="bg-white rounded-[40px] p-10 max-w-md w-full mx-4 shadow-2xl text-center" @click.stop>
                <div class="flex justify-center mb-6">
                    <div class="w-24 h-24 bg-rose-50 rounded-full flex items-center justify-center">
                        <img src="{{ asset('images/hapus.png') }}" class="w-16 h-16">
                    </div>
                </div>
                <h3 class="text-2xl font-black text-rose-600 mb-2 tracking-tight">Hapus data?</h3>
                <p class="text-slate-500 font-medium leading-relaxed mb-8">
                    Yakin mau menghapus data <span class="font-black text-slate-800" x-text="userName"></span>?
                </p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button" @click="openDeleteModal = false" class="flex-1 px-8 py-3 border-2 border-blue-100 text-[#0052CC] font-bold rounded-xl hover:bg-slate-50 transition-all">Batalkan</button>
                    <form :action="deleteUrl" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full px-8 py-3 bg-[#0052CC] text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all">Ya, hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
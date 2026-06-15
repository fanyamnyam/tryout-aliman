<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * 1. Menampilkan Tabel (Index)
     */
    public function index(Request $request)
    {
        $role = $request->query('role', 'siswa');
        
        $sortBy = $request->query('sort', 'created_at'); 
        $direction = $request->query('direction', 'desc'); 
        $filterClass = $request->query('class'); 
        $filterAngkatan = $request->query('angkatan');

        $query = User::where('role', $role)->with('student');

        if ($role === 'siswa') {
            if ($filterClass) {
                $query->where('class', $filterClass);
            }
            if ($filterAngkatan) {
                $query->where('angkatan', $filterAngkatan);
            }
        }

        if ($sortBy === 'nama_anak' && ($role === 'orang_tua' || $role === 'ortu')) {
            $users = $query->get()->sortBy(function($user) {
                return $user->student->name ?? '';
            }, SORT_REGULAR, $direction === 'desc')->values();
        } else {
            $users = $query->orderBy($sortBy, $direction)->get();
        }

        return view('admin.users.index', compact('users', 'role', 'sortBy', 'direction', 'filterClass'));
    }

    /**
     * 2. Menampilkan Form Tambah (Create)
     */
    public function create(Request $request)
    {
        $role = $request->query('role', 'siswa');
        return view('admin.users.create', compact('role'));
    }

    /**
     * 3. Proses Simpan ke Database (Store)
     */
    public function store(Request $request)
    {
        $role = trim($request->role);
        $isOrtu  = ($role === 'orang_tua' || $role === 'ortu');
        $isAdmin = ($role === 'admin');
        $isGuru  = ($role === 'guru');
        $isSiswa = ($role === 'siswa');

        // 🔥 Ganti NIP jadi Nomor Telepon
        $label = ($isOrtu || $isAdmin) ? 'Username' : ($isGuru ? 'Nomor Telepon' : 'NISN');

        $rules = [
            'role'     => 'required',
            'password' => 'required|min:8',
        ];

        if ($isOrtu) {
            $rules['username']     = 'required|string|min:3|unique:users,username';
            $rules['student_nisn'] = 'required|numeric|digits:10|exists:users,username';
        } elseif ($isAdmin) {
            $rules['username'] = 'required|string|min:3|unique:users,username';
            $rules['name']     = 'required|string|max:255';
            $rules['gender']   = 'required';
        } else {
            $rules['name']   = 'required|string|max:255';
            $rules['gender'] = 'required';
            
            // 🔥 Logika khusus untuk Guru (10-13 digit) vs Siswa (10 digit)
            if ($isGuru) {
                $rules['username'] = "required|numeric|digits_between:10,13|unique:users,username";
            } else {
                $rules['username'] = "required|numeric|digits:10|unique:users,username";
            }
            
            if ($isSiswa) { 
                $rules['class'] = 'required'; 
                $rules['angkatan'] = 'required|string|max:4'; 
            }
        }

        // 🔥 KUSTOMISASI PESAN ERROR
        $messages = [
            'required'       => 'Kolom :attribute tidak boleh kosong.',
            'numeric'        => 'Kolom :attribute harus berupa angka.',
            'digits'         => 'Kolom :attribute harus berjumlah tepat :digits angka.',
            'digits_between' => 'Kolom :attribute harus berjumlah antara :min hingga :max angka.', // Pesan baru untuk No. Telp
            'unique'         => ':attribute ini sudah terdaftar, silakan gunakan yang lain.',
            'min'            => 'Kolom :attribute minimal harus :min karakter.',
            'max'            => 'Kolom :attribute maksimal :max karakter.',
            'exists'         => ':attribute tidak ditemukan dalam sistem. Pastikan data anak sudah diinput.',
        ];

        $attributes = [
            'username'     => $label, 
            'name'         => 'Nama Lengkap',
            'student_nisn' => 'NISN Anak',
            'password'     => 'Password Login',
            'class'        => 'Kelas',
            'angkatan'     => 'Angkatan',
            'gender'       => 'Jenis Kelamin',
            'role'         => 'Role pengguna',
        ];

        $request->validate($rules, $messages, $attributes);

        $userData = [
            'username'       => $request->username,
            'password'       => Hash::make($request->password),
            'password_plain' => $request->password,
            'role'           => $role,
        ];

        if ($isOrtu) {
            $userData['student_nisn'] = $request->student_nisn;
            $userData['name']         = 'Wali Murid';
        } else {
            $userData['name']   = $request->name;
            $userData['gender'] = $request->gender;
            $userData['class']  = $isSiswa ? $request->class : null;
            $userData['angkatan'] = $isSiswa ? $request->angkatan : null;
        }

        User::create($userData);

        return redirect()->route('admin.users.index', ['role' => $role])
                         ->with('success', "Data berhasil ditambahkan");
    }

    /**
     * 4. Menampilkan Form Edit
     */
    public function edit(User $user)
    {
        $role = $user->role;
        return view('admin.users.edit', compact('user', 'role'));
    }

    /**
     * 5. Proses Update ke Database (Update)
     */
    public function update(Request $request, User $user)
    {
        $role = trim($user->role);
        $isOrtu = ($role === 'orang_tua' || $role === 'ortu');
        
        // 🔥 Ganti NIP jadi Nomor Telepon
        $label = ($isOrtu || $role === 'admin') ? 'Username' : ($role === 'guru' ? 'Nomor Telepon' : 'NISN');
        
        $rules = ['password' => 'nullable|min:8'];

        if ($isOrtu) {
            $rules['username']     = "required|string|min:3|unique:users,username,{$user->id}";
            $rules['student_nisn'] = "required|numeric|digits:10|exists:users,username";
        } else {
            $rules['name'] = 'required|string|max:255';
            $rules['gender'] = 'required';
            if ($role === 'admin') {
                $rules['username'] = "required|string|min:3|unique:users,username,{$user->id}";
            } else {
                
                // 🔥 Logika khusus untuk Guru vs Siswa
                if ($role === 'guru') {
                    $rules['username'] = "required|numeric|digits_between:10,13|unique:users,username,{$user->id}";
                } else {
                    $rules['username'] = "required|numeric|digits:10|unique:users,username,{$user->id}";
                }
                
                $rules['class'] = ($role === 'siswa') ? 'required' : 'nullable';
                if ($role === 'siswa') {
                    $rules['angkatan'] = 'required|string|max:4';
                }
            }
        }

        // 🔥 KUSTOMISASI PESAN ERROR UNTUK UPDATE
        $messages = [
            'required'       => 'Kolom :attribute tidak boleh kosong.',
            'numeric'        => 'Kolom :attribute harus berupa angka.',
            'digits'         => 'Kolom :attribute harus berjumlah tepat :digits angka.',
            'digits_between' => 'Kolom :attribute harus berjumlah antara :min hingga :max angka.', // Pesan baru
            'unique'         => ':attribute ini sudah digunakan pengguna lain.',
            'min'            => 'Kolom :attribute minimal harus :min karakter.',
            'max'            => 'Kolom :attribute maksimal :max karakter.',
            'exists'         => ':attribute tidak ditemukan dalam sistem.',
        ];

        $attributes = [
            'username'     => $label,
            'name'         => 'Nama Lengkap',
            'student_nisn' => 'NISN Anak',
            'password'     => 'Password Login',
            'class'        => 'Kelas',
            'angkatan'     => 'Angkatan',
            'gender'       => 'Jenis Kelamin',
        ];

        $request->validate($rules, $messages, $attributes);

        $updateData = ['username' => $request->username];

        if ($isOrtu) {
            $updateData['student_nisn'] = $request->student_nisn;
        } else {
            $updateData['name']   = $request->name;
            $updateData['gender'] = $request->gender;
            $updateData['class']  = ($role === 'siswa') ? $request->class : null;
            $updateData['angkatan'] = ($role === 'siswa') ? $request->angkatan : null;
        }

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
            $updateData['password_plain'] = $request->password;
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index', ['role' => $role])
                         ->with('success', "Data berhasil disimpan");
    }

    /**
     * 6. Menghapus Data (Destroy)
     */
    public function destroy(User $user)
    {
        $role = $user->role;
        $user->delete();
        
        return redirect()->route('admin.users.index', ['role' => $role])
                         ->with('success', 'Data berhasil dihapus');
    }
}
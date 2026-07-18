<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name', 
        'username', 
        'password', 
        'encrypted_password', // 🔥 Menggantikan password_plain
        'role', 
        'gender', 
        'class',
        'student_nisn', 
        'overall_comment',
        'angkatan',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'encrypted_password', // 🔥 Disembunyikan agar tidak bocor di response JSON/API
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getPasswordAsliAttribute()
    {
        try {
            // Mencoba membuka gembok (dekripsi) password
            return $this->encrypted_password ? Crypt::decryptString($this->encrypted_password) : '-';
        } catch (DecryptException $e) {
            // Jika gagal (artinya ini data lama yang belum dienkripsi), tampilkan saja aslinya
            return $this->encrypted_password;
        }
    }

    /**
     * Relasi untuk menghubungkan Orang Tua ke Siswa
     */
    public function student()
    {
        // Relasi ini mencari User (siswa) yang 'username'-nya sama dengan 'student_nisn' milik orang_tua
        return $this->belongsTo(User::class, 'student_nisn', 'username');
    }
}
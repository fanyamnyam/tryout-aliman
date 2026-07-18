<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class EncryptImportedPasswords extends Command
{
    protected $signature = 'users:encrypt-passwords';

    protected $description = 'Hash password dan isi encrypted_password untuk user hasil import CSV';

    public function handle()
    {
        $count = 0;

        $users = User::all();

        foreach ($users as $user) {

            // Lewati jika password sudah di-hash
            if (str_starts_with($user->password, '$2y$')) {
                continue;
            }

            $plainPassword = $user->password;

            $user->password = Hash::make($plainPassword);
            $user->encrypted_password = Crypt::encryptString($plainPassword);

            $user->save();

            $count++;
        }

        $this->info("Berhasil memperbarui {$count} user.");
    }
}
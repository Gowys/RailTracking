<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromoteUserToAdmin extends Command
{
    protected $signature = 'railtrack:make-admin {email : Email akun yang sudah terdaftar}';
    protected $description = 'Memberikan akses admin kepada akun yang sudah ada';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (!$user) {
            $this->error('Akun dengan email tersebut tidak ditemukan.');
            return self::FAILURE;
        }

        $user->is_admin = true;
        $user->save();

        $this->info("Akses admin diberikan kepada {$user->email}.");

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create
                            {--name= : Nama lengkap admin}
                            {--email= : Alamat email admin}
                            {--password= : Password akun admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Buat atau promosikan akun admin untuk akses panel Filament (/admin)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama Admin', 'Achmad Alfi Maksum');
        $email = $this->option('email') ?: $this->ask('Email Admin');
        $password = $this->option('password') ?: $this->secret('Password Admin');

        if (blank($email) || blank($password)) {
            $this->error('Email dan password wajib diisi.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first() ?? new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->is_admin = true;
        $user->save();

        $this->info("Akun admin {$user->email} berhasil disiapkan dengan hak akses panel (/admin).");

        return self::SUCCESS;
    }
}


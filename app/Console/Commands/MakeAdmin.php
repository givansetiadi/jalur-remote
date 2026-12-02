<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeAdmin extends Command
{
    protected $signature = 'admin:buat {email} {--name=Admin} {--password= : Kosongkan untuk dibuatkan acak}';

    protected $description = 'Buat atau reset akun admin';

    public function handle(): int
    {
        $password = $this->option('password') ?: Str::password(16, symbols: false);

        $user = User::updateOrCreate(
            ['email' => strtolower($this->argument('email'))],
            ['name' => $this->option('name'), 'password' => $password],
        );

        $this->info("Admin siap: {$user->email}");
        if (! $this->option('password')) {
            $this->line("Password: <comment>{$password}</comment>  (simpan, tidak ditampilkan lagi)");
        }
        $this->line('Login di: '.route('admin.login'));

        return self::SUCCESS;
    }
}

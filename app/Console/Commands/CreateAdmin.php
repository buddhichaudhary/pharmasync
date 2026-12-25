<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/** The first Admin is created here, so no password is ever stored in a file.  php artisan pharmasync:create-admin */
class CreateAdmin extends Command
{
    protected $signature = 'pharmasync:create-admin {username?} {full_name?}';
    protected $description = 'Create the first Admin account';

    public function handle(): int
    {
        $username = $this->argument('username') ?? $this->ask('Admin username');
        $fullName = $this->argument('full_name') ?? $this->ask('Full name', 'Administrator');
        $password = $this->secret('Password (at least 8 characters)');

        $validator = Validator::make(
            ['username' => $username, 'password' => $password],
            [
                'username' => ['required', 'regex:/^[A-Za-z0-9_.-]{3,50}$/', 'unique:users,username'],
                'password' => ['required', 'min:8'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }
            return self::FAILURE;
        }

        User::create([
            'username'      => $username,
            'full_name'     => $fullName,
            'role'          => 'admin',
            'pharmacy_id'   => null,
            'password_hash' => $password,
            'status'        => 'active',
        ]);

        $this->info("Admin '{$username}' created. You can log in now.");
        return self::SUCCESS;
    }
}

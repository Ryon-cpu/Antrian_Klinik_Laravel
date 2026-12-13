<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('clinic:staff:create {username} {--name=}')]
#[Description('Create a staff account for the clinic API')]
class CreateStaffUser extends Command
{
    public function handle(): int
    {
        $username = (string) $this->argument('username');
        $name = (string) ($this->option('name') ?: $this->ask('Staff name'));
        $validator = Validator::make(
            ['username' => $username, 'name' => $name],
            [
                'username' => ['required', 'alpha_dash', 'max:50', 'unique:users,username'],
                'name' => ['required', 'string', 'max:100'],
            ],
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 12 characters)');
        if (! is_string($password) || strlen($password) < 12) {
            $this->error('Password harus memiliki minimal 12 karakter.');

            return self::FAILURE;
        }

        if ($password !== $this->secret('Confirm password')) {
            $this->error('Konfirmasi password tidak cocok.');

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'username' => $username,
            'email' => $username.'@staff.klinik.local',
            'password' => $password,
            'is_active' => true,
        ]);

        $this->info("Akun petugas {$username} berhasil dibuat.");

        return self::SUCCESS;
    }
}

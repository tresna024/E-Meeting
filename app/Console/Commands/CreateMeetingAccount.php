<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateMeetingAccount extends Command
{
    protected $signature = 'meeting:account-create {--role=user : Account role (user or admin)}';

    protected $description = 'Provision an internal E-Meeting account';

    public function handle(): int
    {
        $role = $this->option('role');

        if (! in_array($role, ['user', 'admin'], true)) {
            $this->error('Role must be either user or admin.');

            return self::FAILURE;
        }

        $name = $this->ask('Name');
        $username = $this->ask('Username');
        $email = $this->ask('Email (optional)') ?: null;
        $password = $this->secret('Password');
        $passwordConfirmation = $this->secret('Confirm password');

        if ($password !== $passwordConfirmation) {
            $this->error('The password confirmation does not match.');

            return self::FAILURE;
        }

        $validator = Validator::make(
            compact('name', 'username', 'email', 'password'),
            [
                'name' => ['required', 'string', 'max:100'],
                'username' => ['required', 'string', 'max:50', 'unique:users,username'],
                'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:12'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
            'is_active' => true,
        ]);

        $this->info('Account provisioned.');

        return self::SUCCESS;
    }
}

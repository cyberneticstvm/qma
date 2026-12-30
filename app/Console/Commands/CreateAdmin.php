<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

final class CreateAdmin extends Command
{
    protected $signature = 'qma:admin';

    protected $description = 'Create a QMA administrator';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Administrator name'));
        $email = Str::lower(trim((string) $this->ask('Administrator email')));
        $account = Validator::make(compact('name', 'email'), [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'max:254', 'email:rfc', 'unique:users,email'],
        ]);

        if ($account->fails()) {
            $this->error($account->errors()->first());

            return self::FAILURE;
        }

        $this->warn('If hidden input is unavailable, both password entries will appear on screen.');
        $password = (string) $this->secret('Choose a password (at least 12 characters)', fallback: true);
        $confirmation = (string) $this->secret('Confirm the password', fallback: true);
        $credentials = Validator::make([
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], ['password' => ['required', 'confirmed', Password::min(12)]]);

        if ($credentials->fails() || strlen($password) > 72) {
            $this->error($credentials->errors()->first() ?: 'Use a password no longer than 72 bytes.');

            return self::FAILURE;
        }

        $user = new User(['name' => $name, 'email' => $email, 'password' => Hash::make($password)]);
        $user->is_admin = true;

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            $this->error('That email already belongs to an account.');

            return self::FAILURE;
        }

        $this->info('Administrator created. Sign in at /admin/login.');

        return self::SUCCESS;
    }
}

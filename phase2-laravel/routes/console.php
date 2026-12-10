<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

Artisan::command('inventory:create-admin {email}', function () {
    $email = $this->argument('email');
    if (Validator::make(['email' => $email], ['email' => 'required|email|max:254'])->fails()) {
        $this->error('Enter a valid email.');

        return 1;
    }
    if (User::where('email', $email)->exists()) {
        $this->error('Account exists. No account was changed.');

        return 1;
    }
    $name = $this->ask('Administrator name');
    $password = $this->secret('Password (12–72 bytes)');
    $confirm = $this->secret('Confirm password');
    if (! is_string($password) || strlen($password) < 12 || strlen($password) > 72 || preg_match('/[\x00-\x1f\x7f]/', $password)
        || $password !== $confirm || ! is_string($name) || mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $this->error('Invalid input or passwords do not match.');

        return 1;
    }
    $user = new User;
    $user->forceFill(['name' => $name, 'email' => $email, 'password' => Hash::make($password), 'role' => 'admin'])->save();
    $this->info('Administrator created.');

    return 0;
})->purpose('Create an administrator interactively without default credentials');

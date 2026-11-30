<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:create-admin', function () {
    $data = [
        'name' => $this->ask('Admin name'),
        'email' => $this->ask('Admin email'),
        'password' => $this->secret('Password (at least 12 characters)'),
    ];
    $validator = Validator::make($data, [
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:190', 'unique:users,email'],
        'password' => ['required', 'string', 'min:12'],
    ]);
    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }
    $user = new User;
    $user->name = $data['name'];
    $user->email = $data['email'];
    $user->password = Hash::make($data['password']);
    $user->role = 'admin';
    $user->save();
    $this->info('Admin account created.');
})->purpose('Create an administrator without a default password');

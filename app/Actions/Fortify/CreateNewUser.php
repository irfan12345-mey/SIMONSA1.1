<?php

namespace App\Actions\Fortify;

use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): Pengguna
    {
        Validator::make($input, [
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:pengguna'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pengguna'], // Tambahan validasi email
            'role' => ['required', 'in:pemilik,petugas'],
            'password' => $this->passwordRules(),
        ])->validate();

        return Pengguna::create([
            'nama' => $input['nama'],
            'username' => $input['username'],
            'email' => $input['email'], // Tambahan simpan email
            'password' => Hash::make($input['password']),
            'role' => $input['role'],
            'status_akun' => 'nonaktif',
        ]);
    }
}
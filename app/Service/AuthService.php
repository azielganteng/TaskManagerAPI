<?php

namespace App\Service;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use RuntimeException;

// Class Service untuk menangani logika bisnis autentikasi (Register, Login, Logout)
class AuthService
{
    // Fungsi untuk memproses pendaftaran/registrasi user baru
    public function registerUser(array $data): User
    {
        // Menyimpan dan membuat record user baru di database
        return User::create([
            'name' => $data['name'],         // Mengambil nilai nama dari array $data
            'email' => $data['email'],       // Mengambil nilai email dari array $data
            'password' => $data['password'], // Mengambil nilai password dari array $data
        ]);
    }

    // Fungsi untuk memproses verifikasi login dan pembuatan token
    public function loginUser(array $credentials): array
    {
        // Memeriksa kredensial (email & password) menggunakan Facade Auth
        if (! Auth::attempt($credentials)) {
            // Jika login gagal, lemparkan AuthenticationException yang dirender sebagai HTTP 401
            throw new AuthenticationException('Invalid login details');
        }

        // Mengambil data objek user yang sedang berhasil login
        $user = Auth::user();

        if (! $user instanceof User) {
            throw new RuntimeException('Authenticated user could not be resolved after login.');
        }

        // Membuat token autentikasi API baru menggunakan Laravel Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // Mengembalikan response array berisi data user dan token
        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    // Fungsi untuk memproses logout user dengan menghapus token akses
    public function logoutUser(?Authenticatable $user): void
    {
        if (! $user instanceof User) {
            throw new AuthenticationException('Unauthenticated.');
        }

        // Mengambil token akses aktif yang sedang digunakan oleh user
        $token = $user->currentAccessToken();

        // Token harus berupa personal access token yang tersimpan di database agar bisa dicabut
        if (! $token instanceof PersonalAccessToken) {
            throw new AuthenticationException('No revocable access token found for this request.');
        }

        // Menghapus token dari database agar tidak bisa digunakan kembali
        if ($token->delete() === false) {
            throw new RuntimeException('Failed to revoke the current access token.');
        }
    }
}

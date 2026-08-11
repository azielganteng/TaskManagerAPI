<?php

namespace App\Service;

use App\Models\User;
use App\Exceptions\ApiException;
use Illuminate\Support\Facades\Auth;

// Class Service untuk menangani logika bisnis autentikasi (Register, Login, Logout)
class AuthService
{
    // Fungsi untuk memproses pendaftaran/registrasi user baru
    public function registerUser(array $data)
    {
        // Menyimpan dan membuat record user baru di database
        return User::create([
            'name' => $data ['name'],         // Mengambil nilai nama dari array $data
            'email' => $data['email'],       // Mengambil nilai email dari array $data
            'password' => $data['password'], // Mengambil nilai password dari array $data
        ]);   
    }

    // Fungsi untuk memproses verifikasi login dan pembuatan token
    public function loginUser(array $credentials)
    {
        // Memeriksa kredensial (email & password) menggunakan Facade Auth
        if(!Auth::attempt($credentials)){
            // Jika login gagal, lemparkan Exception dengan pesan error dan HTTP Status Code 401
            throw new ApiException('Invalid login details', 401);
        }

        // Mengambil data objek user yang sedang berhasil login
        $user = Auth::user();

        // Membuat token autentikasi API baru menggunakan Laravel Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // Mengembalikan response array berisi data user dan token
        return [
            'user'=>$user,
            'token'=>$token
        ];
    }

    // Fungsi untuk memproses logout user dengan menghapus token akses
    public function logoutUser(User $user)
    {
        /** @var \Laravel\Sanctum\PersonalAccessToken $token */
        // Mengambil token akses aktif yang sedang digunakan oleh user
        $token = $user->currentAccessToken();

        // Cek apakah token ditemukan
        if ($token){
            // Menghapus token dari database agar tidak bisa digunakan kembali
            $token->delete();
        }
      
    }
}
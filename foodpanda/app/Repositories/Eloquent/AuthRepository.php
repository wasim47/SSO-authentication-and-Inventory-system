<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Interfaces\AuthRepositoryInterface;
use Illuminate\Support\Facades\Http;

class AuthRepository implements AuthRepositoryInterface
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.auth.url');
    }

    public function login(array $data)
    {
        return Http::post($this->baseUrl.'/login', $data);
    }

    public function register(array $data)
    {
        return Http::post($this->baseUrl.'/register', $data);
    }

    public function logout(string $token)
    {
        return Http::withToken($token)->post($this->baseUrl.'/logout');
    }

    public function user(string $token)
    {
        return Http::withToken($token)->get($this->baseUrl.'/user');
    }
}
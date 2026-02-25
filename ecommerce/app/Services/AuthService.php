<?php

namespace App\Services;

use App\Repositories\Interfaces\AuthRepositoryInterface;

class AuthService
{
    protected $authRepo;

    public function __construct(AuthRepositoryInterface $authRepo)
    {
        $this->authRepo = $authRepo;
    }
    

    public function login($email, $password)
    {
        $response = $this->authRepo->login([
            'email'=>$email,
            'password'=>$password
        ]);

        if($response->successful()){
            return $response->json();
        }

        return null;
    }

    public function logout($token)
    {
        return $this->authRepo->logout($token);
    }

    public function register($name, $email, $password)
    {
        return $this->authRepo->register([
            'name'=>$name,
            'email'=>$email,
            'password'=>$password
        ]);
    }

    public function user($token)
    {
        return $this->authRepo->user($token)->json();
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;

class LoginController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // Show login form to view login layout
    public function showLoginForm()
    {
        return view('login'); // This renders resources/views/login.blade.php
    }

    // Handle login submission via auth service
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $data = $this->authService->login($request->email, $request->password);

        if($data){
            session([
                'auth_token'=>$data['token'],
                'auth_user_id'=>$data['user']['id'],
                'auth_user_name'=>$data['user']['name'],
                'auth_user_email'=>$data['user']['email']
            ]);
            return redirect('/dashboard');
        }

        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    // Logout
    public function logout(Request $request)
    {
        $token = session('auth_token');
        if ($token){
            $this->authService->logout($token);
        }
        $request->session()->flush();
        return redirect()->route('login');
    }
}
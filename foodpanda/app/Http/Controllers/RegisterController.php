<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;

class RegisterController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // Show registration form
    public function showRegistrationForm()
    {
        return view('register');
    }

    // Handle registration form submission
    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255',
            'password'=>'required|string|min:6|confirmed'
        ]);

        $data = $this->authService->register(
            $request->name,
            $request->email,
            $request->password
        );

        if ($data && isset($data['token'])){
            // store token + user info in session
            session([
                'auth_token'=>$data['token'],
                'auth_user_id'=>$data['user']['id'],
                'auth_user_name'=>$data['user']['name'],
                'auth_user_email'=>$data['user']['email']
            ]);

            return redirect('/dashboard')->with('success','Registration successful!');
        }

        return back()->withErrors(['email'=>'Registration failed or email already exists.']);
    }
}
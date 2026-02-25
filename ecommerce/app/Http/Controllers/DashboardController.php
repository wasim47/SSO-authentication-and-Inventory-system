<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $userName = session('auth_user_name');

        return view('dashboard', compact('userName'));
    }
}
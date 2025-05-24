<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user);

            switch ($user->role) {
                case 'admin':
                    return redirect('/admin-dashboard');
                case 'cmp':
                    return redirect('/cmp-dashboard');
                case 'surveillant':
                    return redirect('/surveillant-dashboard');
                case 'entrepreneur':
                    return redirect('/entrepreneur-dashboard');
                default:
                    Auth::logout();
                    return redirect()->route('login')->with('error', 'نوع المستخدم غير صالح');
            }
        }

        return redirect()->route('login')->with('error', 'معلومات الدخول غير صحيحة');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}

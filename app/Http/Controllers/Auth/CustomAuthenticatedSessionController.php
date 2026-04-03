<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomAuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        // نفس عملية تسجيل الدخول الافتراضية
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ]);
        }

        $request->session()->regenerate();

        // 🔥 التوجيه حسب الدور
        $user = Auth::user();

        if ($user->role === UserRole::ADMIN) {
            return redirect()->intended('/admin/dashboard');
        }

        return redirect()->intended('/student/dashboard');
    }
}

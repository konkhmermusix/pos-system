<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'សូមបញ្ចូលអ៊ីមែលរបស់អ្នក',
            'email.email'    => 'ទម្រង់អ៊ីមែលមិនត្រឹមត្រូវឡើយ',
            'password.required' => 'សូមបញ្ចូលលេខសម្ងាត់',
        ]);

        $remember = $request->has('remember');
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard.index'))
                ->with('success', 'ស្វាគមន៍មកកាន់ LS STORE! អ្នកបានចូលដោយជោគជ័យ។');
        }

        return back()->withErrors([
            'email' => 'អ៊ីមែល ឬ លេខសម្ងាត់មិនត្រឹមត្រូវទេ',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

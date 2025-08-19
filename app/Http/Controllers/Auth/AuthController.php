<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
        public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

        public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'E-posta adresi gereklidir.',
            'email.email' => 'Geçerli bir e-posta adresi giriniz.',
            'password.required' => 'Şifre gereklidir.',
            'password.min' => 'Şifre en az 6 karakter olmalıdır.',
        ]);
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Bu e-posta adresi ile kayıtlı aktif kullanıcı bulunamadı.'],
            ]);
        }
        if (!Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['E-posta veya şifre hatalı.'],
            ]);
        }
        $remember = $request->boolean('remember');
        Auth::login($user, $remember);
        $user->update(['last_login_at' => now()]);

        $request->session()->regenerate();
        if (in_array($user->role, ['admin', 'editor'])) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Hoş geldiniz, ' . $user->name);
        }
        return redirect()->intended(route('home'))
            ->with('success', 'Başarıyla giriş yaptınız.');
    }

        public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Başarıyla çıkış yaptınız.');
    }
}

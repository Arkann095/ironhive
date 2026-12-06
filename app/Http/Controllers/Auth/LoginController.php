<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {

            Log::info('Пользователь вошёл', [
                'user_id' => Auth::id(),
                'email' => $request->email,
            ]);

            // Cookie::queue('session_timer', time(), 10080);
            $request->session()->regenerate();
            $request->session()->put('login_at', now()->timestamp);
            return redirect()->intended('/');
            
        }

        Log::warning('Неудачная попытка входа', [
            'email' => $request->email,
            'ip' => $request->ip(),
        ]);
        
        return back()
            ->withErrors(['email' => 'Неверный email или пароль'])
            ->onlyInput('email');
    }
}
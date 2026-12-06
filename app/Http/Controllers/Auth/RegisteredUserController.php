<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        $validated = $request->validated();
        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($request->password),
                'avatar' => $request->hasFile('avatar') ? $request->file('avatar')->store('avatars', 'public')
                : null,
            ]);

            Auth::login($user);

            return redirect()->route('verification.notice')->with('success', 'Подтвердите email для завершения регистрации');
        } catch (\Exception $e) {
            Log::error('Ошибка регистрации', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['email' => 'Ошибка регистрации']);
        }

    }
}

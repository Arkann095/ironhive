<?php

use Illuminate\Support\Facades\Route;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use App\Livewire\Cart;
use App\Livewire\Profile;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Auth\Passwords\PasswordBroker;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']) ->middleware('throttle:5,1');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');
    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    })->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', function (string $token) {
        return view('auth.reset-password', ['token' => $token]);
    })->name('password.reset');
    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    })->name('password.update');
});


Route::middleware('session.timer')->group(function () {
    Route::livewire('/catalog', 'catalog')->name('catalog');
    Route::livewire('/cart', 'cart')->name('cart.index');
    Route::livewire('/', 'home')->name('home');
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    Route::livewire('/product/{slug}', 'product-show')->name('product.show');
    Route::get('/api', function () {
        return view('api.api');
    })->name('api');  

    Route::get('/checkout', [CheckoutController::class, 'index'])->middleware('throttle:5,1')->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::middleware('auth')->group(function () {
        Route::get('/profile', Profile::class)->name('profile');
        Route::get('/profile/orders', [OrderController::class, 'orders'])->name('profile.orders');
    });
});



Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/')->with('success', 'Email подтверждён!');
})->middleware(['auth', 'signed'])->name('verification.verify');
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Ссылка отправлена!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    Cookie::queue(Cookie::forget('remember_user'));
    
    return redirect('/');
})->name('logout');


 
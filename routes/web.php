<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChangePasswordContoller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


Route::get('/', fn () => view('auth.login'))->name('login');

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
 
    $status = Password::sendResetLink(
        $request->only('email')
    );
 
    return $status === Password::ResetLinkSent
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->middleware('guest')->name('password.reset');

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
 
    return $status === Password::PasswordReset
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->middleware('guest')->name('password.update');

// Route::get('/forgot', [AuthController::class, 'forgot'])->name('forgot');
// Route::post('/forgot_act', [AuthController::class, 'forgot_act'])->name('forgot_act');

// Route::get('/validasi/{token}', [AuthController::class, 'validasi'])->name('validasi');
// Route::post('/validasi_act', [AuthController::class, 'validasi_act'])->name('validasi_act');

Route::get('/register', fn () => view('auth.register'))->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::group(['middleware' => ['auth','check_role:admin,kasir']], function(){
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('databarang', App\Http\Controllers\databarangController::class);
    Route::resource( 'pembeli' , App\Http\Controllers\PembeliController::class);
    Route::resource('barangkeluar', App\Http\Controllers\BarangKeluarController::class);
    Route::resource('barangmasuk', App\Http\Controllers\BarangMasukController::class);

    Route::post('simpanbarangmasuk',[App\Http\Controllers\BarangMasukController::class,'store'])->name('simpanbarangmasuk');
    Route::post('simpanbarangkeluar',[App\Http\Controllers\BarangKeluarController::class,'store']);
    Route::post('simpanbarang',[App\Http\Controllers\databarangController::class,'store'])->name('simpanbarang');
});

Route::group(['middleware' => ['auth', 'check_role:admin']], function () {
    Route::resource( 'user' , App\Http\Controllers\UsersController::class);
    Route::resource( 'suplier' , controller: App\Http\Controllers\supliercontroler::class);
});

Route::get('/logout', [AuthController::class, 'logout']);




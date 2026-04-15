<?php

namespace App\Http\Controllers;

use Illuminate\Container\Attributes\Auth as AttributesAuth;
use Illuminate\Http\Request;
use App\Models\PasswordResetToken;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request){
        $request->validate([
            'email' => 'required|email|max:50',
            'password' => 'required|max:50',
        ]);
        if(Auth::attempt($request->only('email', 'password'), $request->remember)) {
            return redirect('/dashboard');
        }
        return back()->with('failed', 'Email atau password salah');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|email|max:50|unique:users,email',
            'password' => 'required|max:50|min:8',
            'confirm-password' => 'required|max:50|min:6|same:password',
        ]);

        $request['status'] = "active";
        User::create($request->all());

        // Kembali ke halaman sebelumnya setelah registrasi berhasil
        return redirect()->back()->with('success', 'User berhasil ditambahkan!');
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('login');
    }

    // // Lupaa Password

    // public function forgot() {
    //     return view ('auth.forgot');
    // }
    
    // public function forgot_act(Request $request) {
    //     $customMessage =[
    //         'email.required'    => 'Email tidak boleh kosong',
    //         'email.email'       => 'Email tidak valid',
    //         'email.exists'      => 'Email tidak terdaftar di database',
    //     ];
        
    //     $request->validate([
    //         'email' => 'required|email|exists:users,email'
    //     ],$customMessage);

    //     $token = \Illuminate\Support\Str::random(60);

    //     PasswordResetToken::updateOrCreate(
    //     [
    //         'email' => $request->email
    //     ],
            
    //         [
    //         'email' => $request->email,
    //         'token' => $token,
    //         'created_at' => now(),
    //     ]);

    //     Mail::to($request->email)->send(new ResetPasswordMail($token));

    //     return redirect()
    //     ->route('forgot')
    //     ->with('success','Kami telah mengirim link reset password ke email');
    // }

    // public function validasi_act(Request $request) {
    //     $customMessage =[
    //         'password.required'    => 'Password tidak boleh kosong',
    //         'password.min'       => 'Password minimal 8 karakter',
    //     ];
        
    //     $request->validate([
    //         'password' => 'required|min:8'
    //     ],$customMessage);

    //     $token = PasswordResetToken::where('token', $request->token)
    //     ->first();

    //     if (!$token) {
    //         return redirect()
    //         ->route('login')
    //         ->with('failed','Token tidak valid');
    //     }

    //     $user = User::where('email',$token->email)
    //     ->first();

    //     if (!$user) {
    //     return redirect ()
    //     ->route('login')
    //     ->with('failed','Email tidak terdaftar di database');
    //     }

    //     $user->update([
    //         'password' => Hash::make($request->password)
    //     ]);

    //     $token->delete();

    //     return redirect()
    //     ->route('login')
    //     ->with('success','Password berhasil direset');
    // }
       

    // public function validasi(Request $request, $token) {
    //     $getToken = PasswordResetToken::where('token', $token)
    //     ->first();

    //     if (!$getToken) {
    //         return redirect()
    //         ->route('login')
    //         ->with('success','Kami telah mengirim link reset password ke email');
    //     }

    //     return view ('auth.validasi-token', compact('token'));
    // }
}

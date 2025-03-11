<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
       $username = "koppas";
       $password = "x0121oke";
       $hashPassword = Hash::make($password);
       if($username){
        if(password_verify($request->passwowrd,$hashPassword)){
            session()->put([
                "isLogin"=>"1",
                "name" => $username
            ]);
            return response()->json([
                "msg"=>"Login Berhasil",
                "isLogin" => "1"
            ]);
        }else{
            return response()->json([
                "msg"=>"Password Salah",
                "isLogin" => "0"
            ]);
        }
       }else{
        return response()->json([
            "msg"=>"Username atau Password Salah",
            "isLogin" => "0"
        ]);
       }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index(){
        return view("auth.login");
    }
    public function login(Request $request){
        $username = "koppas";
        $password = "x0121oke";
        $hashPassword = Hash::make($password);
        if($request->username == $username){
         if(password_verify($request->password,$hashPassword)){
             $request->session()->put([
                 "isLogin"=>1,
                 "name" => $username
             ]);
             return redirect('/');
            //  return response()->json([
            //      "msg"=>"Login Berhasil",
            //      "isLogin" => "1"
            //  ]);
         }else{
            $request->session()->put([
                "isLogin"=>0,
                "name" => $username
            ]);
            return redirect('/login')->with('status', 'Login Gagal!');

            //  return response()->json([
            //      "msg"=>"Password Salah",
            //      "isLogin" => "0"
            //  ]);
         }
        }else{
            $request->session()->put([
                "isLogin"=>0,
                "name" => $username
            ]);
            return redirect('/login')->with('status', 'Username atau Password Salah!');

        }
    }
    public function logout(Request $request)
    {

        // $request->session()->invalidate();
        $request->session()->flush();
        // $request->session()->invalidate();
        return redirect(url('/login'));
    }
}

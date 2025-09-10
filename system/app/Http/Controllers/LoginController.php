<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function login_post(Request $request)
    {
         $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $credentials = $request->only("email", "password");
        if(Auth::attempt($credentials)){
            return redirect()->route('admin.index');
        } else{
            return redirect()->route(route: 'login.index')->with('errors', 'Login ou senha inválido');
        }
    }

        public function register()
    {
        return view('register');
    }

    public function register_post(Request $request)
    {
        $request->validate([
            'fullname' => 'required',
            'email' => 'required',
            'password' => 'required'
        ]);

        $user = new User();
        $user->name = $request->fullname;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        if($user->save()){
            return redirect()->route(route: 'login.index')->with('success', 'Cadastro realizado');
        } else {
             return redirect()->route('login.register')->with('error', 'Cadastro não realizado');
        }
    }
}

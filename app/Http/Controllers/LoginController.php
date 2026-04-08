<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    //
    function login(Request $request){
       $eror = $request->validate([
        'email'=>'required|email:rfc,dns',
        'password'=>'required',
        ],
        [

        ]);

        $credentails = $request->only('email','password');
        if(Auth::attempt($credentails, $request->boolean('remember'))){
            $request->session()->regenerate();
            $user = Auth::user();
            // dd($user->role);
            if($user->role === 'admin'){
                return redirect('/admin');
            }
            return redirect('/home');
        }
        return back()->withErrors([
            'email'=>'invalid credentails'
        ])->onlyInput('email');
    }


    }



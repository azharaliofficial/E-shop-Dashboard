<?php

namespace App\Http\Controllers;

use App\Models\Register;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class RegisterController extends Controller
{
    //
    function store(Request $request){
    // dd($request->all());
    
    $request->validate([
        'fullname'=>'required ',
        'username'=>'required|min:5|unique:users_registers',
        'email'=>'required|email:rfc,dns|unique:users_registers',
        'identity'=>'required',
        'password'=>'required|min:8',
        'role'=>'user',
    ],[

    ]);

        Register::create([
            'fullname'=>$request->fullname,
            'username'=>$request->username,
            'email'=>$request->email,
            'identity'=>$request->identity,
            'password'=>Hash::make($request->password),
        ]);
        return redirect('/login');
    }
}

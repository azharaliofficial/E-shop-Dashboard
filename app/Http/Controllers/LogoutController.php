<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use function Pest\Laravel\session;

class LogoutController extends Controller
{
    //
    function logout(Request $request){
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login'); 
    }
}

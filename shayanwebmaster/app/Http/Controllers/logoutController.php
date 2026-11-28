<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class logoutController extends controller
{
    public function logout()
    {
        Auth::logout();
        return redirect(route('user'));
    }
}

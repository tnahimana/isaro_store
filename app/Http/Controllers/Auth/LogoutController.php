<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function index()
    {
         auth()->logout();

        return redirect('/');
    }
    public function store(Request $request)
    {
        auth()->user()->tokens()->delete();
        auth()->logout();
        auth()->logoutOtherDevices();

        return redirect('/');
    }
}

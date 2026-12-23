<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store()
    {
        // validate
        $attributes = request()->validate([
            'login'    => ['required'],
            'password' => ['required'],
        ]);

        // log in
        if (!Auth::attempt($attributes)) {
            throw ValidationException::withMessages([
                'login' => 'Извините, эти данные не подходят.'
            ]);
        }

        // regenerate session token
        request()->session()->regenerate();

        // redirect
        return redirect('/tracker');
    }

    public function destroy()
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    }
}

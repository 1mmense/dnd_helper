<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store()
    {
        $attributes = request()->validate([
            'login'    => ['required', 'unique:users,login'],
            'name'     => ['required'],
            'password' => ['required', Password::min(4), 'confirmed'], // password_confirmation
        ]);

        $user = User::create($attributes);

        Auth::login($user);

        return redirect('/tracker');
    }
}

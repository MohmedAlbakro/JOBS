<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class SessionContrloller extends Controller
{
    public function create(){

        return view('auth.login');
    }

    public function store(){

        $attributes = request()->validate([
            'email' =>['required','email'],
            'password' =>['required'],
        ]);

        if(!Auth::attempt($attributes)){
            return back()->withErrors([
                'email'=>' there is  a wrong ..'
            ]);
        }
        request()->session()->regenerate();
        return redirect('/jobs');
    }

    public function destroy(){
        Auth::logout();
        return redirect('/jobs');
    }
}

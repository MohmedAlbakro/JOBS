<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;

class RegisteredUserContrloller extends Controller
{
   public function register(){
       return view('auth.register');
   }

   public function store(Request $request){

       $userAttributes = request()->validate([
           'name' =>['required'],
           'email' =>['required','email'],
           'password' =>['confirmed',Password::min(6)],
       ]);
        $request->validate([
           'name' =>['required'],
           'logo' =>['required',File::types(['png','jpg','webp'])],
       ]);

       $logoPath = $request->logo->store('Logos');
       $user = User::create($userAttributes);
       $user->employer()->create([
           'name'=>$request->name,
           'logo'=>$logoPath
       ]);
       Auth::login($user);
       return redirect('/jobs');
   }
}

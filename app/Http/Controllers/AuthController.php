<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
      $validator=Validator::make($request->all(),[
        'name'=>'required|string|max:255',
        'email'=>'required|email|unique:users,email',
        'password'=>'required|string|min:6|confirmed',
      ]);

      if($validator->fails()){
          return redirect()->back()->withErrors($validator)->withInput();
      }

      $user = User::create([
          'name' => $request->input('name'),
          'email' => $request->input('email'),
          //'password' => bcrypt($request->input('password')),
          'password' => Hash::make($request->input('password')),
      ]);
     // dd($user);
        return redirect()->route('login')->with('success', 'Registration successful!');
    }


    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
      $credentials = Validator::make($request->all(),[
        'email'=>'required|email',
        'password'=>'required|string|min:6',
      ]);

     if(Auth::attempt($credentials->validated(),$request->filled('remember'))){
        $request->session()->regenerate();
        return redirect()->intended('dashboard');
       
     }

     return redirect()->back()->withErrors(['Invalid credentials'])->withInput();
    }


    public function dashboard()
    {
        return view('auth.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

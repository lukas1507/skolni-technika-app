<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Zadejte e-mailovou adresu.',
            'email.email'       => 'Zadejte platný formát e-mailu.',
            'password.required' => 'Zadejte heslo.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'spravce') {
                return redirect()->intended(route('admin.index'));
            }

            return redirect()->intended(route('katalog'));
        }

        return back()->withErrors([
            'email' => 'Zadaný e-mail nebo heslo není správné.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'      => 'Vyplňte své jméno a příjmení.',
            'email.unique'       => 'Tento školní e-mail je již zaregistrovaný.',
            'password.min'       => 'Heslo musí mít alespoň 6 znaků.',
            'password.confirmed' => 'Zadaná hesla se neshodují.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'student', 
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('katalog');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
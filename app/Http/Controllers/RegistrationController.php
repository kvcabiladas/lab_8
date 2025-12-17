<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    //registration form display
    public function showRegistrationForm()
    {
        if (View::exists('register')) {
            return view('register');
        }
        return "Register view not found.";
    }

    //form submission handling
    public function processRegistration(Request $request)
    {
        //validate input
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        //create user
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        // Auto-login
        Auth::login($user);

        // Redirect to blog posts
        return redirect()->route('posts.index');
    }
}

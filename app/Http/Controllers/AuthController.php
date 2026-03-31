<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login($email = null, $password = null)
    {
        if ($email === 'iamabhi0619@gmail.com' && $password === '12345678') {
            return redirect()
                ->route('dashboard')
                ->with('email', $email)
                ->with('message', 'Welcome Abhishek');
        } else {
            return redirect('/error');
        }
    }
}

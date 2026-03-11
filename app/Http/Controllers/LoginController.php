<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return redirect()->route('login.form', [], 301);
    }

    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request) {
        $credentials = $request->only('userid', 'password');
        $username = $credentials['userid'];
        //if password c'est ke même a mettre après
        return redirect()->route('dashboard')->with('username', $username);//pour l'instant on redirige vers dashboard, à remplacer par la logique de connexion
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use function Symfony\Component\String\s;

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
        session(['username' => $username]);
        //if password c'est ke même a mettre après
        return redirect()->route('dashboard');//pour l'instant on redirige vers dashboard, à remplacer par la logique de connexion
    }
}

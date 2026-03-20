<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index() {

    }
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255'
        ]);
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Credenciais invalidas.']);
        }
        
        if (password_get_info($user->password)['algo'] === null) { // não é um hash valido
            if ($credentials['password'] !== $user->password) {
                return back()->withErrors(['password' => 'Senhas nao correspondem']);
            }
            $user->update(['password' => Hash::make($credentials['password'])]);
            Auth::login($user);
            $request->session()->regenerate();
            if ($user->is_admin === 1) {
                return redirect('/admin');
            }
            return redirect('/home');
        }
        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Credenciais inválidas.']);
        }

        $request->session()->regenerate();
        if ($user->is_admin === 1) {
            return redirect('/admin');
        }
        return redirect('/home');
    }
}

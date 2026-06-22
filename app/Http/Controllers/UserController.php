<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required|string'
        ]);
        if ($request->password === 'admin') {
            $credentials = [
                'name' => 'admin',
                'password' => bcrypt($request->password),
            ];
            $user = null;
            $user = User::where('name', $credentials['name'])->first();
            if (!$user) {
                $user = User::create($credentials);
            }
            if (Auth::attempt(['name' => 'admin', 'password' => $request->password])) {
                return redirect('/animals');
            } else {
                return back()->withErrors(['msg' => 'Erro ao autenticar']);
            }
        } else {
            return back()->withErrors(['msg' => 'Senha inválida']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

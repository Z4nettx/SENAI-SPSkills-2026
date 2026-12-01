<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'username' => 'required|string',
            'password' => 'required|string'
        ]);
        if ($validator->fails()) {
            $errors = $validator->failed();
            return response()->json(['message' => "Errors: $errors"]);
        }
        $users = collect(json_decode(Storage::disk('public')->get('users.json'), true));
        $user = $users->where('name', $request->name)->first();
        if ($user) return response()->json(['message' => 'Usuário já cadastrado']);
        $user = [
            'id' => count($users) + 1,
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'album_id' => count($users)+1,
            'handledStickers' => []
        ];
        $users[] = $user;
        return response()->json(['message' => Storage::disk('public')->put('users.json', $users)]);
        if (Storage::disk('public')->put('users.json', json_encode($users, JSON_PRETTY_PRINT))) {
            return response()->json(['message' => 'Usuário cadastrado com sucesso'], 201);
        }
        return response()->json([$user['password']], 400);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'password' => 'required|string'
        ]);
        if ($validator->fails()) {
            $errors = $validator->failed();
            return response()->json(['message' => "Errors: $errors"]);
        }
        $users = collect(Storage::disk('public')->get('users.json'));
        $user = $users->where('name', $request->name);
        if (!$user) return response()->json(['message' => 'Registro não encontrado']);

        $jwt = base64_encode($request->name);
        $token = [
            'token' => $jwt,
            'user_id' => $user->id,
        ];
        Storage::disk('public')->put('token.json', $token);
        return response()->json(['token' => $jwt], 201);
    }
    public function logout(Request $request) // precisa de auth
    {
        $token = $request->bearerToken();
        $tokens = Storage::disk('public')->get('tokens.json');
        foreach ($tokens as $t) {
            if ($t['token'] !== $token) {
                return response()->json(['message' => 'Token Inválido'], 401);
            }
        }
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout realizado com sucesso'], 200);
    }
}

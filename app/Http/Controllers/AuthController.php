<?php

namespace App\Http\Controllers;

use App\Services\ApiResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // validate request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // login attempt
        $email = $request->input('email');
        $password = $request->input('password');
        $attempt = auth()->attempt([
            'email' => $email,
            'password' => $password
        ]);

        if (!$attempt) {
            return ApiResponse::unauthorized();
            // return response()->json(['error' => 'Unauthorized'], 401);
        }

        // authenticate user
        $user = auth()->user();

        // assume o tempo de expiração que esta configurado em config/sanctum.php
        // cria o token de acesso para a api
        // $token = $user->createToken($user->name)->plainTextToken;

        // definir o tempo de expiração do token (em minutos)
        $token = $user->createToken($user->name, ["clients:list", "clients:detail"], now()->addHour())->plainTextToken;
        // adiciona tempo de expiração de 1 hora

        // return the access token for the api requests
        return ApiResponse::success(
            [
                'user' => $user->name,
                'email' => $user->email,
                'token' => $token
            ]
        );
        // return response()->json(['token' => $token ]);
    }

    public function logout(Request $request)
    {
        // $request->user()->tokens()->delete();
        // return ApiResponse::success('Logout with success');

        // dd($user->currentAccessToken(), $request->bearerToken());

        $user = $request->user();

        if (!$user) {
            // Retorna 401 em JSON, em vez de erro 500
            return ApiResponse::unauthorized('Usuário não autenticado ou token inválido.');
        }

        // Remove apenas o token atual
        $user->currentAccessToken()->delete();

        return ApiResponse::success('Logout realizado com sucesso');
    }
}

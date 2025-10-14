<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Services\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// end point: Quando o cliente chamar http://seu-dominio/api/status, o Laravel vai executar essa função anônima e retornar o JSON com o status da API.
Route::get('/status', function () {
    return ApiResponse::success('Api is running');
})->middleware('auth:sanctum');

// cria vários endpoints de uma vez (seguindo o padrão RESTful -> get, post, get, put/patch, delete). O Laravel gera automaticamente as rotas ligadas ao seu ClientController.
Route::apiResource('clients', ClientController::class)->middleware('auth:sanctum');

// auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

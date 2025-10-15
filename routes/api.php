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

// // esse metodo é o mesmo que o de cima, mas aqui eu crio as rotas manualmente, porem ele nçao funciona como deveria ser, por isso é melhor usar o de cima
// Route::get('clients', [ClientController::class, 'index'])->middleware(['auth:sanctum', 'abilities:clients:list']); // Listar todos os clientes
// Route::post('clients', [ClientController::class, 'store']); // Criar um novo cliente
// Route::get('clients/{client}', [ClientController::class, 'show'])->middleware(['auth:sanctum', 'abilities:clients:detail']); // Mostrar um cliente específico
// Route::put('clients/{client}', [ClientController::class, 'update']); // Atualizar um cliente específico
// Route::delete('clients/{client}', [ClientController::class, 'delete']); // Deletar um cliente específico

// auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

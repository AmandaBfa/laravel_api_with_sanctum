<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Services\ApiResponse;
use Illuminate\Http\Request;

//é um Resource Controller no Laravel.
// um estrutura criado, que tem como padrão, na qual é a estrutura mais usada em APIs e CRUDs e vc mesmo implementa a logica de cada um  
class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // check if the token allows this result
        if (!auth()->user()->tokenCan('clients:list')) {
            return ApiResponse::error('Access denied', 401);
        }

        // return all clients in the database
        return ApiResponse::success(Client::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate the request
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:clients',
            'phone' => 'required',
        ]);

        // se tudo ocorrer normal, add a new client to the database
        $client = Client::create($request->all());

        // devolver uma resposta de sucesso
        // return response()->json(['message' => 'Client created successfully','data' => $client,], 200);
        return ApiResponse::success($client);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // check if the token allows this result
        if (!auth()->user()->tokenCan('clients:detail')) {
            return ApiResponse::error('Access denied', 401);
        }

        // show client details
        $client = Client::find($id);

        // return a response
        if ($client) {
            return ApiResponse::success($client);
        } else {
            return ApiResponse::error('Client not found');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validate the request
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:clients,email,' . $id,
            'phone' => 'required',
        ]);

        // update the client data in database
        $client = Client::find($id);
        if ($client) {
            $client->update($request->all());
            return ApiResponse::success($client);
            // return response()->json(['message' => 'Client update successfully', 'data' => $client], 200);
        } else {
            return ApiResponse::error('Client not found');
            // return response()->json(['message' => 'Client not found'], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // delete the client
        $client = Client::find($id);

        if ($client) {
            $client->delete();
            return ApiResponse::success('Client deleted successfully');
            // return response()->json(['message' => 'Client deleted successfully',], 200);
        } else {
            return ApiResponse::error('Client not found');
            // return response()->json(['message' => 'Client not found'], 404);
        }
    }
}

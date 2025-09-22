<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as RoutingController;

class ClientController extends RoutingController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $clients = Client::latest('created_at');

        if ($request->filled('name')) {
            $clients->where('name', 'LIKE', "%{$request->name}%")
                ->where('company', 'LIKE', "%{$request->name}%");
        }

        return inertia('Client/Index', [
            'clients' => $clients->paginate(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return inertia('Client/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClientRequest $clientRequest)
    {
        Client::create($clientRequest->validated());

        return response()->json('success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
         return inertia('Client/Edit', [
            'client' => $client,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClientRequest $clientRequest, Client $client)
    {
        $client->update($clientRequest->validated());

        return response()->json('success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        if (auth()->user()->role != 'admin') abort(403);
        $client->delete();
        return response()->json('success');
    }
}

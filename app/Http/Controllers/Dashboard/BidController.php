<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\BidRequest;
use App\Models\Bid;
use Illuminate\Http\Request;

class BidController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $bids = Bid::latest('created_at');

        if ($request->filled('name')) {
            $bids->where('name', 'LIKE', "%{$request->name}%")
                ->orWhere('persons_account', 'LIKE', "%{$request->name}%");
        }

        return inertia('Bid/Index', [
            'bids' => $bids->paginate(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Bid/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BidRequest $bidRequest)
    {
        Bid::create($bidRequest->validated());

        return response()->json('success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bid $bid)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bid $bid)
    {
        return inertia('Bid/Edit', [
            'bid' => $bid,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BidRequest $bidRequest, Bid $bid)
    {
        $bid->update($bidRequest->validated());

        return response()->json('success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bid $bid)
    {
        if (auth()->user()->role != 'admin') abort(403);
        $bid->delete();
        return response()->json('success');
    }
}

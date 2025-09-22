<?php

namespace App\Http\Controllers;

use App\Http\Requests\BidRequest;
use App\Http\Requests\ClientBidRequest;
use App\Models\Bid;
use Illuminate\Http\Request;

class BidController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function __invoke(ClientBidRequest $clientBidRequest) {
        Bid::create($clientBidRequest->validated() + [
            'status' => 'new'
        ]);

        if ($clientBidRequest->ajax()) {
             return response()->json([
                'message' => 'Ваша заявка была успешно принята в обработку.'
            ]);
        }

       return redirect()->back();
    }
}

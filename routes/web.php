<?php

use App\Http\Controllers\BidController;
use App\Http\Controllers\Dashboard\BidController as DashboardBidController;
use App\Http\Controllers\Dashboard\ClientController;
use App\Http\Controllers\Dashboard\UserController as DashboardUserController;
use App\Http\Controllers\HomeController;
use App\Models\Bid;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', HomeController::class)->name('home');
Route::post('/bid', BidController::class)->name('bid.store');

Route::any('register', function () {
    return redirect('/login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/', function () {
        return Inertia::render('Dashboard', [
             'statistic' => [
                'users' => User::count(),
                'clients' => Client::count(),
                'bids' => Bid::count(),
            ]
        ]);
    })->name('dashboard');

    Route::resources([
        'bids'              =>      DashboardBidController::class,
        'users'             =>      DashboardUserController::class,
        'clients'           =>      ClientController::class,
    ]);
});


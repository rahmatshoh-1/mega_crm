<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Requests\UserEditRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\Upload;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::query();
        
        if (!empty($request->name)) {
            $users->where('name', 'LIKE', "%" . $request->name . "%");
        }

        if (!empty($request->email)) {
            $users->where('email', 'LIKE', "%" . $request->email . "%");
        }
       
        return Inertia::render('User/Index', [
            'users' => $users->paginate(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('User/Create', [
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $avatar = '';
        if (!empty($request->profile_photo_path)) {
            $avatar = Upload::image($request->profile_photo_path['url'], 'avatar');
        }

        User::create(array_merge($request->validated(), [
            'profile_photo_path' => $avatar,
        ]));

        return response()->json('success');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return Inertia::render('User/Edit', [
            "user" => $user,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserEditRequest $request, User $user)
    {
        $avatar = $request->profile_photo_path;
        if (isset($request->profile_photo_path['url'])) {
            $avatar = Upload::image($request->profile_photo_path['url'], 'avatar');
        }

        $user->update(array_merge($request->validated(), [
            'profile_photo_path' => $avatar,
        ]));

        return response()->json('success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json('success');
    }
}

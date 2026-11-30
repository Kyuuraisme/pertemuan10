<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class userController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $users = User::query()->toSql();
        // $users = User::where('id',  1)->get();
        // $users = User::with('transaksiBuku')->limit(67)->get();

        // $usersPost = User::create([
        //     'name' => 'Ega',
        //     'email' => 'abc@gmail.com',
        //     'password' => '123456789',
        // ]);

        // $usersUpdate = user::where('id', 113)->update([
        //     'name' =>'Marteen'
        // ]);

        $usersDelete = User::where('id', 113)->delete();

        return $usersDelete;
        // return view('index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    const USERS = [
        ['id' => 1, 'name' => 'Abhishek', 'email' => 'abhi@gmail.com'],
        ['id' => 2, 'name' => 'Arin', 'email' => 'arin@gmail.com'],
        ['id' => 3, 'name' => 'Alok', 'email' => 'alok@gmail.com'],
        ['id' => 4, 'name' => 'Jai', 'email' => 'jai@gmail.com']
    ];

    public function index()
    {
        return response()->json(self::USERS);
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

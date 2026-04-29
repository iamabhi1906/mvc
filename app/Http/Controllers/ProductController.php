<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return "This is the index method of all product controller";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return "This is the create method of product controller";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return "This is the store method of product controller";
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return "This is the show method of product controller with id: " . $id;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return "This is the edit method of product controller with id: " . $id;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return "This is the update method of product controller with id: " . $id;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return "This is the destroy method of product controller with id: " . $id;
    }
}
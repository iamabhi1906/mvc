<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookController extends Controller
{
    const BOOKS = [
        ['id' => 1, 'title' => 'Book 1', 'author' => 'Author 1'],
        ['id' => 2, 'title' => 'Book 2', 'author' => 'Author 2'],
        ['id' => 3, 'title' => 'Book 3', 'author' => 'Author 3'],
        ['id' => 4, 'title' => 'Book 4', 'author' => 'Author 4']
    ];
    public function index()
    {
        return response()
            ->json(self::BOOKS)
            ->cookie('bookCookies', 'This is a cookies from book controller', 120);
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
        $book = null;
        foreach (self::BOOKS as $b) {
            if ($b['id'] == (int) $id) {
                $book = $b;
                break;
            }
        }
        if (!$book) {
            return response()
                ->json(['message' => 'Book not found'], 404);
        }
        return response()
            ->json($book);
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

<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $books = Book::when($search, function ($query, $search) {
            $query->where('title', 'like', '%' . $search . '%');
        })->paginate(10);

        return response()->json([
            'status' => 'success',
            'data' => [
                "books" => $books
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validate = $request->validate([
                'genre_id' => 'required|exists:genres,id',
                'title' => 'required|string',
                'description' => 'required|string',
                'penerbit' => 'required|string',
                'penulis' => 'required|string',
                'tahun' => 'required|string',
                'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
            ]);


            $file = $request->file('image');

            $path = $file->store('books', 'public');


            $book = Book::create([
                'genre_id' => $validate['genre_id'],
                'title' => $validate['title'],
                'description' => $validate['description'],
                'penerbit'=>$validate['penerbit'],
                'penulis'=>$validate['penulis'],
                'tahun'=>$validate['tahun'],
                'image' => $path
            ]);

            return response()->json([
                'status' => "success",
                'message' => 'Book created successfully',
                'data' => $book
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Book $book)
    {
        try {
            $validate = $request->validate([
                'genre_id' => 'nullable|exists:genres,id',
                'title' => 'nullable|string',
                'description' => 'nullable|string',
                'penerbit' => 'nullable|string',
                'penulis' => 'nullable|string',
                'tahun' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            $data = [];

            if (isset($validate['genre_id'])) {
                $data['genre_id'] = $validate['genre_id'];
            }

            if (isset($validate['title'])) {
                $data['title'] = $validate['title'];
            }

            if (isset($validate['description'])) {
                $data['description'] = $validate['description'];
            }

            if ($request->hasFile('image')) {

                if ($book->image) {
                    Storage::disk('public')->delete($book->image);
                }

                $file = $request->file('image');
                $path = $file->store('books', 'public');

                $data['image'] = $path;
            }

            $book->update($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Book updated successfully',
                'data' => $book
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Book deleted successfully'
        ]);
    }
}

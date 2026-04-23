<?php
namespace App\Http\Controllers;

use App\Services\BookService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    protected $service;

    public function __construct(BookService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $books = $this->service->getBooks(
            $request->query('search'),
            $request->query('page', 1)
        );

        return response()->json([
            'status' => 'success',
            'data' => ['books' => $books]
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'genre_id' => 'required|exists:genres,id',
            'title' => 'required|string',
            'description' => 'required|string',
            'penerbit' => 'required|string',
            'penulis' => 'required|string',
            'tahun' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $book = $this->service->createBook($data, $request->file('image'));

        return response()->json([
            'status' => 'success',
            'data' => $book
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'genre_id' => 'nullable|exists:genres,id',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'penerbit' => 'nullable|string',
            'penulis' => 'nullable|string',
            'tahun' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $book = $this->service->updateBook($id, $data, $request->file('image'));

        return response()->json([
            'status' => 'success',
            'data' => $book
        ]);
    }

    public function destroy($id)
    {
        $this->service->deleteBook($id);

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function importBook()
    {
        $this->service->importBooks();

        return response()->json([
            'status' => 'success',
            'message' => 'Import berjalan di background'
        ]);
    }
}

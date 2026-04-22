<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class RestoreBookController extends Controller
{
    public function getTrash()
    {
        $book = Book::onlyTrashed()->get();

        return response()->json([
            'status' => 'success',
            'data' => $book
        ]);
    }


    public function restore($id)
    {
        $book = Book::onlyTrashed()->find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found in trash'
            ], 404);
        }

        $book->restore();

        return response()->json([
            'status' => 'success',
            'message' => 'Book restored successfully'
        ]);
    }

    public function forceDelete($id)
    {
        $book = Book::onlyTrashed()->find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found in trash'
            ], 404);
        }

        $book->forceDelete();

        return response()->json([
            'status' => 'success',
            'message' => 'Book permanently deleted'
        ]);
    }
}

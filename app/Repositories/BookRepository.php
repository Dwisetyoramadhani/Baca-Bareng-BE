<?php
namespace App\Repositories;

use App\Models\Book;

class BookRepository
{
    public function getBooks($search)
    {
        return Book::when($search, function ($q, $search) {
            $q->where('title', 'like', "%$search%");
        })->paginate(10);
    }

    public function find($id)
    {
        return Book::findOrFail($id);
    }

    public function create($data)
    {
        return Book::create($data);
    }

    public function update($book, $data)
    {
        return $book->update($data);
    }

    public function delete($book)
    {
        return $book->delete();
    }
}

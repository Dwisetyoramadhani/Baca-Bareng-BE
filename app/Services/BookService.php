<?php
namespace App\Services;

use App\Repositories\BookRepository;
use App\Jobs\SendBookCreatedNotification;
use App\Jobs\ImportBooksJob;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class BookService
{
    protected $repo;

    public function __construct(BookRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getBooks($search, $page)
    {
        $key = "books:search:$search:page:$page";

        return Cache::remember($key, 60, function () use ($search) {
            return $this->repo->getBooks($search)->toArray();
        });
    }

    public function createBook($data, $image)
    {
        $data['image'] = $image->store('books', 'public');

        $book = $this->repo->create($data);

        Cache::tags(['books'])->flush();

        SendBookCreatedNotification::dispatch($book);

        return $book;
    }

    public function updateBook($id, $data, $image = null)
    {
        $book = $this->repo->find($id);

        if ($image) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }

            $data['image'] = $image->store('books', 'public');
        }

        $this->repo->update($book, $data);

        Cache::tags(['books'])->flush();

        return $book;
    }

    public function deleteBook($id)
    {
        $book = $this->repo->find($id);

        $this->repo->delete($book);

        Cache::tags(['books'])->flush();
    }

    public function importBooks()
    {
        $data = [];

        for ($i = 1; $i <= 1000; $i++) {
            $data[] = [
                'title' => 'Book ' . $i,
                'description' => 'Desc ' . $i,
                'penerbit' => 'Publisher ' . rand(1, 10),
                'penulis' => 'Author ' . rand(1, 20),
                'tahun' => rand(2000, 2024),
                'image' => 'https://placehold.net/400x600.png',
                'genre_id' => rand(1, 5),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        collect($data)->chunk(100)->each(function ($chunk) {
            ImportBooksJob::dispatch($chunk->toArray());
        });
    }
}

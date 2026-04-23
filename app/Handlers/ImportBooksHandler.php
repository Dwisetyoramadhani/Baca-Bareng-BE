<?php

namespace App\Handlers;

use App\Repositories\BookRepository;

class ImportBooksHandler
{
    protected $repo;

    public function __construct(BookRepository $repo)
    {
        $this->repo = $repo;
    }

    public function handle(array $data)
    {
        collect($data)->chunk(100)->each(function ($chunk) {
            $this->repo->insertBatch($chunk->toArray());
        });
    }
}

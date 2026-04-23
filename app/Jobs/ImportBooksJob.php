<?php

namespace App\Jobs;

use App\Handlers\ImportBooksHandler;
use App\Models\Book;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ImportBooksJob implements ShouldQueue
{
    use Queueable;
    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function handle(ImportBooksHandler $handler)
    {
        $handler->handle($this->data);
    }
}

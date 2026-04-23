<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendBookCreatedNotification implements ShouldQueue
{
    use Queueable;
    public $book;

    /**
     * Create a new job instance.
     */
    public function __construct($book)
    {
        $this->book = $book;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        sleep(3);

        Log::info('Book notification sent', [
            'title' => $this->book->title
        ]);
    }
}

<?php

namespace App\Jobs;

use App\Events\NotificationSent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class LongRunningTaskJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $taskId;

    public function __construct(string $taskId)
    {
        $this->taskId = $taskId;
    }

    public function handle(): void
    {
        // Simulate long processing (30 seconds)
        sleep(30);

        event(new NotificationSent([
            'title' => 'Task Completed',
            'message' => "Task {$this->taskId} finished successfully.",
            'time' => now()->toDateTimeString(),
        ]));
    }
}

<?php

namespace App\Jobs;

use App\Models\Task;
use App\Notifications\UpcomingTaskNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendUpcomingTasksNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('JOB ENTERED HANDLE');

        Log::info('Job started');

        $tasks = Task::where('is_done', false)
            ->whereNull('notified_at')
            ->where('start_at', '<=', now()->addDay())
            ->get();

        Log::info('Tasks matching conditions: ' . $tasks->count());

        $tasks->each(function ($task) {
            Log::info('Sending notification for task ID: ' . $task->id);

            $task->student->notify(new UpcomingTaskNotification($task));

            $task->update(['notified_at' => now()]);

            Log::info('Task updated with notified_at: ' . $task->id);
        });

        Log::info('Job finished');
    }
}

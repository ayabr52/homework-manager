<?php

namespace App\Repositories;

use App\Models\Task;

class TaskRepository implements TaskRepositoryInterface
{
     // للجدول (مع paginate)
    public function getUserTasksQuery($userId)
    {
        return Task::where('user_id', $userId)
            ->orderBy('id', 'desc');
    }

    // للتقويم  (Collection كاملة)
    public function getUserTasksForCalendar($userId)
    {
        return Task::where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->get();
    }

    public function createTask(array $data)
    {
        return Task::create($data);
    }

    public function updateTask($taskId, array $data)
    {
        $task = Task::findOrFail($taskId);
        return $task->update($data);
    }

    public function deleteTask($taskId)
    {
        $task = Task::findOrFail($taskId);
        return $task->delete();
    }

    public function findTask($taskId)
    {
        return Task::findOrFail($taskId);
    }
}

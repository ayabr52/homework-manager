<?php

namespace App\Repositories;

use App\Models\Task;

class TaskRepository implements TaskRepositoryInterface
{
    public function getUserTasks($userId)
    {
        return Task::where('user_id', $userId)->get();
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

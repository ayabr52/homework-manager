<?php

namespace App\Repositories;

interface TaskRepositoryInterface
{
    // للجدول (Query Builder)
    public function getUserTasksQuery($userId);

    // للتقويم (Collection كاملة)
    public function getUserTasksForCalendar($userId);

    public function createTask(array $data);
    public function updateTask($taskId, array $data);
    public function deleteTask($taskId);
    public function findTask($taskId);
}

<?php

namespace App\Repositories;

interface TaskRepositoryInterface
{
    public function getUserTasks($userId);
    public function createTask(array $data);
    public function updateTask($taskId, array $data);
    public function deleteTask($taskId);
    public function findTask($taskId);
}

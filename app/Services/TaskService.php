<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
        private ActivityLogService $activityLogService,
    ) {}

    public function getTasksForUser(User $user, array $filters = [])
    {
        return $this->taskRepository->getAllForUser($user->id, $filters);
    }

    public function createTask(User $user, array $data): Task
    {
        $data['user_id'] = $user->id;

        $task = $this->taskRepository->create($data);

        $this->activityLogService->log(
            user: $user,
            action: 'created',
            model: $task,
            description: "Membuat tugas: {$task->title}"
        );

        return $task;
    }

    public function updateTask(Task $task, User $user, array $data): Task
    {
        $before = $task->only(['title', 'status', 'priority', 'due_date']);

        // Jika status berubah ke completed, set completed_at
        if (isset($data['status']) && $data['status'] === 'completed') {
            $data['completed_at'] = now();
        } elseif (isset($data['status']) && $data['status'] !== 'completed') {
            $data['completed_at'] = null;
        }

        $updated = $this->taskRepository->update($task, $data);

        $this->activityLogService->log(
            user: $user,
            action: 'updated',
            model: $updated,
            description: "Mengubah tugas: {$task->title}",
            changes: ['before' => $before, 'after' => $updated->only(array_keys($before))]
        );

        return $updated;
    }

    public function deleteTask(Task $task, User $user): bool
    {
        $this->activityLogService->log(
            user: $user,
            action: 'deleted',
            model: $task,
            description: "Menghapus tugas: {$task->title}"
        );

        return $this->taskRepository->delete($task);
    }

    public function getUserStats(User $user): array
    {
        return $this->taskRepository->getStatsByUser($user->id);
    }
}
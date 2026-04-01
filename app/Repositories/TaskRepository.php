<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskRepository implements TaskRepositoryInterface
{
    public function getAllForUser(int $userId, array $filters = []): LengthAwarePaginator
    {
        return Task::with(['category'])
            ->where('user_id', $userId)
            ->search($filters['search'] ?? null)
            ->filterStatus($filters['status'] ?? null)
            ->filterPriority($filters['priority'] ?? null)
            ->filterCategory($filters['category_id'] ?? null)
            ->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')
            ->paginate($filters['per_page'] ?? 10);
    }

    public function findById(int $id): ?Task
    {
        return Task::with(['user', 'category'])->find($id);
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh();
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }

    public function getStatsByUser(int $userId): array
    {
        $tasks = Task::where('user_id', $userId);

        return [
            'total'       => $tasks->count(),
            'pending'     => (clone $tasks)->where('status', 'pending')->count(),
            'in_progress' => (clone $tasks)->where('status', 'in_progress')->count(),
            'completed'   => (clone $tasks)->where('status', 'completed')->count(),
            'overdue'     => (clone $tasks)->overdue()->count(),
        ];
    }
}
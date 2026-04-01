<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'search',
            'status',
            'priority',
            'category_id',
            'sort',
            'direction',
            'per_page'
        ]);

        $tasks      = $this->taskService->getTasksForUser($request->user(), $filters);
        $categories = Category::orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'categories', 'filters'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('tasks.create', compact('categories'));
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask($request->user(), $request->validated());

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', "Tugas \"{$task->title}\" berhasil dibuat! 🎉");
    }

    public function show(Task $task)
    {
        $this->authorizeTask($task);
        $task->load(['category', 'user']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorizeTask($task);
        $categories = Category::orderBy('name')->get();
        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $updated = $this->taskService->updateTask($task, $request->user(), $request->validated());

        return redirect()
            ->route('tasks.show', $updated)
            ->with('success', "Tugas \"{$updated->title}\" berhasil diperbarui!");
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);
        $title = $task->title;
        $this->taskService->deleteTask($task, auth()->user());

        return redirect()
            ->route('tasks.index')
            ->with('success', "Tugas \"{$title}\" berhasil dihapus.");
    }

    public function complete(Task $task)
    {
        $this->authorizeTask($task);
        $this->taskService->updateTask($task, auth()->user(), [
            'status'       => 'completed',
            'completed_at' => now(),
        ]);

        return back()->with('success', "Tugas \"{$task->title}\" ditandai selesai! ✅");
    }

    // ===== PRIVATE =====
    private function authorizeTask(Task $task): void
    {
        if (!auth()->user()->isAdmin() && $task->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke tugas ini.');
        }
    }
}

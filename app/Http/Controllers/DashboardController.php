<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private TaskService $taskService) {}

    public function index(Request $request)
    {
        $user = $request->user();

        // Statistik tugas
        $stats = $this->taskService->getUserStats($user);

        // Tugas terbaru (5 item)
        $recentTasks = Task::with('category')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        // Tugas yang overdue
        $overdueTasks = Task::with('category')
            ->where('user_id', $user->id)
            ->overdue()
            ->limit(5)
            ->get();

        // Aktivitas terbaru (10 item)
        $recentActivities = ActivityLog::with('user')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'recentTasks',
            'overdueTasks',
            'recentActivities'
        ));
    }
}

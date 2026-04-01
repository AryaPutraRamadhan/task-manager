<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistik global (semua user)
        $stats = [
            'total_users'      => User::count(),
            'total_tasks'      => Task::count(),
            'completed_tasks'  => Task::where('status', 'completed')->count(),
            'overdue_tasks'    => Task::overdue()->count(),
            'total_categories' => Category::count(),
            'active_users'     => User::where('is_active', true)->count(),
        ];

        // User terbaru (5 item)
        $recentUsers = User::latest()
            ->limit(5)
            ->get();

        // Tugas terbaru dari semua user (10 item)
        $recentTasks = Task::with(['user', 'category'])
            ->latest()
            ->limit(10)
            ->get();

        // Aktivitas terbaru dari semua user (10 item)
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Statistik tugas per user (untuk tabel)
        $userStats = User::withCount([
            'tasks',
            'tasks as completed_tasks_count' => function ($query) {
                $query->where('status', 'completed');
            },
            'tasks as pending_tasks_count' => function ($query) {
                $query->where('status', 'pending');
            },
        ])->latest()->limit(10)->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentUsers',
            'recentTasks',
            'recentActivities',
            'userStats'
        ));
    }
}

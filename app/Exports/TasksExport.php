<?php

namespace App\Exports;

use App\Models\Task;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class TasksExport implements FromView, WithTitle
{
    public function __construct(private int $userId) {}

    public function view(): View
    {
        $tasks = Task::with(['category'])
            ->where('user_id', $this->userId)
            ->latest()
            ->get();

        return view('exports.tasks-excel', compact('tasks'));
    }

    public function title(): string
    {
        return 'Daftar Tugas';
    }
}

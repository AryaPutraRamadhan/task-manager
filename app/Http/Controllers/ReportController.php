<?php

namespace App\Http\Controllers;

use App\Exports\TasksExport;
use App\Models\Task;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total'       => Task::where('user_id', auth()->id())->count(),
            'completed'   => Task::where('user_id', auth()->id())->where('status', 'completed')->count(),
            'overdue'     => Task::where('user_id', auth()->id())->overdue()->count(),
        ];

        return view('reports.index', compact('stats'));
    }

    public function exportExcel()
    {
        return Excel::download(
            new TasksExport(auth()->id()),
            'tugas-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf()
    {
        $tasks = Task::with(['category'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $pdf = Pdf::loadView('exports.tasks-pdf', compact('tasks'));

        return $pdf->download('tugas-' . now()->format('Y-m-d') . '.pdf');
    }
}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tugas</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        .header { margin-bottom: 18px; }
        .title { font-size: 20px; font-weight: bold; margin: 0 0 4px; }
        .subtitle { color: #6b7280; margin: 0; }
        .stats { width: 100%; margin: 16px 0 20px; }
        .stats td { width: 33.33%; padding: 10px 12px; border: 1px solid #e5e7eb; background: #f9fafb; }
        .stats-label { display: block; font-size: 11px; color: #6b7280; margin-bottom: 4px; }
        .stats-value { font-size: 18px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; vertical-align: top; }
        th { background: #111827; color: #ffffff; font-size: 11px; text-align: left; }
        td { font-size: 11px; }
        .muted { color: #6b7280; }
        .footer { margin-top: 18px; font-size: 10px; color: #6b7280; text-align: right; }
    </style>
</head>
<body>
    @php
        $completedCount = $tasks->where('status', 'completed')->count();
        $overdueCount = $tasks->filter(function ($task) {
            return $task->due_date && $task->due_date->isPast() && !in_array($task->status, ['completed', 'cancelled']);
        })->count();
    @endphp

    <div class="header">
        <p class="title">Laporan Tugas</p>
        <p class="subtitle">Dicetak pada {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table class="stats">
        <tr>
            <td>
                <span class="stats-label">Total Tugas</span>
                <span class="stats-value">{{ $tasks->count() }}</span>
            </td>
            <td>
                <span class="stats-label">Tugas Selesai</span>
                <span class="stats-value">{{ $completedCount }}</span>
            </td>
            <td>
                <span class="stats-label">Tugas Terlambat</span>
                <span class="stats-value">{{ $overdueCount }}</span>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 22%;">Judul</th>
                <th style="width: 18%;">Kategori</th>
                <th style="width: 12%;">Prioritas</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 14%;">Deadline</th>
                <th style="width: 14%;">Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <strong>{{ $task->title }}</strong>
                    @if($task->description)
                    <div class="muted">{{ $task->description }}</div>
                    @endif
                </td>
                <td>{{ $task->category?->name ?? '-' }}</td>
                <td>{{ ucfirst($task->priority) }}</td>
                <td>{{ str($task->status)->replace('_', ' ')->title() }}</td>
                <td>{{ $task->due_date?->format('d M Y') ?? '-' }}</td>
                <td>{{ $task->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada data tugas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">TaskManager</div>
</body>
</html>

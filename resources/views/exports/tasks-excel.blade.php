<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Kategori</th>
            <th>Prioritas</th>
            <th>Status</th>
            <th>Deadline</th>
            <th>Dibuat</th>
            <th>Diselesaikan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $task)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $task->title }}</td>
            <td>{{ $task->description ?: '-' }}</td>
            <td>{{ $task->category?->name ?? '-' }}</td>
            <td>{{ ucfirst($task->priority) }}</td>
            <td>{{ str($task->status)->replace('_', ' ')->title() }}</td>
            <td>{{ $task->due_date?->format('d-m-Y') ?? '-' }}</td>
            <td>{{ $task->created_at->format('d-m-Y H:i') }}</td>
            <td>{{ $task->completed_at?->format('d-m-Y H:i') ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="9">Belum ada data tugas.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- resources/views/tasks/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Daftar Tugas')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tugas Saya</h1>
        <a href="{{ route('tasks.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white
                  px-4 py-2 rounded-lg font-medium text-sm transition-colors">
            + Tugas Baru
        </a>
    </div>

    {{-- Filter & Search --}}
    <form method="GET" action="{{ route('tasks.index') }}"
          class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-4">
        <div class="flex flex-wrap gap-3">
            {{-- Search --}}
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Cari tugas..."
                       class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600
                              rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700
                              dark:text-white placeholder-gray-400">
            </div>

            {{-- Filter Status --}}
            <select name="status"
                    class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600
                           rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                @foreach(['pending' => 'Tertunda', 'in_progress' => 'Berlangsung', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $label)
                <option value="{{ $val }}" {{ ($filters['status'] ?? '') === $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
                @endforeach
            </select>

            {{-- Filter Priority --}}
            <select name="priority"
                    class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600
                           rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Prioritas</option>
                @foreach(['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi', 'urgent' => 'Mendesak'] as $val => $label)
                <option value="{{ $val }}" {{ ($filters['priority'] ?? '') === $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
                @endforeach
            </select>

            {{-- Filter Kategori --}}
            <select name="category_id"
                    class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600
                           rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
                @endforeach
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition-colors">
                Filter
            </button>

            @if(array_filter($filters))
            <a href="{{ route('tasks.index') }}"
               class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 border border-gray-300 rounded-lg">
                Reset
            </a>
            @endif
        </div>
    </form>

    {{-- Task List --}}
    @if($tasks->isEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-16 text-center">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Belum ada tugas</h3>
        <p class="text-gray-500 mb-4">Mulai dengan membuat tugas pertama kamu!</p>
        <a href="{{ route('tasks.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">
            + Buat Tugas
        </a>
    </div>
    @else
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Tugas</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Kategori</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Prioritas</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Deadline</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-500 dark:text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach ($tasks as $task)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route('tasks.show', $task) }}"
                               class="font-medium text-gray-900 dark:text-white hover:text-indigo-600 
                                      dark:hover:text-indigo-400 {{ $task->status === 'completed' ? 'line-through text-gray-400' : '' }}">
                                {{ $task->title }}
                            </a>
                            @if($task->is_overdue)
                            <span class="ml-2 text-xs text-red-500">⚠ Terlambat</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($task->category)
                            <span class="px-2 py-1 rounded-full text-xs font-medium"
                                  style="background-color: {{ $task->category->color }}20;
                                         color: {{ $task->category->color }}">
                                {{ $task->category->name }}
                            </span>
                            @else
                            <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $task->priority_color }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $task->status_color }}">
                                {{ match($task->status) {
                                    'pending'     => 'Tertunda',
                                    'in_progress' => 'Berlangsung',
                                    'completed'   => 'Selesai',
                                    'cancelled'   => 'Dibatalkan',
                                    default       => $task->status
                                } }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400">
                            {{ $task->due_date ? $task->due_date->format('d M Y') : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if($task->status !== 'completed')
                                <form method="POST" action="{{ route('tasks.complete', $task) }}">
                                    @csrf
                                    <button type="submit"
                                            class="text-xs text-green-600 hover:text-green-800 font-medium"
                                            onclick="return confirm('Tandai tugas ini selesai?')">
                                        ✓ Selesai
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('tasks.edit', $task) }}"
                                   class="text-xs text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="text-xs text-red-500 hover:text-red-700 font-medium"
                                            onclick="return confirm('Yakin ingin menghapus tugas ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($tasks->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $tasks->withQueryString()->links() }}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
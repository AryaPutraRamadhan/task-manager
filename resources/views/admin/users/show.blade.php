@extends('layouts.app')
@section('title', 'Detail User')

@section('content')
<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}"
               class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.edit', $user) }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-700">
                Edit User
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-gray-900 dark:text-white">Profil</h2>
                <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }}">
                    {{ ucfirst($user->role) }}
                </span>
            </div>

            <dl class="mt-5 space-y-4 text-sm">
                <div>
                    <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                    <dd class="mt-1 font-medium {{ $user->is_active ? 'text-green-600' : 'text-red-600' }}">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500 dark:text-gray-400">Bergabung</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $user->created_at->format('d M Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 dark:text-gray-400">Total Tugas</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $user->tasks_count }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800 xl:col-span-2">
            <h2 class="font-semibold text-gray-900 dark:text-white">Statistik Tugas</h2>
            <div class="mt-5 grid grid-cols-2 gap-4 md:grid-cols-4">
                <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-700/40">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $taskStats['total'] }}</p>
                </div>
                <div class="rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/20">
                    <p class="text-sm text-yellow-700 dark:text-yellow-300">Pending</p>
                    <p class="mt-2 text-2xl font-bold text-yellow-700 dark:text-yellow-300">{{ $taskStats['pending'] }}</p>
                </div>
                <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
                    <p class="text-sm text-blue-700 dark:text-blue-300">Berjalan</p>
                    <p class="mt-2 text-2xl font-bold text-blue-700 dark:text-blue-300">{{ $taskStats['in_progress'] }}</p>
                </div>
                <div class="rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
                    <p class="text-sm text-green-700 dark:text-green-300">Selesai</p>
                    <p class="mt-2 text-2xl font-bold text-green-700 dark:text-green-300">{{ $taskStats['completed'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <h2 class="font-semibold text-gray-900 dark:text-white">Tugas Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($recentTasks as $task)
                <div class="flex items-start justify-between gap-4 p-4">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-gray-900 dark:text-white">{{ $task->title }}</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ $task->category?->name ?? 'Tanpa kategori' }}
                            @if($task->due_date)
                            . Deadline {{ $task->due_date->format('d M Y') }}
                            @endif
                        </p>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $task->status_color }}">
                        {{ str($task->status)->replace('_', ' ')->title() }}
                    </span>
                </div>
                @empty
                <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    User ini belum punya tugas.
                </div>
                @endforelse
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <h2 class="font-semibold text-gray-900 dark:text-white">Aktivitas Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($recentActivities as $activity)
                <div class="p-4">
                    <p class="text-sm text-gray-800 dark:text-gray-200">{{ $activity->description ?: $activity->action }}</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $activity->created_at->diffForHumans() }}</p>
                </div>
                @empty
                <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    Belum ada aktivitas untuk user ini.
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

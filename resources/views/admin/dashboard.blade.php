@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Admin Dashboard</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Ringkasan pengguna, tugas, kategori, dan aktivitas terbaru.
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-700">
            Kelola Users
        </a>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-6">
        @php
            $cards = [
                ['label' => 'Total Users', 'value' => $stats['total_users']],
                ['label' => 'User Aktif', 'value' => $stats['active_users']],
                ['label' => 'Total Tugas', 'value' => $stats['total_tasks']],
                ['label' => 'Tugas Selesai', 'value' => $stats['completed_tasks']],
                ['label' => 'Terlambat', 'value' => $stats['overdue_tasks']],
                ['label' => 'Kategori', 'value' => $stats['total_categories']],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $card['label'] }}</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800 xl:col-span-2">
            <div class="flex items-center justify-between border-b border-gray-200 p-5 dark:border-gray-700">
                <div>
                    <h2 class="font-semibold text-gray-900 dark:text-white">Performa User</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">10 user terbaru beserta progres tugasnya.</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                    Lihat semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-5 py-3 text-left font-medium text-gray-500 dark:text-gray-400">User</th>
                            <th class="px-5 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Role</th>
                            <th class="px-5 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Total</th>
                            <th class="px-5 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Selesai</th>
                            <th class="px-5 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Pending</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($userStats as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-gray-700 dark:text-gray-300">{{ $user->tasks_count }}</td>
                            <td class="px-5 py-4 text-green-600">{{ $user->completed_tasks_count }}</td>
                            <td class="px-5 py-4 text-amber-600">{{ $user->pending_tasks_count }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-500 dark:text-gray-400">
                                Belum ada data user.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <h2 class="font-semibold text-gray-900 dark:text-white">User Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($recentUsers as $user)
                <div class="p-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                            <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                        </div>
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="mt-2 text-xs text-gray-400">
                        {{ ucfirst($user->role) }} . {{ $user->created_at->format('d M Y H:i') }}
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    Belum ada user terbaru.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <h2 class="font-semibold text-gray-900 dark:text-white">Tugas Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($recentTasks as $task)
                <div class="flex items-start justify-between gap-4 p-4">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-gray-900 dark:text-white">{{ $task->title }}</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ $task->user?->name ?? '-' }} . {{ $task->category?->name ?? 'Tanpa kategori' }}
                        </p>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $task->status_color }}">
                        {{ str($task->status)->replace('_', ' ')->title() }}
                    </span>
                </div>
                @empty
                <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    Belum ada tugas terbaru.
                </div>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <h2 class="font-semibold text-gray-900 dark:text-white">Aktivitas Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($recentActivities as $activity)
                <div class="p-4">
                    <p class="text-sm text-gray-800 dark:text-gray-200">{{ $activity->description ?: $activity->action }}</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ $activity->user?->name ?? 'User tidak diketahui' }} . {{ $activity->created_at->diffForHumans() }}
                    </p>
                </div>
                @empty
                <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    Belum ada aktivitas.
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

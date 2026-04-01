{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Selamat datang, {{ auth()->user()->name }}! 👋
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>
        <a href="{{ route('tasks.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white
                  px-4 py-2 rounded-lg font-medium text-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tugas Baru
        </a>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @php
            $statCards = [
                ['label' => 'Total Tugas',    'value' => $stats['total'],       'color' => 'indigo', 'icon' => 'clipboard'],
                ['label' => 'Sedang Berjalan','value' => $stats['in_progress'], 'color' => 'blue',   'icon' => 'clock'],
                ['label' => 'Selesai',        'value' => $stats['completed'],   'color' => 'green',  'icon' => 'check'],
                ['label' => 'Terlambat',      'value' => $stats['overdue'],     'color' => 'red',    'icon' => 'exclamation'],
            ];
        @endphp

        @foreach ($statCards as $card)
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-{{ $card['color'] }}-100 dark:bg-{{ $card['color'] }}-900/30
                            rounded-lg flex items-center justify-center">
                    {{-- Icon SVG sesuai $card['icon'] --}}
                    <svg class="w-5 h-5 text-{{ $card['color'] }}-600 dark:text-{{ $card['color'] }}-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($card['icon'] === 'check')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        @elseif($card['icon'] === 'clock')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        @elseif($card['icon'] === 'exclamation')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                        @endif
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $card['value'] }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $card['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Recent Tasks & Overdue --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Tugas Terbaru --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                <h2 class="font-semibold text-gray-900 dark:text-white">Tugas Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse ($recentTasks as $task)
                <div class="p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-2 h-2 rounded-full flex-shrink-0
                            {{ $task->status === 'completed' ? 'bg-green-500' :
                               ($task->status === 'in_progress' ? 'bg-blue-500' : 'bg-gray-300') }}">
                        </div>
                        <div class="min-w-0">
                            <a href="{{ route('tasks.show', $task) }}"
                               class="text-sm font-medium text-gray-900 dark:text-white hover:text-indigo-600 truncate block">
                                {{ $task->title }}
                            </a>
                            <p class="text-xs text-gray-500">
                                {{ $task->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $task->priority_color }} flex-shrink-0 ml-2">
                        {{ ucfirst($task->priority) }}
                    </span>
                </div>
                @empty
                <div class="p-8 text-center text-gray-400">
                    <p>Belum ada tugas</p>
                </div>
                @endforelse
            </div>
            <div class="p-4 border-t border-gray-100 dark:border-gray-700">
                <a href="{{ route('tasks.index') }}"
                   class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                    Lihat semua tugas →
                </a>
            </div>
        </div>

        {{-- Aktivitas Terbaru --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                <h2 class="font-semibold text-gray-900 dark:text-white">Aktivitas Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700 max-h-80 overflow-y-auto">
                @forelse ($recentActivities as $log)
                <div class="p-4 flex gap-3">
                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-xs text-indigo-700 font-bold">
                            {{ substr($log->user->name, 0, 1) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-800 dark:text-gray-200">
                            {{ $log->description }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $log->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-gray-400">
                    <p>Belum ada aktivitas</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
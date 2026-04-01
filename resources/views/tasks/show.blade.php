@extends('layouts.app')
@section('title', $task->title)

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('tasks.index') }}"
               class="p-2 rounded-lg text-gray-400 hover:text-gray-600 
                      hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Detail Tugas</h1>
        </div>

        {{-- Aksi --}}
        <div class="flex items-center gap-2">
            @if($task->status !== 'completed')
            <form method="POST" action="{{ route('tasks.complete', $task) }}">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium
                               text-green-700 bg-green-50 hover:bg-green-100 border border-green-200 
                               rounded-lg transition-colors">
                    ✓ Selesai
                </button>
            </form>
            @endif
            <a href="{{ route('tasks.edit', $task) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium
                      text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 
                      rounded-lg transition-colors">
                ✏ Edit
            </a>
        </div>
    </div>

    {{-- Card Detail --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">

        {{-- Status Bar di atas --}}
        <div class="h-1.5 w-full
            {{ $task->status === 'completed' ? 'bg-green-500' :
               ($task->status === 'in_progress' ? 'bg-blue-500' :
               ($task->status === 'cancelled' ? 'bg-red-500' : 'bg-gray-300')) }}">
        </div>

        <div class="p-6 space-y-5">

            {{-- Judul & Badge --}}
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-xs px-2 py-1 rounded-full font-medium {{ $task->priority_color }}">
                        {{ ucfirst($task->priority) }}
                    </span>
                    <span class="text-xs px-2 py-1 rounded-full font-medium {{ $task->status_color }}">
                        {{ match($task->status) {
                            'pending'     => 'Tertunda',
                            'in_progress' => 'Sedang Berjalan',
                            'completed'   => 'Selesai',
                            'cancelled'   => 'Dibatalkan',
                            default       => $task->status
                        } }}
                    </span>
                    @if($task->is_overdue)
                    <span class="text-xs px-2 py-1 rounded-full font-medium bg-red-100 text-red-700">
                        ⚠ Terlambat
                    </span>
                    @endif
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white
                           {{ $task->status === 'completed' ? 'line-through text-gray-400' : '' }}">
                    {{ $task->title }}
                </h2>
            </div>

            {{-- Deskripsi --}}
            @if($task->description)
            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line">
                    {{ $task->description }}
                </p>
            </div>
            @endif

            {{-- Info Grid --}}
            <div class="grid grid-cols-2 gap-4 pt-2 border-t border-gray-100 dark:border-gray-700">

                <div>
                    <p class="text-xs text-gray-400 mb-1">Kategori</p>
                    @if($task->category)
                    <span class="inline-flex items-center gap-1.5 text-sm font-medium"
                          style="color: {{ $task->category->color }}">
                        <span class="w-2 h-2 rounded-full" 
                              style="background-color: {{ $task->category->color }}"></span>
                        {{ $task->category->name }}
                    </span>
                    @else
                    <p class="text-sm text-gray-500">Tidak ada</p>
                    @endif
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Deadline</p>
                    <p class="text-sm font-medium {{ $task->is_overdue ? 'text-red-500' : 'text-gray-900 dark:text-white' }}">
                        {{ $task->due_date ? $task->due_date->format('d M Y') : 'Tidak ada' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Dibuat</p>
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        {{ $task->created_at->format('d M Y, H:i') }}
                    </p>
                </div>

                @if($task->completed_at)
                <div>
                    <p class="text-xs text-gray-400 mb-1">Diselesaikan</p>
                    <p class="text-sm text-green-600 font-medium">
                        {{ $task->completed_at->format('d M Y, H:i') }}
                    </p>
                </div>
                @endif

            </div>

        </div>
    </div>

</div>
@endsection
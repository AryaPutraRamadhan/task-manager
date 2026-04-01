@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Kategori</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola kategori untuk tugasmu</p>
        </div>
        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 
                  text-white px-4 py-2 rounded-lg font-medium text-sm transition-colors">
            + Kategori Baru
        </a>
    </div>

    {{-- Grid Kategori --}}
    @if($categories->isEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 
                dark:border-gray-700 p-16 text-center">
        <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full 
                    flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
            </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
            Belum ada kategori
        </h3>
        <p class="text-gray-500 mb-4">Buat kategori untuk mengelompokkan tugasmu</p>
        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 text-white 
                  px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">
            + Buat Kategori
        </a>
    </div>

    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($categories as $category)
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 
                    dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow">

            {{-- Color Bar --}}
            <div class="h-2" style="background-color: {{ $category->color }}"></div>

            <div class="p-5">
                {{-- Nama & Badge jumlah tugas --}}
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full flex-shrink-0"
                             style="background-color: {{ $category->color }}"></div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">
                            {{ $category->name }}
                        </h3>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full bg-gray-100 
                                 dark:bg-gray-700 text-gray-600 dark:text-gray-400 flex-shrink-0">
                        {{ $category->tasks_count }} tugas
                    </span>
                </div>

                {{-- Deskripsi --}}
                @if($category->description)
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 line-clamp-2">
                    {{ $category->description }}
                </p>
                @else
                <p class="text-sm text-gray-400 italic mb-4">Tidak ada deskripsi</p>
                @endif

                {{-- Aksi --}}
                <div class="flex items-center justify-between pt-3 
                            border-t border-gray-100 dark:border-gray-700">
                    <span class="text-xs font-mono text-gray-400">{{ $category->color }}</span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('categories.edit', $category) }}"
                           class="text-xs text-indigo-600 hover:text-indigo-800 font-medium
                                  px-2 py-1 rounded hover:bg-indigo-50 dark:hover:bg-indigo-900/20 
                                  transition-colors">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}"
                              onsubmit="return confirm('Yakin ingin menghapus kategori \'{{ $category->name }}\'?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-xs text-red-500 hover:text-red-700 font-medium
                                           px-2 py-1 rounded hover:bg-red-50 dark:hover:bg-red-900/20 
                                           transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($categories->hasPages())
    <div class="mt-4">
        {{ $categories->links() }}
    </div>
    @endif
    @endif

</div>
@endsection
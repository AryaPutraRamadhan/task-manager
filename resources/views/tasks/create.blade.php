@extends('layouts.app')
@section('title', 'Buat Tugas Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('tasks.index') }}"
           class="p-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 
                  dark:hover:bg-gray-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Buat Tugas Baru</h1>
            <p class="text-sm text-gray-500 mt-0.5">Isi form di bawah untuk menambah tugas</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('tasks.store') }}" class="space-y-5">
            @csrf

            {{-- Judul --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    Judul Tugas <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}"
                       placeholder="Contoh: Buat laporan bulanan"
                       class="w-full px-3 py-2 text-sm border rounded-lg transition-colors
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                              dark:bg-gray-700 dark:border-gray-600 dark:text-white
                              {{ $errors->has('title') 
                                  ? 'border-red-400 bg-red-50 dark:bg-red-900/20' 
                                  : 'border-gray-300 dark:border-gray-600' }}">
                @error('title')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    Deskripsi
                </label>
                <textarea name="description" rows="4"
                          placeholder="Tambahkan detail atau catatan untuk tugas ini..."
                          class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg
                                 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                 dark:bg-gray-700 dark:border-gray-600 dark:text-white resize-none">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori & Prioritas (2 kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        Kategori
                    </label>
                    <select name="category_id"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg
                                   focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 
                                   dark:border-gray-600 dark:text-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Prioritas --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        Prioritas <span class="text-red-500">*</span>
                    </label>
                    <select name="priority"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg
                                   focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 
                                   dark:border-gray-600 dark:text-white">
                        @foreach(['low' => '🟢 Rendah', 'medium' => '🟡 Sedang', 'high' => '🟠 Tinggi', 'urgent' => '🔴 Mendesak'] as $val => $label)
                        <option value="{{ $val }}" {{ old('priority', 'medium') === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                    @error('priority')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Status & Deadline (2 kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg
                                   focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 
                                   dark:border-gray-600 dark:text-white">
                        @foreach(['pending' => '⏳ Tertunda', 'in_progress' => '🔄 Sedang Berjalan', 'completed' => '✅ Selesai', 'cancelled' => '❌ Dibatalkan'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', 'pending') === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deadline --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        Deadline
                    </label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}"
                           min="{{ date('Y-m-d') }}"
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg
                                  focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 
                                  dark:border-gray-600 dark:text-white">
                    @error('due_date')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100 dark:border-gray-700">
                <a href="{{ route('tasks.index') }}"
                   class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900
                          border border-gray-300 dark:border-gray-600 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm 
                               font-medium rounded-lg transition-colors">
                    Simpan Tugas
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('content')
<div class="max-w-lg mx-auto space-y-5">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('categories.index') }}"
           class="p-2 rounded-lg text-gray-400 hover:text-gray-600 
                  hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Kategori</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $category->name }}</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                       class="w-full px-3 py-2 text-sm border rounded-lg transition-colors
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                              dark:bg-gray-700 dark:border-gray-600 dark:text-white
                              {{ $errors->has('name') 
                                  ? 'border-red-400 bg-red-50 dark:bg-red-900/20' 
                                  : 'border-gray-300' }}">
                @error('name')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Warna --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    Warna <span class="text-red-500">*</span>
                </label>
                <div class="flex flex-wrap gap-2 mb-3">
                    @foreach(['#6366F1', '#EC4899', '#10B981', '#F59E0B', '#3B82F6', '#EF4444', '#8B5CF6', '#14B8A6'] as $color)
                    <button type="button"
                            onclick="document.getElementById('colorInput').value='{{ $color }}';
                                     document.getElementById('colorPreview').style.backgroundColor='{{ $color }}'"
                            class="w-8 h-8 rounded-full border-2 shadow-sm hover:scale-110 transition-transform
                                   {{ old('color', $category->color) === $color ? 'border-gray-800' : 'border-white' }}"
                            style="background-color: {{ $color }}">
                    </button>
                    @endforeach
                    <input type="color" id="colorPicker"
                           value="{{ old('color', $category->color) }}"
                           onchange="document.getElementById('colorInput').value=this.value;
                                     document.getElementById('colorPreview').style.backgroundColor=this.value"
                           class="w-8 h-8 rounded-full cursor-pointer border-2 border-gray-300">
                </div>

                <div class="flex items-center gap-2">
                    <input type="text" name="color" id="colorInput"
                           value="{{ old('color', $category->color) }}"
                           class="w-32 px-3 py-2 text-sm border border-gray-300 rounded-lg
                                  focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 
                                  dark:border-gray-600 dark:text-white font-mono">
                    <div id="colorPreview" class="w-8 h-8 rounded-full border border-gray-200"
                         style="background-color: {{ old('color', $category->color) }}"></div>
                    <span class="text-xs text-gray-400">Preview warna</span>
                </div>
                @error('color')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    Deskripsi
                </label>
                <textarea name="description" rows="3"
                          class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg
                                 focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 
                                 dark:border-gray-600 dark:text-white resize-none">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-between pt-2 
                        border-t border-gray-100 dark:border-gray-700">
                {{-- Hapus --}}
                <form method="POST" action="{{ route('categories.destroy', $category) }}"
                      onsubmit="return confirm('Yakin ingin menghapus kategori \'{{ $category->name }}\'?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 text-sm text-red-600 hover:text-red-800
                                   hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                        Hapus Kategori
                    </button>
                </form>

                <div class="flex gap-3">
                    <a href="{{ route('categories.index') }}"
                       class="px-4 py-2 text-sm text-gray-600 border border-gray-300 
                              dark:border-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white 
                                   text-sm font-medium rounded-lg transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

<script>
    document.getElementById('colorInput').addEventListener('input', function() {
        document.getElementById('colorPreview').style.backgroundColor = this.value;
        document.getElementById('colorPicker').value = this.value;
    });
</script>

@endsection

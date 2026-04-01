<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('tasks')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'min:2', 'max:100', 'unique:categories,name'],
            'color'       => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required'   => 'Nama kategori wajib diisi.',
            'name.unique'     => 'Nama kategori sudah ada.',
            'name.min'        => 'Nama kategori minimal 2 karakter.',
            'color.required'  => 'Warna wajib dipilih.',
            'color.regex'     => 'Format warna tidak valid.',
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori \"{$validated['name']}\" berhasil dibuat! 🎉");
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'min:2', 'max:100', 'unique:categories,name,' . $category->id],
            'color'       => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Nama kategori sudah ada.',
            'color.regex'   => 'Format warna tidak valid.',
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil diperbarui!");
    }

    public function destroy(Category $category)
    {
        // Cek apakah kategori masih dipakai task
        if ($category->tasks()->count() > 0) {
            return back()->with('error', "Kategori \"{$category->name}\" tidak bisa dihapus karena masih dipakai oleh {$category->tasks()->count()} tugas.");
        }

        $name = $category->name;
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }
}

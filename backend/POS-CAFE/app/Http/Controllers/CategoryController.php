<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Menampilkan halaman daftar kategori.
     */
   public function index()
{
    // Gunakan withCount untuk menambahkan kolom 'menus_count' secara otomatis
    $categories = Category::withCount('menus')->latest()->paginate(10); // <-- INI YANG BARU
    return view('categories.index', compact('categories'));
}
    /**
     * Menyimpan kategori baru dari modal.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:categories,name|max:255',
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    /**
     * Mengupdate kategori dari modal.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            // Pastikan nama unik, kecuali untuk dirinya sendiri
            'name' => 'required|string|unique:categories,name,' . $category->id . '|max:255',
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil dihapus.');
    }
}
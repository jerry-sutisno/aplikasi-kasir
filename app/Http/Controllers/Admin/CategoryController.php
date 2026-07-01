<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:255',
        ]);

        Category::create($request->all());
        
        // PERBAIKAN: Tambahkan prefix 'admin.'
        return redirect()->route('admin.category.index')->with('success', 'Kategori berhasil ditambah');
    }

    public function edit(Category $category) 
    {
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name,'.$category->id,
        ]);

        $category->update($request->all());
        
        // PERBAIKAN: Tambahkan prefix 'admin.'
        return redirect()->route('admin.category.index')->with('success', 'Kategori diperbarui');
    }

    public function destroy(Category $category)
    {
        // Bagian ini sudah bagus untuk mencegah error integrity database
        if($category->products()->count() > 0) {
            return back()->with('error', 'Gagal! Kategori ini masih punya produk.');
        }

        $category->delete();
        return back()->with('success', 'Kategori dihapus!');
    }
}
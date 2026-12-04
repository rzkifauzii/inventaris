<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('crud.index', $this->meta() + ['rows' => Category::latest('id')->paginate(10)]);
    }

    public function create()
    {
        return view('crud.form', $this->meta() + ['row' => new Category]);
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('crud.form', $this->meta() + ['row' => $category]);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->items()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh barang.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category)],
            'description' => 'nullable|string|max:255',
        ]);
    }

    private function meta(): array
    {
        return ['title' => 'Kategori', 'route' => 'categories', 'fields' => ['name' => ['Nama', 'text'], 'description' => ['Deskripsi', 'text']]];
    }
}

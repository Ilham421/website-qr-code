<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories and the creation form.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('links')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        $slug = Str::slug($validated['name']);

        if ($slug === '' || Category::where('slug', $slug)->exists()) {
            return back()
                ->withInput()
                ->with('error', 'Slug kategori tidak valid atau sudah digunakan.');
        }

        try {
            Category::create([
                'name' => $validated['name'],
                'slug' => $slug,
            ]);

            return redirect()
                ->route('categories.index')
                ->with('success', "Kategori \"{$validated['name']}\" berhasil ditambahkan!");
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan kategori.');
        }
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $slug = Str::slug($validated['name']);

        if ($slug === '' || Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            return back()->with('error', 'Slug kategori tidak valid atau bentrok dengan kategori lain.');
        }

        try {
            $category->update([
                'name' => $validated['name'],
                'slug' => $slug,
            ]);

            return redirect()
                ->route('categories.index')
                ->with('success', "Kategori berhasil diperbarui menjadi \"{$validated['name']}\".");
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Gagal memperbarui kategori.');
        }
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        try {
            $name = $category->name;
            $category->delete();

            return redirect()
                ->route('categories.index')
                ->with('success', "Kategori \"{$name}\" beserta seluruh link di dalamnya berhasil dihapus.");
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Gagal menghapus kategori.');
        }
    }
}

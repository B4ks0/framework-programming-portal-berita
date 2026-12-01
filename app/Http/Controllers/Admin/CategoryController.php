<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    /**
     * Daftar kategori.
     */
    public function index()
    {
        // withCount('posts') menambahkan kolom posts_count (jumlah berita per kategori)
        $categories = Category::withCount('posts')->latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Form tambah kategori.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Simpan kategori baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:255',
        ]);

        // Slug dibuat otomatis dari nama. "Gaya Hidup" -> "gaya-hidup"
        $validated['slug'] = $this->validatedSlug($validated['name']);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Form edit kategori.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Simpan perubahan kategori.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            // abaikan nama milik kategori ini sendiri saat cek unique
            'name' => 'required|string|max:100|unique:categories,name,'.$category->id,
            'description' => 'nullable|string|max:255',
        ]);

        $validated['slug'] = $this->validatedSlug($validated['name'], $category->id);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori.
     */
    public function destroy(Category $category)
    {
        // Kategori yang masih dipakai berita tidak boleh dihapus
        if ($category->posts()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki berita.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function validatedSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);

        if ($slug === '' || Category::where('slug', $slug)->whereKeyNot($ignoreId ?? 0)->exists()) {
            throw ValidationException::withMessages([
                'name' => 'Gunakan nama kategori yang menghasilkan alamat URL unik dan tidak kosong.',
            ]);
        }

        return $slug;
    }
}

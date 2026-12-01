<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PostController extends Controller
{
    /**
     * Daftar berita.
     */
    public function index()
    {
        // with('category') = eager loading, mengambil data kategori sekaligus (lebih cepat)

        $posts = Post::with('category')->latest()->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Form tambah berita.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Simpan berita baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:posts,title',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:300',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = $this->validatedSlug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');   // checkbox -> true/false
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        // Simpan gambar ke storage/app/public/posts
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        // Simpan lewat relasi: user_id otomatis diisi id admin yang sedang login
        try {
            $request->user()->posts()->create($validated);
        } catch (\Throwable $exception) {
            if (! empty($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }
            throw $exception;
        }

        return redirect()->route('admin.posts.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Form edit berita.
     */
    public function edit(Post $post)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.posts.edit', compact('post', 'categories'));
    }

    /**
     * Simpan perubahan berita.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:posts,title,'.$post->id,
            'category_id' => 'required|exists:categories,id',

            'excerpt' => 'nullable|string|max:300',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = $this->validatedSlug($validated['title'], $post->id);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published');
        // Pertahankan tanggal terbit lama; isi "sekarang" jika baru diterbitkan
        $validated['published_at'] = $validated['is_published'] ? ($post->published_at ?? now()) : null;

        $previousImage = $post->image;
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        try {
            $post->update($validated);
        } catch (\Throwable $exception) {
            if (! empty($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }
            throw $exception;
        }

        if (! empty($validated['image']) && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('admin.posts.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Hapus berita beserta gambarnya.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        return redirect()->route('admin.posts.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function validatedSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);

        if ($slug === '' || Post::where('slug', $slug)->whereKeyNot($ignoreId ?? 0)->exists()) {
            throw ValidationException::withMessages([
                'title' => 'Gunakan judul berita yang menghasilkan alamat URL unik dan tidak kosong.',
            ]);
        }

        return $slug;
    }
}

@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>

            <h2 class="text-2xl font-extrabold">Kategori Berita</h2>
            <p class="text-sm text-base-content/60">Kelompokkan berita agar mudah dicari
pembaca.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-secondary">
            <x-icon name="plus" class="size-5" /> Tambah Kategori
        </a>
    </div>

    {{-- Komponen "card" + "table" FlyonUI --}}
    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Slug</th>
                        <th>Jumlah Berita</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr class="row-hover">
                            <td>
                                <p class="font-semibold">{{ $category->name }}</p>
                                <p class="text-xs text-base-content/60">{{ $category->description
}}</p>
                            </td>
                            <td><code class="rounded bg-base-200 px-2 py-1 text-xs">{{ $category->slug }}</code></td>
                            <td><span class="badge badge-soft badge-secondary">{{ $category->posts_count }} berita</span></td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}"
title="Edit" class="btn btn-circle btn-text btn-sm text-warning">
                                    <x-icon name="pencil" class="size-5" />
                                </a>
                                <x-confirm-delete :action="route('admin.categories.destroy',
$category)" :name="$category->name" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-base-content/60">Belum
ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $categories->links() }}</div>
@endsection

@extends('layouts.admin')

@section('title', 'Berita')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-extrabold">Daftar Berita</h2>
            <p class="text-sm text-base-content/60">Kelola semua berita yang tampil di
website.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-secondary">
            <x-icon name="plus" class="size-5" /> Tulis Berita
        </a>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Berita</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr class="row-hover">
                            <td>
                                <div class="flex items-center gap-4">
                                    @if ($post->image)
                                        <img src="{{ $post->image_url }}" alt="" class="h-12 w-20
shrink-0 rounded-lg object-cover">
                                    @else
                                        <div class="flex h-12 w-20 shrink-0 items-center justify-center rounded-lg bg-base-200 text-base-content/40">
                                            <x-icon name="photo" class="size-6" />
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="line-clamp-2 max-w-xs font-semibold xl:max-w-md">{{ $post->title }}</p>
                                        @if ($post->is_featured)
                                            <span class="badge badge-soft badge-warning badge-sm
mt-1 gap-1">
                                                <x-icon name="star" class="size-3.5" /> Slider
                                            </span>
                                        @endif

                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-soft badge-secondary">{{ $post->category->name }}</span></td>
                            <td>
                                @if ($post->is_published)
                                    <span class="badge badge-soft badge-success">Terbit</span>
                                @else
                                    <span class="badge badge-soft">Draft</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-base-content/60">{{ $post->created_at->format('d M Y') }}</td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.posts.edit', $post) }}" title="Edit"
                        class="btn btn-circle btn-text btn-sm text-warning">
                                    <x-icon name="pencil" class="size-5" />
                                </a>
                                <x-confirm-delete :action="route('admin.posts.destroy', $post)"
:name="$post->title" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-base-content/60">Belum
ada berita. Klik "Tulis Berita" untuk memulai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
@endsection

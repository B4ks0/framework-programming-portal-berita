@extends('layouts.front')

@section('title', 'Kategori ' . $category->name)

@section('content')
    {{-- Judul kategori --}}
    <div class="card mb-8 bg-gradient-to-r from-primary to-orange-500 p-8 text-white shadow-lg">
        <p class="flex items-center gap-2 text-sm font-semibold text-white/80"><x-icon name="tag"
                        class="size-4" /> Kategori</p>
        <h1 class="mt-1 text-3xl font-extrabold">{{ $category->name }}</h1>
        @if ($category->description)
            <p class="mt-2 text-white/90">{{ $category->description }}</p>
        @endif
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <x-news-card :post="$post" />
        @empty
            <div class="card col-span-full items-center p-12 text-center">
                <x-icon name="newspaper" class="size-12 text-base-content/30" />
                <p class="mt-3">Belum ada berita di kategori ini.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $posts->links() }}</div>
@endsection

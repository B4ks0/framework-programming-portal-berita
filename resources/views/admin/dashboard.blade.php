@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    {{-- Sapaan --}}
    <div class="card bg-gradient-to-r from-secondary to-primary text-white shadow-lg">
        <div class="card-body flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <p class="text-sm text-white/80">Selamat datang kembali,</p>
                <h2 class="mt-1 text-3xl font-extrabold">{{ auth()->user()->name }} 👋</h2>
                <p class="mt-2 text-white/90">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <a href="{{ route('admin.posts.create') }}" class="btn bg-white text-secondary
hover:bg-white/90 self-start border-0 md:self-auto">
                <x-icon name="plus" class="size-5" /> Tulis Berita
            </a>
        </div>
    </div>

    {{-- Kartu statistik --}}
    @php
        $cards = [
            ['Total Berita', $stats['posts'], 'newspaper', 'bg-secondary/10 text-secondary'],
            ['Sudah Terbit', $stats['published'], 'check-circle', 'bg-success/15 text-success'],
            ['Tampil di Slider', $stats['featured'], 'star', 'bg-accent/20 text-amber-600'],
            ['Kategori', $stats['categories'], 'tag', 'bg-primary/10 text-primary'],
        ];
    @endphp
    <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as [$label, $value, $icon, $color])
            <div class="card">
                <div class="card-body flex-row items-center gap-4">
                    <div class="flex size-12 items-center justify-center rounded-xl {{ $color
}}">
                        <x-icon :name="$icon" class="size-6" />
                    </div>
                    <div>
                        <p class="text-sm text-base-content/60">{{ $label }}</p>
                        <p class="text-2xl font-extrabold">{{ $value }}</p>

                   </div>
               </div>
           </div>
       @endforeach
   </div>

    {{-- Berita terbaru --}}
    <div class="card mt-6">
        <div class="card-header flex items-center justify-between">
            <h3 class="card-title">Berita Terbaru</h3>
            <a href="{{ route('admin.posts.index') }}" class="link link-secondary link-hover
text-sm font-semibold">Lihat semua</a>
        </div>
        <ul class="divide-y divide-base-content/10">
            @forelse ($latestPosts as $post)
                <li class="flex items-center justify-between gap-4 px-6 py-4">
                    <div class="min-w-0">
                        <p class="truncate font-semibold">{{ $post->title }}</p>
                        <p class="text-xs text-base-content/60">{{ $post->category->name }} · {{
$post->created_at->diffForHumans() }}</p>
                    </div>
                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-circle btn-text btn-sm text-warning" title="Edit">
                        <x-icon name="pencil" class="size-5" />
                    </a>
                </li>
            @empty
                <li class="px-6 py-10 text-center text-sm text-base-content/60">Belum ada
berita.</li>
            @endforelse
        </ul>
    </div>
@endsection

@extends('layouts.front')

@section('content')

    {{-- ================= SLIDER + TERKINI ================= --}}
    <section class="grid gap-6 lg:grid-cols-3">

        {{-- SLIDER (Alpine.js) --}}
        <div class="lg:col-span-2">
            @if ($sliderPosts->isNotEmpty())
                <div x-data="{
                        active: 0,
                        total: {{ $sliderPosts->count() }},
                        timer: null,
                        next() { this.active = (this.active + 1) % this.total },
                        prev() { this.active = (this.active - 1 + this.total) % this.total },
                        play() { this.stop(); if (this.total > 1) this.timer = setInterval(() => this.next(), 3000) },
                        stop() { clearInterval(this.timer) },
                     }"
                     x-init="play()" @mouseenter="stop()" @mouseleave="play()"
                     class="relative h-72 overflow-hidden rounded-2xl bg-slate-900 shadow-lg
sm:h-96 lg:h-[460px]">

                    {{-- Slide-slide --}}
                    @foreach ($sliderPosts as $slide)
                        <a href="{{ route('news.show', $slide) }}"
                           x-show="active === {{ $loop->index }}"
                           x-transition:enter="transition duration-700 ease-out"
                           x-transition:enter-start="opacity-0 scale-105"
                           x-transition:enter-end="opacity-100 scale-100"
                           x-transition:leave="transition duration-500 ease-in absolute inset-0"
                           x-transition:leave-start="opacity-100"
                           x-transition:leave-end="opacity-0"
                           @if (! $loop->first) x-cloak @endif
                           class="absolute inset-0 block">
                            @if ($slide->image)
                                <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}"
                        class="h-full w-full object-cover">
                            @else
                                <div class="h-full w-full bg-gradient-to-br from-primary to-secondary"></div>
                            @endif

                            {{-- Lapisan gelap agar teks terbaca --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/30 to-transparent"></div>

                                <div class="absolute inset-x-0 bottom-0 p-6 sm:px-20 sm:pb-10">
                                    <span class="badge badge-accent gap-1 font-bold">
                                        <x-icon name="fire" class="size-4" /> {{ $slide->category->name }}
                                     </span>

                                <h2 class="mt-3 line-clamp-2 text-2xl leading-tight font-extrabold text-white sm:text-3xl">{{ $slide->title }}</h2>
                                <p class="mt-2 hidden line-clamp-2 text-sm text-slate-200
sm:block">{{ $slide->excerpt }}</p>
                                <p class="mt-3 flex items-center gap-1.5 text-xs text-slate-300">
                                    <x-icon name="calendar" class="size-4" /> {{ $slide->published_at?->translatedFormat('d F Y') }}
                                </p>
                            </div>
                        </a>
                    @endforeach

                    {{-- Tombol sebelumnya / berikutnya --}}
                    <button @click="prev()" aria-label="Sebelumnya"
                            class="btn btn-circle absolute top-1/2 left-4 hidden -translate-y-1/2
border-0 bg-white/20 text-white backdrop-blur hover:bg-white/40 sm:inline-flex">
                        <x-icon name="chevron-left" class="size-6" />
                    </button>
                    <button @click="next()" aria-label="Berikutnya"
                            class="btn btn-circle absolute top-1/2 right-4 hidden -translate-y-1/2 border-0 bg-white/20 text-white backdrop-blur hover:bg-white/40 sm:inline-flex">
                        <x-icon name="chevron-right" class="size-6" />
                    </button>

                    {{-- Titik indikator --}}
                    <div class="absolute top-5 right-6 flex gap-2">
                        @foreach ($sliderPosts as $slide)
                            <button @click="active = {{ $loop->index }}" aria-label="Slide {{
$loop->iteration }}"
                                    :class="active === {{ $loop->index }} ? 'w-8 bg-accent' : 'w-2.5 bg-white/60'"
                                    class="h-2.5 rounded-full transition-all duration-300"></button>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="card h-72 items-center justify-center text-base-content/40 lg:h-
[460px]">
                    <x-icon name="photo" class="size-12" />
                    <p class="mt-2 text-sm">Belum ada berita untuk slider. Aktifkan "Tampilkan di
Slider" di dashboard.</p>
                </div>
            @endif
        </div>

        {{-- TERKINI --}}
        <aside class="card">
            <div class="card-body">
            <h2 class="mb-2 flex items-center gap-2 text-lg font-extrabold text-base-content">
                <span class="h-6 w-1.5 rounded-full bg-primary"></span> Terkini
            </h2>
            <ol class="space-y-5">
                @foreach ($trendingPosts as $item)
                    <li class="flex gap-4">
                        <span class="w-7 shrink-0 text-3xl leading-none font-extrabold text-primary/25">{{ $loop->iteration }}</span>
                        <div>
                            <span class="text-xs font-bold text-primary uppercase">{{ $item->category->name }}</span>
                            <a href="{{ route('news.show', $item) }}" class="mt-0.5 line-clamp-2
block leading-snug font-semibold text-base-content hover:text-primary">
                                {{ $item->title }}
                            </a>

                              <p class="mt-1 text-xs text-base-content/50">{{ $item->published_at?->diffForHumans() }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            </div>
        </aside>
    </section>

    {{-- ================= BERITA TERBARU + SIDEBAR ================= --}}
    <section class="mt-12 grid gap-8 lg:grid-cols-4">
        <div class="lg:col-span-3">
            <h2 class="mb-6 flex items-center gap-2 text-2xl font-extrabold">
                <span class="h-7 w-1.5 rounded-full bg-primary"></span> Berita Terbaru
            </h2>

             <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                 @forelse ($latestPosts as $post)
                     <x-news-card :post="$post" />
                 @empty
                     <p class="text-base-content/60">Belum ada berita yang terbit.</p>
                 @endforelse
             </div>

            <div class="mt-8">{{ $latestPosts->links() }}</div>
        </div>

        {{-- Sidebar kategori --}}
        <aside>
            <div class="card bg-gradient-to-br from-secondary to-primary p-6 text-white shadow-lg">
                <h3 class="flex items-center gap-2 text-lg font-extrabold"><x-icon name="tag"
                        class="size-5" /> Kategori</h3>
                <ul class="mt-4 space-y-2">
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('news.category', $category) }}"
                               class="flex items-center justify-between rounded-lg bg-white/10
px-3 py-2 text-sm font-semibold hover:bg-white/20">
                                {{ $category->name }}
                                <span class="badge badge-sm border-0 bg-white text-secondary">{{
$category->posts_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </section>
@endsection

{{-- Kartu berita (komponen "card" FlyonUI). Cara pakai: <x-news-card :post="$post" /> --}}
@props(['post'])

<article class="card group transition hover:-translate-y-1 hover:shadow-xl">
    <figure class="relative aspect-video bg-base-300/20">
        <a href="{{ route('news.show', $post) }}" class="block h-full w-full">
            @if ($post->image)
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}"
                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            @else
                <div class="flex h-full items-center justify-center bg-gradient-to-br from-primary/10 to-secondary/10 text-base-content/30">
                    <x-icon name="photo" class="size-12" />
                </div>
            @endif
        </a>
        <span class="badge badge-primary absolute top-3 left-3 shadow">{{ $post->category->name
}}</span>
    </figure>
    <div class="card-body gap-2">
        <h3 class="card-title line-clamp-2 text-lg leading-snug group-hover:text-primary">
            <a href="{{ route('news.show', $post) }}">{{ $post->title }}</a>
        </h3>
        <p class="line-clamp-2 flex-1 text-sm">{{ $post->excerpt }}</p>
        <p class="mt-2 flex items-center gap-1.5 text-xs text-base-content/50">
            <x-icon name="clock" class="size-4" /> {{ $post->published_at?->diffForHumans() }}
        </p>
    </div>
</article>

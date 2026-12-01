@extends('layouts.front')

@section('title', $post->title)

@section('content')
    <div class="grid gap-8 lg:grid-cols-3">

          {{-- ================= ISI BERITA ================= --}}
          <article class="lg:col-span-2">
              {{-- Breadcrumb --}}
              {{-- Komponen "breadcrumbs" FlyonUI --}}
              <div class="breadcrumbs mb-4 text-sm">
                  <ol>
                      <li><a href="{{ route('home') }}">Beranda</a></li>
                      <li class="breadcrumbs-separator"><x-icon name="chevron-right" class="size-4"
/></li>
                    <li><a href="{{ route('news.category', $post->category) }}">{{ $post->category->name }}</a></li>
                </ol>
            </div>

            <span class="badge badge-soft badge-primary">{{ $post->category->name }}</span>
            <h1 class="mt-4 text-3xl leading-tight font-extrabold text-base-content md:text-4xl">{{ $post->title }}</h1>

            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-base-content/60">
                <span class="flex items-center gap-1.5"><x-icon name="user" class="size-4" /> {{
$post->user->name }}</span>
                <span class="flex items-center gap-1.5"><x-icon name="calendar" class="size-4" />
{{ $post->published_at?->translatedFormat('l, d F Y H:i') }} WIB</span>
                <span class="flex items-center gap-1.5"><x-icon name="clock" class="size-4" /> {{
max(1, ceil(str_word_count($post->body) / 200)) }} menit baca</span>
            </div>

            @if ($post->image)
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="mt-6 aspect-video w-full rounded-2xl object-cover shadow-lg">
            @endif

            @if ($post->excerpt)
                <p class="mt-6 border-l-4 border-primary pl-4 text-lg font-medium text-base-content/70 italic">{{ $post->excerpt }}</p>
            @endif

           {{-- Isi berita: setiap paragraf dipisah baris kosong --}}
           <div class="mt-6 space-y-5 text-lg leading-relaxed text-base-content/90">
               @foreach (preg_split('/\R\s*\R/', $post->body) as $paragraph)
                   <p>{{ $paragraph }}</p>
               @endforeach
           </div>

           {{-- Berita terkait --}}
           @if ($relatedPosts->isNotEmpty())
               <div class="divider my-10"></div>
               <div>
                   <h2 class="mb-6 flex items-center gap-2 text-xl font-extrabold">
                       <span class="h-6 w-1.5 rounded-full bg-primary"></span> Berita Terkait
                   </h2>
                   <div class="grid gap-6 sm:grid-cols-3">
                       @foreach ($relatedPosts as $related)
                           <x-news-card :post="$related" />
                       @endforeach
                   </div>
               </div>
           @endif
       </article>

        {{-- ================= SIDEBAR ================= --}}
        <aside class="space-y-6">
            <div class="card sticky top-36">
                <div class="card-body">
                <h3 class="mb-4 flex items-center gap-2 text-lg font-extrabold">
                    <span class="h-6 w-1.5 rounded-full bg-primary"></span> Berita Lainnya
                </h3>
                <ul class="divide-y divide-base-content/10">
                    @foreach ($latestPosts as $item)
                        <li class="flex gap-3 py-3">
                            @if ($item->image)
                                <img src="{{ $item->image_url }}" alt="" class="h-16 w-20 shrink-0 rounded-lg object-cover">
                            @endif
                            <a href="{{ route('news.show', $item) }}" class="line-clamp-3 text-sm
leading-snug font-semibold text-base-content hover:text-primary">{{ $item->title }}</a>
                        </li>
                    @endforeach
                </ul>
                </div>
            </div>
        </aside>

    </div>
@endsection

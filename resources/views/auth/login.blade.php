<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800"
                                rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="min-h-screen bg-gradient-to-br from-secondary via-secondary to-primary font-sans
antialiased">

   <div class="flex min-h-screen items-center justify-center px-4 py-12">
       <div class="w-full max-w-md">

            {{-- Logo & judul --}}
            <div class="mb-8 text-center text-white">
                <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/30">
                    <x-icon name="newspaper" class="size-8" />
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight">Portal Berita</h1>
                <p class="mt-1 text-sm text-white/80">Masuk ke panel admin</p>
            </div>

           {{-- Kartu form login (komponen "card" FlyonUI) --}}
           <div class="card shadow-2xl">
               <div class="card-body gap-5 p-8">

                   {{-- Pesan error dari Fortify (komponen "alert" FlyonUI) --}}
                   @if ($errors->any())
                       <div class="alert alert-soft alert-error flex items-start gap-3 text-sm"
                                role="alert">
                           <x-icon name="warning" class="size-5 shrink-0" />
                           <span>{{ $errors->first() }}</span>
                       </div>
                   @endif

                   <form method="POST" action="{{ route('login') }}" class="space-y-5">
                       @csrf

                        {{-- Email: "input" FlyonUI sebagai pembungkus ikon + input --}}
                        <div>
                            <label for="email" class="label-text font-semibold">Email</label>
                            <div class="input items-center gap-2">
                                <x-icon name="envelope" class="my-auto size-5 shrink-0 text-base-content/50" />
                                <input id="email" type="email" name="email" autocomplete="username" value="{{ old('email') }}" required autofocus
                                       class="grow" placeholder="admin@blog.test">
                            </div>
                        </div>

                        {{-- Password dengan tombol lihat/sembunyikan (Alpine.js) --}}
                        <div x-data="{ show: false }">
                            <label for="password" class="label-text font-semibold">Password</label>
                            <div class="input items-center gap-2">
                                <x-icon name="lock" class="my-auto size-5 shrink-0 text-base-content/50" />
                                <input id="password" name="password" autocomplete="current-password" required class="grow"
                                       :type="show ? 'text' : 'password'" type="password"
                                placeholder="••••••••">
                                <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Lihat password'" class="my-auto text-base-content/50 hover:text-primary">
                                    <x-icon name="eye" class="size-5" x-show="!show" />
                                    <x-icon name="eye-slash" class="size-5" x-show="show" x-cloak
                                />
                                </button>
                            </div>
                        </div>

                            {{-- Ingat saya (komponen "checkbox" FlyonUI) --}}
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="remember" class="checkbox checkbox-primary checkbox-sm">
                                <span class="label-text">Ingat saya</span>
                            </label>

                            <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk</button>
                      </form>
                  </div>
              </div>

            <p class="mt-6 text-center text-sm text-white/80">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1 hover:text-white">
                    <x-icon name="arrow-left" class="size-4" /> Kembali ke website
                </a>
            </p>
        </div>
    </div>

</body>
</html>

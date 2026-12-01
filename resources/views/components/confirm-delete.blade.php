{{--
    Tombol hapus + jendela konfirmasi (modal) dengan Alpine.js
    Cara pakai: <x-confirm-delete :action="route('admin.posts.destroy', $post)" :name="$post->title" />
--}}
@props(['action', 'name' => 'data ini'])

<div x-data="{ open: false }" class="inline">
    <button type="button" @click="open = true" title="Hapus" class="btn btn-circle btn-text btn-sm text-error">
        <x-icon name="trash" class="size-5" />
    </button>

    {{-- Modal (dibuat dari komponen "card" FlyonUI) --}}
    <div x-show="open" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div @click.outside="open = false" x-show="open" x-transition class="card w-full max-w-sm
text-left shadow-2xl">
            <div class="card-body items-center text-center">
                <div class="flex size-12 items-center justify-center rounded-full bg-error/15
text-error">
                    <x-icon name="warning" class="size-6" />
                </div>
                <h3 class="card-title mt-2">Hapus data?</h3>
                <p class="text-sm text-base-content/70">
                    <span class="font-semibold">"{{ $name }}"</span> akan dihapus permanen.
                </p>
                <div class="card-actions mt-4 w-full">
                    <button type="button" @click="open = false" class="btn btn-outline btn-secondary flex-1">Batal</button>
                    <form method="POST" action="{{ $action }}" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-error btn-block">Ya, hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

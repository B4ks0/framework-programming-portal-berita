{{-- Form yang dipakai bersama oleh halaman create & edit --}}
<div class="grid gap-6 lg:grid-cols-3">

    {{-- Kolom kiri: isi berita --}}
    <div class="card lg:col-span-2">
        <div class="card-body space-y-4">
            <div>
                <label for="title" class="label-text font-semibold">Judul Berita</label>
                <input id="title" type="text" name="title" value="{{ old('title', $post->title ??
'') }}"
                       class="input input-lg @error('title') is-invalid @enderror"
placeholder="Tulis judul yang menarik">
                @error('title') <span class="helper-text text-error">{{ $message }}</span>
@enderror
            </div>

            <div>
                <label for="excerpt" class="label-text font-semibold">
                    Ringkasan <span class="font-normal text-base-content/50">(opsional, maks. 300
karakter)</span>
                </label>
                <textarea id="excerpt" name="excerpt" rows="2" class="textarea @error('excerpt')
is-invalid @enderror">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                @error('excerpt') <span class="helper-text text-error">{{ $message }}</span>
@enderror
            </div>

            <div>
                <label for="body" class="label-text font-semibold">Isi Berita</label>
                <textarea id="body" name="body" rows="12" class="textarea leading-relaxed
@error('body') is-invalid @enderror">{{ old('body', $post->body ?? '') }}</textarea>
                <span class="helper-text">Pisahkan paragraf dengan satu baris kosong.</span>
                @error('body') <span class="helper-text text-error">{{ $message }}</span>
@enderror
            </div>
        </div>
    </div>

    {{-- Kolom kanan: pengaturan --}}
    <div class="space-y-6">
        <div class="card">
            <div class="card-body space-y-5">
                <div>
                    <label for="category_id" class="label-text font-semibold">Kategori</label>
                    <select id="category_id" name="category_id" class="select
@error('category_id') is-invalid @enderror">
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id',
$post->category_id ?? '') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="helper-text text-error">{{ $message
}}</span> @enderror
                </div>

                {{-- Komponen "switch" FlyonUI --}}
                <label class="flex cursor-pointer items-center justify-between gap-3">
                    <span>
                        <span class="block text-sm font-semibold">Terbitkan</span>
                        <span class="block text-xs text-base-content/60">Matikan untuk menyimpan
sebagai draft</span>
                    </span>
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" class="switch switch-success"
                           @checked(old('is_published', $post->is_published ?? true))>
                </label>

               <label class="flex cursor-pointer items-center justify-between gap-3">
                   <span>
                       <span class="block text-sm font-semibold">Tampilkan di Slider</span>
                       <span class="block text-xs text-base-content/60">Berita utama di halaman
depan</span>
                   </span>
                   <input type="hidden" name="is_featured" value="0">
                   <input type="checkbox" name="is_featured" value="1" class="switch switch-warning"
                          @checked(old('is_featured', $post->is_featured ?? false))>
               </label>
           </div>
       </div>

       {{-- Upload gambar dengan pratinjau (Alpine.js) --}}
       <div x-data="{ preview: @js($post?->image_url ?? null) }" class="card">
           <div class="card-body">
               <p class="label-text font-semibold">Gambar Utama</p>

                <label class="flex aspect-video cursor-pointer flex-col items-center justify-center overflow-hidden rounded-box border-2 border-dashed border-base-content/20 bg-base-200
text-base-content/40 hover:border-secondary hover:text-secondary">
                    <template x-if="preview">

                           <img :src="preview" class="h-full w-full object-cover">
                       </template>
                       <template x-if="!preview">
                           <span class="flex flex-col items-center gap-2 text-sm">
                               <x-icon name="photo" class="size-10" />
                               Klik untuk memilih gambar
                           </span>
                       </template>
                       <input type="file" name="image" accept="image/*" class="hidden"
                              @change="preview = URL.createObjectURL($event.target.files[0])">
                   </label>
                   <span class="helper-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
                   @error('image') <span class="helper-text text-error">{{ $message }}</span>
@enderror
             </div>
         </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-secondary flex-1">
                <x-icon name="check-circle" class="size-5" /> Simpan
            </button>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-text">Batal</a>
        </div>
    </div>
</div>

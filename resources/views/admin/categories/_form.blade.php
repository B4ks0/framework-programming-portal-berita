{{-- Form yang dipakai bersama oleh halaman create & edit --}}
<div class="space-y-5">
    <div>
        <label for="name" class="label-text font-semibold">Nama Kategori</label>
        <input id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}"
               class="input @error('name') is-invalid @enderror" placeholder="Contoh: Teknologi">
        @error('name')
            <span class="helper-text text-error">{{ $message }}</span>
        @enderror

    </div>

    <div>
        <label for="description" class="label-text font-semibold">
            Deskripsi <span class="font-normal text-base-content/50">(opsional)</span>
        </label>
        <textarea id="description" name="description" rows="3" class="textarea
@error('description') is-invalid @enderror"
                  placeholder="Keterangan singkat kategori">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <span class="helper-text text-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="card-actions mt-8 border-t border-base-content/10 pt-6">
    <button type="submit" class="btn btn-secondary">
        <x-icon name="check-circle" class="size-5" /> Simpan
    </button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-text">Batal</a>
</div>

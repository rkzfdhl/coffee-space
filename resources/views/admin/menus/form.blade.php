@php
$editing = isset($menu);
@endphp
<div class="space-y-5">
    <div>
        <label class="mb-2 block">Nama Menu</label>
        <input type="text" name="name"
            value="{{ old('name', $menu->name ?? '') }}"
            class="w-full rounded-lg border p-3"
            required>
        @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block">Deskripsi</label>
        <textarea name="description"
            class="w-full rounded-lg border p-3"
            rows="3">{{ old('description', $menu->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="mb-2 block">Harga</label>
        <input type="number" name="price" min="0" step="0.01"
            value="{{ old('price', $menu->price ?? '') }}"
            class="w-full rounded-lg border p-3"
            required>
        @error('price')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block">Kategori</label>
        <select name="category" class="w-full rounded-lg border p-3" required>
            @foreach (['Coffee', 'Non-Coffee'] as $category)
            <option value="{{ $category }}"
                @selected(old('category', $menu->category ?? '') === $category)>
                {{ $category }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="mb-2 block">Path Gambar</label>
        <input type="text" name="image"
            value="{{ old('image', $menu->image ?? '') }}"
            placeholder="images/americano.jpg"
            class="w-full rounded-lg border p-3">
        <p class="mt-1 text-sm text-gray-500">
            Isi dengan path gambar di folder public.
        </p>
    </div>

    <label class="flex items-center gap-3">
        <input type="checkbox" name="is_available" value="1"
            @checked(old('is_available', $menu->is_available ?? true))>
        Menu tersedia
    </label>

    <div class="flex gap-3">
        <button type="submit"
            class="rounded-lg bg-[#D4621A] px-5 py-3 text-white">
            {{ $editing ? 'Simpan Perubahan' : 'Tambah Menu' }}
        </button>

        <a href="{{ route('admin.menus.index') }}"
            class="rounded-lg border px-5 py-3">
            Batal
        </a>
    </div>
</div>
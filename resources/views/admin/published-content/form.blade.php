<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold">{{ $entry->exists ? 'Sunting' : 'Tambah' }} {{ $label }}</h1>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $entry->exists ? route("admin.$section.update", $entry) : route("admin.$section.store") }}"
              class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
            @csrf
            @if ($entry->exists)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block font-medium">{{ $hasPhoto ? 'Nama pekerjaan' : 'Nama pelanggan' }}</label>
                <input id="name" name="name" value="{{ old('name', $entry->name) }}" required maxlength="150"
                       class="mt-2 w-full rounded-md border-gray-300">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <label for="{{ $textField }}" class="block font-medium">{{ $hasPhoto ? 'Keterangan pekerjaan' : 'Pesan pelanggan' }}</label>
                <textarea id="{{ $textField }}" name="{{ $textField }}" rows="5" required maxlength="10000"
                          class="mt-2 w-full rounded-md border-gray-300">{{ old($textField, $entry->{$textField}) }}</textarea>
                <x-input-error :messages="$errors->get($textField)" class="mt-2" />
            </div>

            @if ($hasRating)
                <x-testimonial-rating-input :rating="$entry->rating" />
            @endif

            @if ($hasPhoto)
                <div>
                    <label for="image" class="block font-medium">Foto pekerjaan</label>
                    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp"
                           aria-describedby="photo-help" @required(! $entry->image_path) class="mt-2 block w-full">
                    <p id="photo-help" class="mt-2 text-sm text-gray-600">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    @if ($entry->image_path)
                        <img src="{{ asset('storage/' . $entry->image_path) }}" alt="{{ $entry->name }}"
                             width="120" height="90" class="mt-3 aspect-[4/3] w-32 rounded-md object-cover">
                    @endif
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>
            @endif

            <input type="hidden" name="is_published" value="0">
            <label class="flex min-h-11 items-center gap-3">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $entry->is_published))>
                Publikasikan di situs
            </label>
            <x-input-error :messages="$errors->get('is_published')" />

            <div class="flex flex-wrap items-center gap-4">
                <button type="submit" class="min-h-11 rounded-md bg-blue-800 px-4 text-white hover:bg-blue-900">Simpan</button>
                <a href="{{ route("admin.$section.index") }}" class="inline-flex min-h-11 items-center text-blue-800 underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>

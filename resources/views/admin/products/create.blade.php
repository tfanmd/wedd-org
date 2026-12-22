<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">
            {{ $product->exists ? 'Sunting' : 'Tambah' }} {{ $product->type === 'package' ? 'Paket' : 'Barang' }}
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            @if (! $product->exists && $product->type === 'item' && $categories->isEmpty())
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p>Buat kategori terlebih dahulu sebelum menambahkan barang.</p>

                    <a href="{{ route('admin.categories.create') }}"
                       class="mt-4 inline-block py-2 text-blue-700 underline">
                        Tambah Kategori
                    </a>
                </div>
            @else
                <form method="POST"
                      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
                      enctype="multipart/form-data"
                      class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                    @csrf
                    @if ($product->exists)
                        @method('PUT')
                    @endif
                    <input type="hidden" name="type" value="{{ $product->type }}">

                    @if ($product->type === 'item')

                    <div>
                        <label for="category_id" class="block text-sm font-medium">
                            Kategori
                        </label>

                        <select id="category_id"
                                name="category_id"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">Pilih kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                        @selected(old('category_id', $product->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    @else
                        <p>Kategori Paket Event · Minimum 1 paket</p>
                        <fieldset class="space-y-3">
                            <legend class="font-semibold">Isi paket</legend>
                            <p id="quantity-help" class="text-sm text-gray-600">Isi jumlah per paket. Kosongkan barang yang tidak disertakan.</p>
                            @forelse ($items as $item)
                                <label class="block break-words">
                                    {{ $item->name }}{{ $item->is_active ? '' : ' (tersembunyi)' }}
                                    <input type="number" name="quantities[{{ $item->id }}]" min="1" step="1"
                                           aria-describedby="quantity-help"
                                           value="{{ old('quantities.' . $item->id, $product->items->find($item->id)?->pivot->quantity) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300">
                                    @error('quantities.' . $item->id)
                                        <span class="block text-sm text-red-700">{{ $message }}</span>
                                    @enderror
                                </label>
                            @empty
                                <a class="inline-flex min-h-11 items-center text-blue-800 underline" href="{{ route('admin.products.create') }}">Tambah barang penyusun</a>
                            @endforelse
                            @error('quantities')
                                <p class="text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </fieldset>
                    @endif

                    @php
                        $fields = [
                            'name' => [
                                'label' => 'Nama produk',
                                'type' => 'text',
                            ],
                            'daily_price' => [
                                'label' => $product->type === 'package' ? 'Tarif per paket per hari (Rp)' : 'Tarif per unit per hari (Rp)',
                                'type' => 'number',
                                'min' => 1,
                            ],
                            'minimum_quantity' => [
                                'label' => 'Minimum sewa (unit)',
                                'type' => 'number',
                                'min' => 1,
                                'default' => 1,
                            ],
                            'sort_order' => [
                                'label' => 'Urutan tampil',
                                'type' => 'number',
                                'min' => 0,
                                'default' => 0,
                            ],
                        ];
                    @endphp

                    @foreach ($fields as $field => $settings)
                        @continue($field === 'minimum_quantity' && $product->type === 'package')
                        <div>
                            <label for="{{ $field }}" class="block text-sm font-medium">
                                {{ $settings['label'] }}
                            </label>

                            <input id="{{ $field }}"
                                   name="{{ $field }}"
                                   type="{{ $settings['type'] }}"
                                   value="{{ old($field, $product->{$field} ?? $settings['default'] ?? '') }}"
                                   @if ($settings['type'] === 'number')
                                       min="{{ $settings['min'] }}"
                                       step="1"
                                   @else
                                       maxlength="100"
                                   @endif
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300">

                            @error($field)
                                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div>
                        <label for="description" class="block text-sm font-medium">
                            Deskripsi dan spesifikasi
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="5"
                                  required
                                  class="mt-1 block w-full rounded-md border-gray-300">{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-medium">
                            Foto produk
                        </label>

                        <input id="image"
                               name="image"
                               type="file"
                               accept="image/jpeg,image/png,image/webp"
                               aria-describedby="image-help"
                               @required(! $product->image_path)
                               class="mt-2 block w-full text-sm">

                        @if ($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}"
                                 width="96" height="96" class="mt-3 h-24 w-24 rounded-md object-cover">
                        @endif
                        <p id="image-help" class="mt-2 text-sm text-gray-500">
                            JPG, PNG, atau WebP. Maksimal 2 MB.
                            Pilih kembali foto jika penyimpanan ditolak.
                        </p>

                        @error('image')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <input type="hidden" name="hide_from_catalog" value="0">

                        <label class="inline-flex min-h-11 items-center gap-3">
                            <input type="checkbox"
                                   name="hide_from_catalog"
                                   value="1"
                                   @checked(old('hide_from_catalog', ! $product->is_active))
                                   class="rounded border-gray-300 text-blue-800">

                            <span class="text-sm">Sembunyikan dari katalog</span>
                        </label>

                        @error('hide_from_catalog')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit"
                                class="min-h-11 rounded-md bg-blue-800 px-5 py-3
                                       text-sm font-medium text-white hover:bg-blue-900">
                            Simpan Produk
                        </button>

                        <a href="{{ route('admin.products.index') }}"
                           class="inline-flex min-h-11 items-center rounded-md
                                  border border-gray-300 px-5 py-3
                                  text-sm font-medium hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>

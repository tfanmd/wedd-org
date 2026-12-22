<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">
            {{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori' }}
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST"
                  action="{{ $category->exists
                      ? route('admin.categories.update', $category)
                      : route('admin.categories.store') }}"
                  class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                @csrf

                @if ($category->exists)
                    @method('PUT')
                @endif

                <div>
                    <label for="name"
                           class="block text-sm font-medium text-gray-700">
                        Nama kategori
                    </label>

                    <input id="name"
                           name="name"
                           type="text"
                           maxlength="100"
                           value="{{ old('name', $category->name) }}"
                           required
                           class="mt-1 block w-full rounded-md border-gray-300
                                  shadow-sm focus:border-blue-600
                                  focus:ring-blue-600">

                    @error('name')
                        <p class="mt-2 text-sm text-red-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="sort_order"
                           class="block text-sm font-medium text-gray-700">
                        Urutan tampil
                    </label>

                    <input id="sort_order"
                           name="sort_order"
                           type="number"
                           min="0"
                           max="100000"
                           step="1"
                           value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                           aria-describedby="sort-order-help"
                           required
                           class="mt-1 block w-full rounded-md border-gray-300
                                  shadow-sm focus:border-blue-600
                                  focus:ring-blue-600">

                    <p id="sort-order-help" class="mt-2 text-sm text-gray-500">
                        Angka lebih kecil ditampilkan lebih dahulu.
                    </p>

                    @error('sort_order')
                        <p class="mt-2 text-sm text-red-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit"
                            class="min-h-11 rounded-md bg-blue-800 px-5 py-3
                                   text-sm font-medium text-white
                                   hover:bg-blue-900">
                        Simpan Kategori
                    </button>

                    <a href="{{ route('admin.categories.index') }}"
                       class="inline-flex min-h-11 items-center justify-center
                              rounded-md border border-gray-300 px-5 py-3
                              text-sm font-medium hover:bg-gray-50">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">
            Kategori Perlengkapan
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('dashboard') }}"
                   class="py-2 text-sm text-blue-700 underline">
                    Kembali ke Dashboard
                </a>

                <a href="{{ route('admin.categories.create') }}"
                   class="inline-flex min-h-11 items-center rounded-md
                          bg-blue-800 px-4 py-2 text-sm font-medium
                          text-white hover:bg-blue-900">
                    Tambah Kategori
                </a>
            </div>

            @if (session('success'))
                <div role="status"
                     class="rounded-md bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @error('category')
                <div role="alert"
                     class="rounded-md bg-red-50 p-4 text-red-800">
                    {{ $message }}
                </div>
            @enderror

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">
                        Daftar kategori perlengkapan
                    </caption>

                    <thead class="border-b border-gray-200 bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4">Urutan</th>
                            <th scope="col" class="px-6 py-4">Nama kategori</th>
                            <th scope="col" class="px-6 py-4">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($categories as $category)
                            <tr>
                                <td class="px-6 py-4">
                                    {{ $category->sort_order }}
                                </td>

                                <td class="px-6 py-4 font-medium">
                                    {{ $category->name }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           aria-label="Edit kategori {{ $category->name }}"
                                           class="inline-flex min-h-11 items-center rounded-md
                                                  border border-gray-300 px-4 py-2 font-medium
                                                  hover:bg-gray-50">
                                            Edit
                                        </a>
                                
                                        <form method="POST"
                                              action="{{ route('admin.categories.destroy', $category) }}"
                                              onsubmit="return confirm('Hapus kategori ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                
                                            <button type="submit"
                                                    aria-label="Hapus kategori {{ $category->name }}"
                                                    class="min-h-11 rounded-md bg-red-700 px-4 py-2
                                                           font-medium text-white hover:bg-red-800">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"
                                    class="px-6 py-10 text-center text-gray-500">
                                    Belum ada kategori. Tambahkan kategori pertama.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $categories->links() }}
        </div>
    </div>
</x-app-layout>
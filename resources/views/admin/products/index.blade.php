<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">
            Produk & Paket
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('dashboard') }}"
                   class="py-2 text-sm text-blue-700 underline">
                    Kembali ke Dashboard
                </a>

                <a href="{{ route('admin.products.create') }}"
                   class="inline-flex min-h-11 items-center rounded-md
                          bg-blue-800 px-4 py-2 text-sm font-medium
                          text-white hover:bg-blue-900">
                    Tambah Barang
                </a>
                <a href="{{ route('admin.products.create', ['type' => 'package']) }}"
                   class="inline-flex min-h-11 items-center rounded-md border border-blue-800 px-4 py-2 text-sm font-medium text-blue-800 hover:bg-blue-50">
                    Tambah Paket
                </a>
            </div>

            @if (session('success'))
                <div role="status"
                     class="rounded-md bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @error('product')
                <p role="alert" class="rounded-md bg-red-50 p-4 text-red-800">{{ $message }}</p>
            @enderror
            @error('confirmed')
                <p role="alert" class="rounded-md bg-red-50 p-4 text-red-800">Konfirmasi penghapusan produk terlebih dahulu.</p>
            @enderror

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">
                        Daftar produk dan paket perlengkapan
                    </caption>

                    <thead class="border-b border-gray-200 bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4">Produk</th>
                            <th scope="col" class="hidden px-6 py-4 md:table-cell">Kategori</th>
                            <th scope="col" class="hidden px-6 py-4 md:table-cell">Tarif harian</th>
                            <th scope="col" class="hidden px-6 py-4 md:table-cell">Minimum sewa</th>
                            <th scope="col" class="hidden px-6 py-4 md:table-cell">Status</th>
                            <th scope="col" class="px-6 py-4">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('storage/' . $product->image_path) }}"
                                             alt="{{ $product->name }}"
                                             width="64"
                                             height="64"
                                             loading="lazy"
                                             class="hidden h-16 w-16 rounded-md object-cover sm:block">

                                        <div class="min-w-0 break-words">
                                            <span class="font-medium">{{ $product->name }}</span>
                                            <div class="mt-1 space-y-1 text-gray-600 md:hidden">
                                                <p>{{ $product->category->name }}</p>
                                                <p>{{ $product->formattedPrice() }} / {{ $product->rentalUnit() }} / hari</p>
                                                <p>Minimum {{ $product->minimum_quantity }} {{ $product->rentalUnit() }}</p>
                                                <p>{{ $product->is_active ? 'Ditampilkan' : 'Disembunyikan' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="hidden px-6 py-4 md:table-cell">
                                    {{ $product->category->name }}
                                </td>

                                <td class="hidden whitespace-nowrap px-6 py-4 md:table-cell">
                                    {{ $product->formattedPrice() }}
                                    / {{ $product->rentalUnit() }}
                                </td>

                                <td class="hidden px-6 py-4 md:table-cell">
                                    {{ $product->minimum_quantity }}
                                    {{ $product->rentalUnit() }}
                                </td>

                                <td class="hidden px-6 py-4 md:table-cell">
                                    {{ $product->is_active ? 'Ditampilkan' : 'Disembunyikan' }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="inline-flex min-h-11 items-center text-blue-800 underline">Sunting</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                          onsubmit="return window.confirm('Hapus produk ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="confirmed" value="1">
                                        <button class="min-h-11 text-red-800 underline" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="px-6 py-10 text-center text-gray-500">
                                    Belum ada produk. Tambahkan barang pertama.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-xl font-semibold text-gray-800">Dashboard</h1>
            <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center text-sm text-blue-800 underline">Lihat Website</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <h2 class="break-words text-lg font-semibold">Selamat datang, {{ auth()->user()->name }}</h2>

        @php
            $modules = [
                ['Profil & Kontak', 'Informasi usaha, foto utama, dan kontak bisnis.', 'admin.company-profile.edit'],
                ['Kategori', 'Pengelompokan perlengkapan dalam katalog.', 'admin.categories.index'],
                ['Produk & Paket', 'Barang sewaan, harga, minimum sewa, dan isi paket.', 'admin.products.index'],
                ['Dokumentasi Proyek', 'Foto dan keterangan pekerjaan yang ditampilkan.', 'admin.projects.index'],
                ['Testimoni', 'Pesan pelanggan dan pengaturan publikasinya.', 'admin.testimonials.index'],
            ];
        @endphp

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($modules as [$title, $description, $route])
                <section class="rounded-lg bg-white p-6 shadow-sm">
                    <h2 class="font-semibold">{{ $title }}</h2>
                    <p class="mt-2 text-sm text-gray-600">{{ $description }}</p>
                    <a href="{{ route($route) }}" class="mt-4 inline-flex min-h-11 items-center rounded-md bg-blue-800 px-4 py-2 text-sm font-medium text-white hover:bg-blue-900">
                        Kelola {{ $title }}
                    </a>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>

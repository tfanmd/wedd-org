<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold">{{ $label }}</h1>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-5 px-4 py-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center text-blue-800 underline">Kembali ke Dashboard</a>
            <a href="{{ route("admin.$section.create") }}" class="inline-flex min-h-11 items-center rounded-md bg-blue-800 px-4 text-white hover:bg-blue-900">Tambah {{ $label }}</a>
        </div>

        @if (session('success'))
            <p role="status" class="rounded-md bg-green-50 p-4 text-green-800">{{ session('success') }}</p>
        @endif
        <x-input-error :messages="$errors->get('confirmed')" />

        @forelse ($entries as $entry)
            <article class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="break-words font-semibold">{{ $entry->name }}</h2>
                <p class="mt-2 break-words text-gray-700">{{ str($entry->{$textField})->limit(180) }}</p>
                <p class="mt-2 text-sm text-gray-600">{{ $entry->is_published ? 'Dipublikasikan' : 'Disembunyikan' }}</p>
                @if ($hasRating && $entry->rating !== null)
                    <p class="text-sm text-gray-600">Rating {{ $entry->rating }}/{{ \App\Models\Testimonial::MAX_RATING }}</p>
                @endif
                <div class="mt-2 flex flex-wrap gap-4">
                    <a href="{{ route("admin.$section.edit", $entry) }}" class="inline-flex min-h-11 items-center text-blue-800 underline">Sunting</a>
                    <form method="POST" action="{{ route("admin.$section.destroy", $entry) }}"
                          onsubmit="return window.confirm('Hapus konten ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="confirmed" value="1">
                        <button type="submit" class="min-h-11 text-red-800 underline">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="text-gray-600">Belum ada konten yang ditambahkan.</p>
        @endforelse

        {{ $entries->links() }}
    </div>
</x-app-layout>

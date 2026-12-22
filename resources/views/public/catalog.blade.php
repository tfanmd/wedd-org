@extends('layouts.public')

@section('title', ($category?->name ?? 'Perlengkapan') . ' — ' . ($companyProfile?->name ?? 'tendainaja'))

@section('content')
    <section class="text-[#293C2A]" aria-labelledby="judul-katalog">
        <h1 id="judul-katalog" class="break-words text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
            {{ $category?->name ?? 'Perlengkapan Event' }}
        </h1>

        @if ($categories->isNotEmpty())
            @php
                $filterClasses = 'inline-flex min-h-11 max-w-full items-center rounded-md border border-[#D8D0BF] bg-[#F7F3EA] px-4 py-2 text-sm font-semibold
                    hover:border-[#344632] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#344632]
                    aria-[current=page]:border-[#344632] aria-[current=page]:bg-[#344632] aria-[current=page]:text-white';
            @endphp
            <nav aria-label="Kategori perlengkapan" class="mt-5 flex flex-wrap gap-2">
                <a href="{{ route('public.catalog') }}" @if (! $category) aria-current="page" @endif class="{{ $filterClasses }}">
                    Semua kategori
                </a>
                @foreach ($categories as $option)
                    <a href="{{ route('public.catalog', ['kategori' => $option->slug]) }}"
                       @if ($category?->is($option)) aria-current="page" @endif class="{{ $filterClasses }}">
                        <span class="min-w-0 break-words">{{ $option->name }}</span>
                    </a>
                @endforeach
            </nav>
        @endif

        @if ($products->isNotEmpty())
            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    @include('public.partials.product-card', ['priority' => $loop->first])
                @endforeach
            </div>
        @else
            <p class="mt-7 text-[#4D5749]">Belum ada perlengkapan yang dipublikasikan.</p>
        @endif

        @if ($products->hasPages())
            <div class="mt-8">{{ $products->links() }}</div>
        @endif
    </section>
@endsection

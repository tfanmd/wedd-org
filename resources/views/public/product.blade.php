@extends('layouts.public')

@section('title', $product->name . ' — ' . ($companyProfile?->name ?? 'tendainaja'))

@section('content')
    <a href="{{ route('public.catalog') }}"
       class="inline-flex min-h-11 items-center gap-2 font-semibold text-[#344632] underline-offset-4 hover:underline
              focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#344632]">
        <span aria-hidden="true">←</span> Kembali ke katalog
    </a>

    <section aria-labelledby="judul-produk"
             class="mt-4 grid items-start gap-y-5 text-[#293C2A]
                    lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] lg:grid-rows-[auto_1fr] lg:gap-x-10">
        <h1 id="judul-produk" class="min-w-0 break-words text-4xl font-bold leading-tight tracking-tight sm:text-5xl lg:col-start-2">
            {{ $product->name }}
        </h1>

        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}"
             width="800" height="600" fetchpriority="high" decoding="async"
             class="aspect-[4/3] w-full rounded-lg object-cover lg:col-start-1 lg:row-span-2 lg:row-start-1">

        <div class="min-w-0 space-y-5 lg:col-start-2 lg:row-start-2">
            <div class="rounded-md bg-[#E9DEC9] px-4 py-4 text-2xl sm:px-5">
                @include('public.partials.product-rental')
            </div>

            <p class="max-w-prose whitespace-pre-line break-words leading-relaxed text-[#4D5749]">{{ $product->description }}</p>

            @if ($product->type === 'package')
                <section class="border-t border-[#D8D0BF] pt-4">
                    <h2 class="text-xl font-semibold">Isi Paket</h2>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($product->items as $item)
                            <li class="break-words">{{ $item->name }} · {{ $item->pivot->quantity }} unit</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @include('public.partials.product-whatsapp', [
                'buttonClasses' => 'flex min-h-11 w-full items-center justify-center rounded-md bg-[#344632] px-5 py-3 text-center font-semibold text-white
                    hover:bg-[#293C2A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#344632] sm:w-fit',
            ])
        </div>
    </section>
@endsection

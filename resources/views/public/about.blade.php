@extends('layouts.public')

@section('title', 'Tentang Kami — ' . ($companyProfile?->name ?? 'tendainaja'))

@section('content')
    @php($previewPhoto = app()->environment('local') && ! $companyProfile?->hero_image)

    <section aria-labelledby="judul-tentang" @class([
        'grid items-start gap-8 text-[#293C2A] lg:gap-12',
        'lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]' => $companyProfile?->hero_image || $previewPhoto,
    ])>
        <div class="min-w-0 max-w-prose">
            <h1 id="judul-tentang" class="text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
                Tentang Kami
            </h1>

            @if ($companyProfile)
                <h2 class="mt-5 break-words text-2xl font-semibold tracking-tight">
                    {{ $companyProfile->name }}
                </h2>

                <p class="mt-3 whitespace-pre-line break-words text-lg leading-relaxed text-[#4D5749]">{{ $companyProfile->description }}</p>

                <dl class="mt-6 border-y border-[#D8D0BF] bg-[#F7F3EA] px-4 py-4 sm:px-5">
                    <dt class="font-semibold">Wilayah layanan</dt>
                    <dd class="mt-1 break-words text-[#4D5749]">{{ $companyProfile->service_area }}</dd>
                </dl>
            @else
                <p class="mt-4 text-[#4D5749]">Profil usaha sedang disiapkan.</p>
            @endif

            <a href="{{ route('public.catalog') }}"
               class="mt-6 inline-flex min-h-11 items-center gap-2 rounded-md bg-[#344632] px-5 py-3
                      font-semibold text-white hover:bg-[#293C2A]
                      focus-visible:outline focus-visible:outline-2
                      focus-visible:outline-offset-4 focus-visible:outline-[#344632]">
                Lihat katalog <span aria-hidden="true">→</span>
            </a>
        </div>

        @if ($companyProfile?->hero_image)
            <img src="{{ asset('storage/' . $companyProfile->hero_image) }}"
                 alt="Perlengkapan acara {{ $companyProfile->name }}"
                 width="1200" height="900" fetchpriority="high" decoding="async"
                 class="aspect-[4/3] w-full rounded-lg object-cover">
        @elseif ($previewPhoto)
            <figure class="min-w-0">
                <img src="{{ asset('home-preview/tenda-1440.webp') }}"
                     srcset="{{ asset('home-preview/tenda-768.webp') }} 768w, {{ asset('home-preview/tenda-1440.webp') }} 1440w"
                     sizes="(min-width: 1024px) 50vw, 100vw"
                     alt="Ilustrasi tenda putih dan kursi yang sudah ditata untuk sebuah acara"
                     width="1440" height="959" fetchpriority="high" decoding="async"
                     class="aspect-[4/3] w-full rounded-lg object-cover">
                <figcaption class="mt-2 text-sm text-[#4D5749]">
                    Foto ilustrasi lokal.
                    <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:Highlights_from_our_September_wedding_(29144992244).jpg">vastateparksstaff, Wikimedia Commons</a>
                    · <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a>
                    · Dipotong dan diubah ukurannya.
                </figcaption>
            </figure>
        @endif
    </section>
@endsection

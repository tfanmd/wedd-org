@extends('layouts.public')

@section('title', 'Kontak — ' . ($companyProfile?->name ?? 'tendainaja'))

@section('content')
    @php
        $mapLocation = $companyProfile?->address ?: $companyProfile?->service_area;
        $mapQuery = $mapLocation ? rawurlencode($mapLocation) : null;
    @endphp

    <section class="grid gap-8 text-[#293C2A] lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] lg:gap-12"
             aria-labelledby="judul-kontak">
        <div class="min-w-0">
            <h1 id="judul-kontak" class="text-4xl font-bold tracking-tight sm:text-5xl">Hubungi Kami</h1>

            @if ($companyProfile)
                <p class="mt-4 max-w-md text-lg leading-relaxed text-[#4D5749]">
                    Sampaikan tanggal acara dan perlengkapan yang Anda butuhkan.
                </p>

                @php
                    $message = 'Halo ' . $companyProfile->name
                        . ', saya ingin berkonsultasi tentang perlengkapan event.';
                @endphp

                <a href="{{ $companyProfile->whatsappUrl($message) }}"
                   class="mt-6 flex min-h-11 w-full items-center justify-center rounded-md bg-[#344632]
                          px-5 py-3 text-center font-semibold text-white hover:bg-[#293C2A]
                          focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4
                          focus-visible:outline-[#344632] sm:inline-flex sm:w-auto">
                    Konsultasi via WhatsApp
                </a>
            @else
                <p class="mt-4 text-[#4D5749]">Kontak bisnis sedang disiapkan.</p>
            @endif
        </div>

        @if ($mapQuery !== null)
            <div class="min-w-0">
                <iframe src="https://maps.google.com/maps?q={{ $mapQuery }}&amp;output=embed"
                        title="Peta Google Maps: {{ $mapLocation }}"
                        loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen
                        class="block aspect-[4/3] min-h-72 w-full rounded-lg border border-[#D8D0BF] bg-[#F7F3EA] lg:aspect-[16/10]"></iframe>

                <a href="https://www.google.com/maps/search/?api=1&amp;query={{ $mapQuery }}"
                   class="mt-2 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-[#344632] underline underline-offset-4
                          focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                    Buka di Google Maps <span aria-hidden="true">→</span>
                </a>
            </div>
        @endif
    </section>
@endsection

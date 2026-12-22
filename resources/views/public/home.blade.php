@extends('layouts.public')

@section('title', 'Sewa Perlengkapan Event — ' . ($companyProfile?->name ?? 'tendainaja'))

@php
    $brand = $companyProfile?->name ?: 'tendainaja';
    $area = $companyProfile?->service_area ?: 'Kota Tangerang';
    $heroPhotos = $projects->pluck('image_path')->prepend($companyProfile?->hero_image)
        ->filter()->unique()->take(5)->values();
    $hasHeroSlider = $heroPhotos->count() > 1;
    $hasMultipleTestimonials = $testimonials->count() > 1;
    $previewPhoto = app()->environment('local') && $heroPhotos->isEmpty();
@endphp

@section('full-width-content')
    <section @class(['home-hero', 'home-hero-photo' => $heroPhotos->isNotEmpty() || $previewPhoto, 'home-hero-slider' => $hasHeroSlider]) data-enter
             @if ($hasHeroSlider) x-data="{ photo: 0, count: {{ $heroPhotos->count() }} }" @endif
             aria-labelledby="beranda-judul">
        @foreach ($heroPhotos as $image)
            <img class="home-hero-image" src="{{ asset('storage/' . $image) }}"
                 alt="" width="1440" height="960"
                 @if ($hasHeroSlider) x-show="photo === {{ $loop->index }}" @endif
                 @if ($loop->first) fetchpriority="high" @else x-cloak loading="lazy" @endif>
        @endforeach
        @if ($previewPhoto)
            <img class="home-hero-image" src="{{ asset('home-preview/tenda-1440.webp') }}"
                 srcset="{{ asset('home-preview/tenda-768.webp') }} 768w, {{ asset('home-preview/tenda-1440.webp') }} 1440w"
                 sizes="100vw" width="1440" height="959" alt="" fetchpriority="high">
        @endif

        <div class="home-wrap home-hero-copy">
            <h1 id="beranda-judul">Sewa perlengkapan event di {{ $area }}</h1>
            <div class="home-actions">
                <a class="home-button" href="{{ route('public.catalog') }}">Lihat katalog</a>
            </div>
            @if ($previewPhoto)
                <p class="home-credit">Foto ilustrasi lokal. <a href="https://commons.wikimedia.org/wiki/File:Highlights_from_our_September_wedding_(29144992244).jpg">vastateparksstaff, Wikimedia Commons</a> · <a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a> · Dipotong dan diubah ukurannya.</p>
            @endif
        </div>
        @if ($hasHeroSlider)
            <div class="home-slider-controls" x-cloak>
                <button class="home-slider-prev" type="button" @click="photo = (photo + count - 1) % count"
                        aria-label="Foto sebelumnya"><span aria-hidden="true">‹</span></button>
                <span class="sr-only" role="status" x-text="`Foto ${photo + 1} dari ${count}`"></span>
                <button class="home-slider-next" type="button" @click="photo = (photo + 1) % count"
                        aria-label="Foto berikutnya"><span aria-hidden="true">›</span></button>
            </div>
        @endif
    </section>

    <section class="home-section home-about" aria-labelledby="tentang-beranda">
        <div class="home-wrap home-about-grid">
            <h2 class="home-heading" id="tentang-beranda">Tentang Kami</h2>
            <div class="home-about-copy">
                <p>{{ $companyProfile?->introduction ?: "{$brand} menyewakan perlengkapan satuan dan paket untuk acara di {$area}." }}</p>
                <a class="home-link home-link-outline" href="{{ route('public.about') }}">
                    Selengkapnya tentang kami <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <section class="home-section home-catalog" id="katalog" aria-labelledby="katalog-judul">
        <div class="home-wrap">
            <div class="home-catalog-heading">
                <h2 class="home-heading" id="katalog-judul">Perlengkapan Event</h2>
                <a class="home-link" href="{{ route('public.catalog') }}">Lihat katalog <span aria-hidden="true">→</span></a>
            </div>
            @if ($categories->isNotEmpty())
                <nav class="home-categories" aria-label="Kategori perlengkapan">
                    @foreach ($categories as $category)
                        <a href="{{ route('public.catalog', ['kategori' => $category->slug]) }}">{{ $category->name }}</a>
                    @endforeach
                </nav>
            @endif

            <div class="home-offers">
                @forelse ($products as $product)
                    <article class="home-offer">
                        <a href="{{ route('public.product', $product->slug) }}" class="home-offer-photo"
                           aria-label="Lihat {{ $product->name }}">
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt=""
                                 width="640" height="320" loading="lazy" decoding="async">
                        </a>
                        <div class="home-offer-info">
                            <p class="home-category">{{ $product->category->name }}</p>
                            <h3><a href="{{ route('public.product', $product->slug) }}">{{ $product->name }}</a></h3>
                            <p class="home-price"><strong>{{ $product->formattedPrice() }}</strong> / {{ $product->rentalUnit() }} / hari</p>
                            <p>Minimum {{ $product->minimum_quantity }} {{ $product->rentalUnit() }}</p>
                            @if ($product->type === 'package' && $product->items->isNotEmpty())
                                <p class="home-package">{{ $product->items->map(fn ($item) => $item->pivot->quantity . ' ' . $item->name)->join(' · ') }}</p>
                            @endif
                            @if ($companyProfile?->whatsapp)
                                @php
                                    $draft = "Halo {$brand}, saya ingin menanyakan ketersediaan {$product->name}.\nTanggal acara: \nJumlah {$product->rentalUnit()}: ";
                                @endphp
                                <a class="home-link home-link-outline" href="{{ $companyProfile->whatsappUrl($draft) }}"
                                   aria-label="Tanya {{ $product->name }} via WhatsApp">Tanya via WhatsApp</a>
                            @endif
                        </div>
                    </article>
                @empty
                    <p>Belum ada perlengkapan yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="home-section home-projects" id="proyek" aria-labelledby="proyek-judul">
        <div class="home-wrap">
            <div class="home-catalog-heading">
                <h2 class="home-heading" id="proyek-judul">Dokumentasi</h2>
                <a class="home-link" href="{{ route('public.projects') }}">
                    Lihat dokumentasi <span aria-hidden="true">→</span>
                </a>
            </div>
            <div class="home-project-grid">
                @forelse ($projects->take(4) as $project)
                    <article class="home-project">
                        <img src="{{ asset('storage/' . $project->image_path) }}" alt="Dokumentasi {{ $project->name }}"
                             width="480" height="270" loading="lazy" decoding="async">
                        <div class="home-project-panel">
                            <h3>{{ $project->name }}</h3>
                            <p class="home-description">{{ str($project->description)->squish()->limit(120, '…', true) }}</p>
                            <a class="home-link home-project-detail" href="{{ route('public.projects') }}"
                               aria-label="Detail {{ $project->name }} di halaman Dokumentasi">
                                Detail <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <p>Belum ada dokumentasi yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="home-section home-testimonials" id="testimoni" aria-labelledby="testimoni-judul">
        <div class="home-wrap" @if ($hasMultipleTestimonials) x-data="homeTestimonials({{ $testimonials->count() }})" @endif>
            <div class="home-catalog-heading">
                <h2 class="home-heading" id="testimoni-judul">Testimoni</h2>
                <div class="home-testimonial-actions">
                    <a class="home-link" href="{{ route('public.testimonials') }}">
                        Lihat testimoni <span aria-hidden="true">→</span>
                    </a>
                    @if ($hasMultipleTestimonials)
                        <div class="home-testimonial-controls" x-cloak>
                            <button type="button" aria-label="Ulasan sebelumnya" aria-controls="ulasan-beranda"
                                    @click="moveReview(-1, true)">
                                <span aria-hidden="true">‹</span>
                            </button>
                            <button type="button" aria-label="Ulasan berikutnya" aria-controls="ulasan-beranda"
                                    @click="moveReview(1, true)">
                                <span aria-hidden="true">›</span>
                            </button>
                            <span class="sr-only" role="status" x-text="announcement"></span>
                        </div>
                    @endif
                </div>
            </div>
            <div id="ulasan-beranda" class="home-testimonials-track">
                @forelse ($testimonials as $testimonial)
                    <div @if ($hasMultipleTestimonials) x-show="reviewPosition({{ $loop->index }}) < reviewsPerView"
                         :style="{ order: reviewPosition({{ $loop->index }}) }"
                         @unless ($loop->first) x-cloak @endunless @endif>
                        @include('public.partials.testimonial')
                    </div>
                @empty
                    <p>Belum ada testimoni yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="home-section home-process" id="cara-sewa" aria-labelledby="cara-sewa-judul">
        <div class="home-wrap">
            <h2 class="home-heading" id="cara-sewa-judul">Cara sewa</h2>
            <ol class="home-steps">
                <li>
                    <h3>Pilih perlengkapan</h3>
                    <p>Cek tarif dan minimum sewa barang atau paket di katalog.</p>
                </li>
                <li>
                    <h3>Kirim tanggal dan jumlah</h3>
                    <p>Sampaikan kebutuhan barang atau paket lewat WhatsApp.</p>
                </li>
                <li>
                    <h3>Cek ketersediaan</h3>
                    <p>Tim {{ $brand }} mengonfirmasi ketersediaan untuk tanggal acara Anda.</p>
                </li>
            </ol>
        </div>
    </section>
@endsection

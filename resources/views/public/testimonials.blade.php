@extends('layouts.public')

@section('title', 'Testimoni — tendainaja')

@section('content')
    @if (session('testimonial_submitted'))
        <p role="status" class="mb-6 rounded-md bg-[#E9DEC9] px-4 py-3 text-[#293C2A]">
            {{ session('testimonial_submitted') }}
        </p>
    @endif

    <div class="grid items-start gap-8 text-[#293C2A] lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] lg:gap-12">
        <section class="min-w-0" aria-labelledby="testimoni-pelanggan">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#D8D0BF] pb-4">
                <h1 id="testimoni-pelanggan" class="text-4xl font-bold leading-tight tracking-tight">
                    Testimoni Pelanggan
                </h1>
                <a class="home-link underline underline-offset-4 lg:hidden" href="#tulis-testimoni">Tulis testimoni</a>
            </div>

            <div class="mt-6 grid gap-5">
                @forelse ($testimonials as $testimonial)
                    @include('public.partials.testimonial')
                @empty
                    <p class="text-[#4D5749]">Belum ada testimoni yang dipublikasikan.</p>
                @endforelse
            </div>

            @if ($testimonials->hasPages())
                <div class="mt-8">{{ $testimonials->links() }}</div>
            @endif
        </section>

        <section id="tulis-testimoni" aria-labelledby="tulis-testimoni-judul"
                 class="min-w-0 scroll-mt-6 rounded-lg border border-[#D8D0BF] bg-[#F7F3EA] p-5 sm:p-7">
            <h2 id="tulis-testimoni-judul" class="text-2xl font-semibold tracking-tight">Tulis testimoni</h2>
            <p class="mt-2 text-sm text-[#4D5749]">Nama, pesan, dan rating Anda akan tampil saat testimoni dipublikasikan.</p>

            <form action="{{ route('public.testimonials.submit') }}" method="POST" class="mt-5 space-y-5">
                @csrf

                <div>
                    <label for="name" class="block font-semibold">Nama yang ingin ditampilkan</label>
                    <input id="name" name="name" value="{{ old('name') }}" required maxlength="150" autocomplete="name"
                           @if ($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif
                           class="mt-2 min-h-11 w-full rounded-md border-[#a9a48f] text-gray-900">
                    <x-input-error id="name-error" :messages="$errors->get('name')" class="mt-2" />
                </div>

                <fieldset @if ($errors->has('rating')) aria-describedby="rating-error" @endif>
                    <legend class="font-semibold">Rating (1–5)</legend>
                    <div class="testimonial-rating-options">
                        @for ($value = 1; $value <= \App\Models\Testimonial::MAX_RATING; $value++)
                            <label>
                                <input type="radio" name="rating" value="{{ $value }}" class="sr-only" required
                                       @checked(in_array(old('rating'), [$value, (string) $value], true))>
                                <span class="testimonial-rating-icon" aria-hidden="true"></span>
                                <span class="sr-only">{{ $value }} bintang</span>
                            </label>
                        @endfor
                    </div>
                    <x-input-error id="rating-error" :messages="$errors->get('rating')" class="mt-2" />
                </fieldset>

                <div>
                    <label for="message" class="block font-semibold">Pesan testimoni</label>
                    <textarea id="message" name="message" rows="5" maxlength="10000" required
                              @if ($errors->has('message')) aria-invalid="true" aria-describedby="message-error" @endif
                              class="mt-2 w-full rounded-md border-[#a9a48f] text-gray-900">{{ old('message') }}</textarea>
                    <x-input-error id="message-error" :messages="$errors->get('message')" class="mt-2" />
                </div>

                <button type="submit" class="min-h-11 rounded-md bg-[#344632] px-5 py-2 font-semibold text-white hover:bg-[#293C2A]
                                             focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#344632]">
                    Kirim testimoni
                </button>
            </form>
        </section>
    </div>
@endsection

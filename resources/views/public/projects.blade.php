@extends('layouts.public')

@section('title', 'Dokumentasi — ' . ($companyProfile?->name ?? 'tendainaja'))

@section('content')
    <section aria-labelledby="judul-dokumentasi"
             class="grid gap-6 text-[#293C2A] lg:grid-cols-[minmax(0,1fr)_minmax(0,3fr)] lg:gap-8 xl:gap-10">
        <div class="border-b border-[#D8D0BF] pb-4 lg:border-b-0 lg:pb-0 lg:pt-6">
            <h1 id="judul-dokumentasi" class="break-words text-4xl font-bold leading-tight tracking-tight xl:text-[2.625rem]">
                <span class="lg:block">Dokumentasi</span>
                <span class="lg:block">Pekerjaan</span>
            </h1>
            <span aria-hidden="true" class="mt-5 hidden h-0.5 w-10 bg-[#A7654C] lg:block"></span>
        </div>

        <div class="min-w-0 lg:border-l lg:border-[#D8D0BF] lg:pl-8 xl:pl-10">
            @if ($projects->isNotEmpty())
                <div class="grid gap-y-7 lg:grid-cols-2 lg:gap-10">
                    @foreach ($projects as $project)
                        @include('public.partials.project-card', ['priority' => $loop->first])
                    @endforeach
                </div>

                @if ($projects->hasPages())
                    <div class="mt-8 border-t border-[#D8D0BF] pt-5">{{ $projects->links() }}</div>
                @endif
            @else
                <p class="text-[#4D5749]">Belum ada dokumentasi yang dipublikasikan.</p>
            @endif
        </div>
    </section>
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'tendainaja')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-white font-sans text-gray-900">
    @php
        $menus = [
            'home' => 'Beranda',
            'public.about' => 'Tentang Kami',
            'public.catalog' => 'Perlengkapan',
            'public.projects' => 'Dokumentasi',
            'public.testimonials' => 'Testimoni',
            'public.contact' => 'Kontak',
        ];
    @endphp

    <a href="#konten"
       class="sr-only focus:not-sr-only focus:block focus:p-4
              focus:text-blue-800 focus:underline">
        Lewati ke konten
    </a>

    <header x-data="{ open: false }" class="public-header border-b">
        @if ($companyProfile?->whatsapp || $companyProfile?->email)
            <div class="public-contact-strip">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-5 px-4 sm:px-6 lg:px-8">
                    @if ($companyProfile->whatsapp)
                        <a href="{{ $companyProfile->whatsappUrl('Halo ' . $companyProfile->name . ', saya ingin bertanya tentang sewa perlengkapan event.') }}">WhatsApp</a>
                    @endif
                    @if ($companyProfile->email)
                        <p class="min-w-0 break-words py-2">Email <span class="sr-only">bisnis</span> · {{ $companyProfile->email }}</p>
                    @endif
                </div>
            </div>
        @endif
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex min-h-[84px] items-center justify-between gap-4 lg:min-h-24 lg:gap-6">
                <a href="{{ route('home') }}"
                   class="rounded text-[1.75rem] font-bold leading-tight tracking-tight lg:text-[2rem]
                          focus-visible:outline focus-visible:outline-2
                          focus-visible:outline-offset-4">
                    tendainaja<span class="public-header-dot" aria-hidden="true">.</span>
                </a>

                <nav aria-label="Navigasi utama"
                     class="hidden items-center gap-1 lg:flex">
                    @foreach ($menus as $routeName => $label)
                        <a href="{{ route($routeName) }}"
                           @if (request()->routeIs($routeName))
                               aria-current="page"
                           @endif
                           class="whitespace-nowrap rounded-md px-3 py-3 text-base font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <button type="button"
                        @click="open = !open"
                        @keydown.escape.window="open = false"
                        :aria-expanded="open.toString()"
                        aria-controls="menu-publik"
                        class="min-h-11 rounded-md border border-gray-300
                               px-4 text-base font-semibold
                               focus-visible:outline focus-visible:outline-2
                               focus-visible:outline-offset-2
                               lg:hidden">
                    <span x-text="open ? 'Tutup menu' : 'Buka menu'">
                        Buka menu
                    </span>
                </button>
            </div>

            <nav id="menu-publik"
                 x-cloak
                 x-show="open"
                 aria-label="Navigasi utama HP"
                 class="space-y-1 border-t border-gray-200 py-3 lg:hidden">
                @foreach ($menus as $routeName => $label)
                    <a href="{{ route($routeName) }}"
                       @if (request()->routeIs($routeName))
                           aria-current="page"
                       @endif
                       class="block rounded-md px-4 py-3 text-base font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <div class="flex min-h-[calc(100vh-5rem)] flex-col">
        <main id="konten" tabindex="-1" class="flex-1">
            @hasSection('full-width-content')
                @yield('full-width-content')
            @else
                <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            @endif
        </main>

        <footer class="border-t border-[#D8D0BF] bg-[#F7F3EA] text-[#293C2A]">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <div class="grid gap-5 md:grid-cols-2 md:gap-8">
                    <div class="flex min-w-0 flex-wrap items-center gap-x-5 gap-y-2">
                        <p class="min-w-0 break-words text-2xl font-bold tracking-tight">
                            {{ $companyProfile?->name ?: 'tendainaja' }}
                        </p>
                        @if ($companyProfile?->service_area)
                            <p class="min-w-0 break-words text-sm text-[#4D5749] md:border-l md:border-[#D8D0BF] md:pl-5">
                                <span class="font-semibold">Wilayah layanan</span>
                                <span class="block">{{ $companyProfile->service_area }}</span>
                            </p>
                        @endif
                    </div>

                    <div class="min-w-0 md:text-right">
                        @if ($companyProfile?->email)
                            <p class="break-words text-sm text-[#4D5749]">
                                <span class="block font-semibold">Email</span>
                                {{ $companyProfile->email }}
                            </p>
                        @endif
                        <a href="{{ route('public.contact') }}"
                           class="inline-flex min-h-11 items-center gap-2 rounded-sm text-sm font-semibold text-[#344632]
                                  underline underline-offset-4 hover:text-[#293C2A]
                                  focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                            Hubungi Kami <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>

                <p class="mt-5 break-words border-t border-[#D8D0BF] pt-4 text-sm text-[#4D5749]">
                    &copy; {{ date('Y') }} {{ $companyProfile?->name ?: 'tendainaja' }}
                </p>
            </div>
        </footer>
    </div>
</body>
</html>

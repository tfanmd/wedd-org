<article class="flex min-w-0 flex-col overflow-hidden rounded-lg border border-[#D8D0BF] bg-[#F7F3EA]">
    <a href="{{ route('public.product', $product->slug) }}"
       class="group block focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-[#344632]">
        <img src="{{ asset('storage/' . $product->image_path) }}" alt="" width="640" height="480"
             decoding="async" @if ($priority) fetchpriority="high" @else loading="lazy" @endif
             class="aspect-[4/3] w-full object-cover">
        <h2 class="break-words px-4 pt-4 text-xl font-semibold leading-tight group-hover:underline">{{ $product->name }}</h2>
    </a>

    <div class="flex flex-1 flex-col px-4 pb-4 pt-2">
        <div class="text-xl">@include('public.partials.product-rental')</div>
        @if ($product->type === 'package' && $product->items->isNotEmpty())
            <ul aria-label="Isi paket" class="mt-3 list-disc space-y-1 break-words pl-5 text-sm text-[#4D5749]">
                @foreach ($product->items as $item)
                    <li>{{ $item->pivot->quantity }} {{ $item->name }}</li>
                @endforeach
            </ul>
        @endif

        @if ($companyProfile)
            <div class="mt-auto pt-4">
                @include('public.partials.product-whatsapp', [
                    'buttonClasses' => 'flex min-h-11 items-center justify-center rounded-md bg-[#344632] px-4 py-2 text-center font-semibold text-white
                        hover:bg-[#293C2A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#344632]',
                ])
            </div>
        @endif
    </div>
</article>

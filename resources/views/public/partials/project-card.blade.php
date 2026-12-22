<article class="relative min-w-0 border-b border-[#A6AA98] pb-6 last:border-b-0 last:pb-0
                lg:border-b-0 lg:pb-0 lg:even:before:absolute lg:even:before:inset-y-0
                lg:even:before:-left-5 lg:even:before:w-px lg:even:before:bg-[#A6AA98]">
    <img src="{{ asset('storage/' . $project->image_path) }}" alt="Dokumentasi {{ $project->name }}"
         width="960" height="640" decoding="async"
         @if ($priority) fetchpriority="high" @else loading="lazy" @endif
         class="aspect-[3/2] w-full rounded-sm object-cover lg:aspect-[2/1]">
    <h2 class="mt-3 break-words text-xl font-semibold leading-tight tracking-tight">{{ $project->name }}</h2>
    <p class="mt-2 max-w-prose whitespace-pre-line break-words leading-relaxed text-[#4D5749]">{{ $project->description }}</p>
</article>

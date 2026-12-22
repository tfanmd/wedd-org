@props(['rating' => null, 'required' => false])

<div>
    <label for="rating" class="block font-semibold">Rating (1–5)</label>
    <select id="rating" name="rating" @required($required)
            @if ($errors->has('rating')) aria-invalid="true" aria-describedby="rating-error" @endif
            class="mt-2 min-h-11 w-full rounded-md border-[#a9a48f] bg-white text-gray-900 sm:w-auto">
        <option value="">{{ $required ? 'Pilih rating' : 'Belum ada rating' }}</option>
        @for ($value = \App\Models\Testimonial::MAX_RATING; $value >= 1; $value--)
            <option value="{{ $value }}" @selected((string) old('rating', $rating) === (string) $value)>
                {{ $value }} bintang
            </option>
        @endfor
    </select>
    <x-input-error id="rating-error" :messages="$errors->get('rating')" class="mt-2" />
</div>

<figure class="testimonial-card">
    @if ($testimonial->rating !== null)
        <span class="testimonial-stars" role="img"
              aria-label="Rating {{ $testimonial->rating }} dari {{ \App\Models\Testimonial::MAX_RATING }} bintang">
            <span aria-hidden="true">{{ str_repeat('★', $testimonial->rating) }}</span><span aria-hidden="true" class="testimonial-stars-empty">{{ str_repeat('☆', \App\Models\Testimonial::MAX_RATING - $testimonial->rating) }}</span>
        </span>
    @endif
    <blockquote class="home-description break-words">{{ $testimonial->message }}</blockquote>
    <figcaption class="break-words">{{ $testimonial->name }}</figcaption>
</figure>

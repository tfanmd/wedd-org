<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;

class TestimonialController extends PublishedContentController
{
    protected string $model = Testimonial::class;

    protected string $section = 'testimonials';

    protected string $label = 'Testimoni';

    protected string $textField = 'message';
}

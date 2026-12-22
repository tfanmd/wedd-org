<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PublicContentController extends Controller
{
    public function home()
    {
        $categories = $this->publicCategories();
        $products = Product::with(['category', 'items'])->where('is_active', true)
            ->orderBy('sort_order')->orderBy('name')->limit(4)->get();
        $projects = Project::where('is_published', true)->latest('id')->limit(5)->get();
        $testimonials = Testimonial::where('is_published', true)->latest('id')->limit(6)->get();

        return view('public.home', compact('categories', 'products', 'projects', 'testimonials'));
    }

    public function catalog(Request $request)
    {
        $categories = $this->publicCategories();
        $slug = $request->query('kategori');
        $category = $slug === null ? null : $categories->firstWhere('slug', $slug);
        abort_if($slug !== null && $category === null, 404);

        $products = Product::with('items')->where('is_active', true)
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->orderBy('sort_order')->orderBy('name')->paginate(12)->withQueryString();

        return view('public.catalog', compact('categories', 'category', 'products'));
    }

    public function product(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->with('items')->firstOrFail();

        return view('public.product', compact('product'));
    }

    public function projects()
    {
        $projects = Project::where('is_published', true)->latest('id')->paginate(12);

        return view('public.projects', compact('projects'));
    }

    public function testimonials()
    {
        $testimonials = Testimonial::where('is_published', true)->latest('id')->paginate(12);

        return view('public.testimonials', compact('testimonials'));
    }

    public function submitTestimonial(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:10000'],
            'rating' => ['required', 'integer', 'between:1,' . Testimonial::MAX_RATING],
        ]);

        Testimonial::create($data + ['is_published' => false]);

        return redirect()->route('public.testimonials')
            ->with('testimonial_submitted', 'Terima kasih. Testimoni Anda sudah dikirim.');
    }

    private function publicCategories()
    {
        return Category::whereHas('products', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')->orderBy('name')->get();
    }
}

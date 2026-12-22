<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Database\ForeignKeyConstraintViolationException;
use Illuminate\Database\QueryException;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $category = new Category();

        return view('admin.categories.form', compact('category'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name'),
            ],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);

        $slug = Str::slug($data['name']) ?: 'kategori';
        $data['slug'] = $slug . '-' . Str::uuid();

        Category::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);

        if (($category->name === Category::PACKAGE_NAME) !== ($data['name'] === Category::PACKAGE_NAME)) {
            return back()->withInput()->withErrors(['name' => 'Nama kategori Paket Event digunakan untuk paket.']);
        }

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        try {
            $category->delete();
        } catch (QueryException $exception) {
            if (! $exception instanceof ForeignKeyConstraintViolationException
                && ! str_contains($exception->getPrevious()?->getMessage() ?? '', 'FOREIGN KEY constraint failed')) {
                throw $exception;
            }

            return redirect()
                ->route('admin.categories.index')
                ->withErrors([
                    'category' => 'Kategori masih memiliki produk. Pindahkan atau hapus produknya terlebih dahulu.',
                ]);
        }
    
        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}

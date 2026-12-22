<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\ForeignKeyConstraintViolationException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('sort_order')->orderBy('name')->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create(Request $request)
    {
        $product = new Product(['type' => $request->query('type') === 'package' ? 'package' : 'item']);

        return $this->form($product);
    }

    public function edit(Product $product)
    {
        return $this->form($product->load('items'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new Product());
    }

    public function update(Request $request, Product $product)
    {
        return $this->save($request, $product);
    }

    public function destroy(Request $request, Product $product)
    {
        $request->validate(['confirmed' => ['required', 'accepted']]);

        try {
            DB::transaction(function () use ($product) {
                $locked = Product::query()->lockForUpdate()->findOrFail($product->id);
                $locked->delete();
                DB::afterCommit(fn () => Storage::disk('public')->delete($locked->image_path));
            });
        } catch (QueryException $exception) {
            if (! $exception instanceof ForeignKeyConstraintViolationException
                && ! str_contains($exception->getPrevious()?->getMessage() ?? '', 'FOREIGN KEY constraint failed')) {
                throw $exception;
            }

            return back()->withErrors(['product' => 'Produk masih dipakai dalam paket. Keluarkan atau ganti produk tersebut di semua paket terkait.']);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function form(Product $product)
    {
        $categories = Category::where('name', '!=', Category::PACKAGE_NAME)->orderBy('sort_order')->orderBy('name')->get();
        $items = $product->type === 'package' ? Product::where('type', 'item')->orderBy('name')->get() : collect();

        return view('admin.products.create', compact('product', 'categories', 'items'));
    }

    private function save(Request $request, Product $product)
    {
        $type = $product->exists ? $product->type : $request->validate([
            'type' => ['required', Rule::in(['item', 'package'])],
        ])['type'];
        $isPackage = $type === 'package';
        $quantityRules = ['integer', 'min:1', 'max:4294967295'];
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:10000'],
            'daily_price' => ['required', 'integer', 'min:1', 'max:' . PHP_INT_MAX],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'hide_from_catalog' => ['required', 'boolean'],
            'image' => [$product->image_path ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        $rules += $isPackage ? [
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', ...$quantityRules],
        ] : [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->whereNot('name', Category::PACKAGE_NAME)],
            'minimum_quantity' => ['required', ...$quantityRules],
        ];

        $data = $request->validate($rules);
        $quantities = array_filter($data['quantities'] ?? [], fn ($quantity) => $quantity !== null);
        unset($data['image'], $data['hide_from_catalog'], $data['quantities']);

        if ($isPackage && $quantities === []) {
            throw ValidationException::withMessages(['quantities' => 'Masukkan jumlah untuk setidaknya satu barang.']);
        }

        $imagePath = $request->file('image')?->store('products', 'public');
        if ($imagePath === false) {
            throw ValidationException::withMessages(['image' => 'Foto gagal disimpan. Coba unggah kembali.']);
        }

        try {
            DB::transaction(function () use ($product, $type, $isPackage, $quantities, $data, $request, $imagePath) {
                $product = $product->exists ? Product::query()->lockForUpdate()->findOrFail($product->id) : $product;
                $oldImage = $product->image_path;

                if ($isPackage) {
                    $itemIds = Product::where('type', 'item')->whereIn('id', array_keys($quantities))->pluck('id');
                    if ($itemIds->count() !== count($quantities) || array_diff(array_keys($quantities), $itemIds->all())) {
                        throw ValidationException::withMessages(['quantities' => 'Isi paket hanya dapat menggunakan barang satuan yang terdaftar.']);
                    }

                    $category = Category::firstOrCreate(['name' => Category::PACKAGE_NAME], ['slug' => 'paket-event']);
                    $data['category_id'] = $category->id;
                    $data['minimum_quantity'] = 1;
                }

                if (! $product->exists) {
                    $data['slug'] = (Str::slug($data['name']) ?: 'produk') . '-' . Str::uuid();
                    $data['type'] = $type;
                }

                if ($imagePath) {
                    $data['image_path'] = $imagePath;
                }
                $data['is_active'] = ! $request->boolean('hide_from_catalog');

                $product->fill($data)->save();

                if ($isPackage) {
                    $product->items()->sync(array_map(fn ($quantity) => ['quantity' => $quantity], $quantities));
                }

                if ($imagePath && $oldImage) {
                    DB::afterCommit(fn () => Storage::disk('public')->delete($oldImage));
                }
            });
        } catch (ForeignKeyConstraintViolationException) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw ValidationException::withMessages([
                $isPackage ? 'quantities' : 'category_id' => 'Data terkait sudah berubah. Muat ulang formulir dan pilih kembali.',
            ]);
        } catch (Throwable $exception) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil disimpan.');
    }
}

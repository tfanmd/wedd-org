<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'type',
        'description',
        'daily_price',
        'minimum_quantity',
        'image_path',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'daily_price' => 'integer',
            'minimum_quantity' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function rentalUnit(): string
    {
        return $this->type === 'package' ? 'paket' : 'unit';
    }

    public function formattedPrice(): string
    {
        return 'Rp' . preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', (string) $this->daily_price);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'package_items',
            'package_id',
            'product_id'
        )
            ->withPivot('quantity')
            ->withTimestamps();
    }
    
    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'package_items',
            'product_id',
            'package_id'
        )
            ->withPivot('quantity')
            ->withTimestamps();
    }
}

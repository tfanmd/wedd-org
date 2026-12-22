<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'description', 'is_published', 'image_path'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}

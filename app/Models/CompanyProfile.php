<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'name',
        'introduction',
        'description',
        'service_area',
        'address',
        'whatsapp',
        'email',
        'hero_image',
    ];
    public function whatsappUrl(string $message): string
    {
        return 'https://wa.me/' . $this->whatsapp . '?text=' . rawurlencode($message);
    }
}

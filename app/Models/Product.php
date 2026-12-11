<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'category',
        'raw_description',
        'key_selling_points',
        'estimated_price',
        'media_assets',
        'status',
    ];

    protected $casts = [
        'estimated_price' => 'decimal:2',
        'media_assets' => 'array',
    ];

    public function affiliateLinks(): HasMany
    {
        return $this->hasMany(AffiliateLink::class);
    }

    public function contentGenerations(): HasMany
    {
        return $this->hasMany(ContentGeneration::class);
    }
}
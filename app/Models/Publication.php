<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    protected $fillable = [
        'content_generation_id',
        'account_id',
        'affiliate_link_id',
        'platform',
        'posted_url',
        'status',
        'views_count',
        'orders_count',
        'commission_earned',
        'published_at',
    ];

    protected $casts = [
        'commission_earned' => 'decimal:2',
        'published_at' => 'datetime',
    ];

    public function contentGeneration(): BelongsTo
    {
        return $this->belongsTo(ContentGeneration::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function affiliateLink(): BelongsTo
    {
        return $this->belongsTo(AffiliateLink::class);
    }
}
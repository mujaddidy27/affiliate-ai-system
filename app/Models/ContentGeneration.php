<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentGeneration extends Model
{
    protected $fillable = [
        'product_id',
        'ai_model',
        'hook_text',
        'voiceover_script',
        'caption_tiktok',
        'caption_shopee',
        'caption_tokopedia',
        'caption_facebook',
        'audio_path',
        'subtitle_path',
        'final_video_path',
        'status',
        'error_log',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }
}
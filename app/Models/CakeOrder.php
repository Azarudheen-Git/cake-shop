<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CakeOrder extends Model {
    protected $fillable = [
        'occasion', 'tiers', 'flavor', 'dietary', 'finish', 
        'color_theme', 'has_message', 'message_text', 'candles_count',
        'subtotal_paise', 'gst_paise', 'total_paise'
    ];

    protected $casts = [
        'tiers' => 'array',
        'has_message' => 'boolean',
    ];
}

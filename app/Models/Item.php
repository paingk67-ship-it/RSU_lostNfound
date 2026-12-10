<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    // Single place to change the category list (used by forms + validation).
    public const CATEGORIES = ['Electronics', 'Wallets & Cards', 'Bags', 'Keys', 'Books', 'Clothing', 'Other'];

    protected $fillable = [
        'user_id', 'type', 'name', 'category', 'description',
        'location', 'date', 'contact', 'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

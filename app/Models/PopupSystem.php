<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PopupSystem extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'package_amount_id',
        'title',
        'popup_type',
        'placement_url',
        'navigate_link',
        'audience_type',
        'status',
    ];

    public function packageAmount(): BelongsTo
    {
        return $this->belongsTo(PackageAmount::class);
    }
}

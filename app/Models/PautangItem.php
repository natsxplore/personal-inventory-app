<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PautangItem extends Model
{
    protected $fillable = [
        'pautang_id',
        'item_id',
        'item_name',
        'unit_price',
        'quantity',
        'line_total',
    ];

    public function pautang(): BelongsTo
    {
        return $this->belongsTo(Pautang::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}

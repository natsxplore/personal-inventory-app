<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PautangPayment extends Model
{
    protected $fillable = [
        'pautang_id',
        'amount',
        'paid_at',
        'note',
        'created_by',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function pautang(): BelongsTo
    {
        return $this->belongsTo(Pautang::class);
    }
}

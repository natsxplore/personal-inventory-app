<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pautang extends Model
{
    protected $fillable = [
        'customer_name',
        'total_amount',
        'paid_amount',
        'balance_amount',
        'status',
        'due_date',
        'note',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PautangItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PautangPayment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

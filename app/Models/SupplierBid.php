<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierBid extends Model
{
    use HasFactory;

    protected $fillable = [
        'tender_id',
        'supplier_id',
        'offered_price_per_unit',
        'delivery_estimation_days',
        'status',
    ];

    public function tender(): BelongsTo
    {
        return $this->belongsTo(SupplierTender::class, 'tender_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'rfq_id',
        'user_id',
        'po_internal_number',
        'po_document_path',
        'payment_status',
        'payment_proof_path',
        'term_of_payment',
        'production_status',
        'shipping_tracking_number',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rfq(): BelongsTo
    {
        return $this->belongsTo(Rfq::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(ComplaintTicket::class);
    }
}

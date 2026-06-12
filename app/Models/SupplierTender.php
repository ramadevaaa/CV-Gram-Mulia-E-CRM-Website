<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupplierTender extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_name',
        'required_quantity',
        'status',
        'due_date',
    ];

    public function bids(): HasMany
    {
        return $this->hasMany(SupplierBid::class, 'tender_id');
    }
}

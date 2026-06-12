<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RfqItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'rfq_id',
        'component_name',
        'manufacturing_process',
        'material_type',
        'dimension_length',
        'dimension_width',
        'dimension_height',
        'tolerance_level',
        'quantity',
        'design_file_path',
        'price_per_pcs',
        'additional_notes',
    ];

    public function rfq(): BelongsTo
    {
        return $this->belongsTo(Rfq::class);
    }
}

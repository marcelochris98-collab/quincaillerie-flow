<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryDetail extends Model
{
    protected $fillable = [
        'inventory_id', 'product_id',
        'theoretical_quantity', 'real_quantity', 'gap'
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getGapLabelAttribute(): string
    {
        if ($this->gap > 0) return '+' . $this->gap . ' (excédent)';
        if ($this->gap < 0) return $this->gap . ' (manquant)';
        return '✓ OK';
    }
}
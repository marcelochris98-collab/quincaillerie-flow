<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id', 'user_id', 'type', 'quantity', 'reason'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'entree' => '📥 Entrée',
            'sortie' => '📤 Sortie',
            'casse'  => '💔 Casse',
            default  => $this->type
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'entree' => 'green',
            'sortie' => 'blue',
            'casse'  => 'red',
            default  => 'gray'
        };
    }
}
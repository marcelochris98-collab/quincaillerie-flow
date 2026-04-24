<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'user_id', 'reference', 'status', 'notes', 'validated_at'
    ];

    protected $casts = [
        'validated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(InventoryDetail::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'brouillon' => '📝 Brouillon',
            'valide'    => '✅ Validé',
            default     => $this->status,
        };
    }

    public function getTotalGapAttribute(): int
    {
        return $this->details->sum('gap');
    }

    public function isValide(): bool
    {
        return $this->status === 'valide';
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'supplier_id', 'user_id', 'reference', 'status',
        'order_date', 'expected_date', 'received_date',
        'total_amount', 'notes'
    ];

    protected $casts = [
        'order_date'    => 'date',
        'expected_date' => 'date',
        'received_date' => 'date',
    ];

    // Relations
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function user()     { return $this->belongsTo(User::class); }
    public function details()  { return $this->hasMany(OrderDetail::class); }

    // Libellé statut
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'en_attente' => 'En attente',
            'confirmee'  => 'Confirmée',
            'recue'      => 'Reçue',
            'annulee'    => 'Annulée',
            default      => $this->status,
        };
    }

    // Couleur badge statut
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'en_attente' => 'yellow',
            'confirmee'  => 'blue',
            'recue'      => 'green',
            'annulee'    => 'red',
            default      => 'gray',
        };
    }

    // Générer référence unique
    public static function generateReference(): string
    {
        $last = self::latest()->first();
        $number = $last ? (intval(substr($last->reference, 4)) + 1) : 1;
        return 'CMD-' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
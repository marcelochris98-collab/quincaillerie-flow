<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'user_id', 'client_id', 'total_amount',
        'amount_paid', 'change_due', 'payment_mode'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function getPaymentLabelAttribute(): string
    {
        return match($this->payment_mode) {
            'cash'         => '💵 Espèces',
            'cheque'       => '🧾 Chèque',
            'orange_money' => '🟠 Orange Money',
            'mtn_money'    => '🟡 MTN Money',
            default        => $this->payment_mode
        };
    }
    public function returns()
{
    return $this->hasMany(SaleReturn::class);
}
}
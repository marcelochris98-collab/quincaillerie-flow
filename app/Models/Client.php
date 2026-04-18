<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['name', 'phone', 'type'];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function isFidele(): bool
    {
        return $this->type === 'fidele';
    }
}
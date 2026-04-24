<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Helpers de rôle ──────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCaissier(): bool
    {
        return $this->role === 'caissier';
    }

    public function isMagasinier(): bool
    {
        return $this->role === 'magasinier';
    }

    public function isComptable(): bool
    {
        return $this->role === 'comptable';
    }

    // Vérifier si l'utilisateur a un des rôles donnés
    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles);
    }

    // Label lisible du rôle
    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin'       => '👑 Administrateur',
            'caissier'    => '🧾 Caissier',
            'magasinier'  => '📦 Magasinier',
            'comptable'   => '📊 Comptable',
            default       => ucfirst($this->role),
        };
    }
}
<?php
// app/Models/User.php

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
        'role',         // ← Ajouter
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

    // ── Vérifier si l'utilisateur est admin ──
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // ── Vérifier si bibliothécaire ──
    public function isBibliothecaire(): bool
    {
        return $this->role === 'bibliothecaire';
    }
}
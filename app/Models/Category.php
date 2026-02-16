<?php
// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Champs autorisés pour la création/modification en masse
    protected $fillable = ['name', 'description'];

    // ── Relation : une catégorie a plusieurs livres ──
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
<?php
// app/Models/Book.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'description',
        'cover_image',
        'category_id',
        'quantity',
        'available_quantity',
        'publication_year',
        'publisher',
    ];

    // ── Relations ─────────────────────────────

    // Un livre appartient à une catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Un livre peut avoir plusieurs emprunts
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // Emprunts actifs seulement
    public function activeLoans()
    {
        return $this->hasMany(Loan::class)->where('status', 'en_cours');
    }

    // ── Accesseur : vérifier si disponible ────
    public function getIsAvailableAttribute(): bool
    {
        return $this->available_quantity > 0;
    }

    // ── Scope : recherche par titre/auteur/isbn ──
    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'LIKE', "%{$term}%")
              ->orWhere('author', 'LIKE', "%{$term}%")
              ->orWhere('isbn', 'LIKE', "%{$term}%");
        });
    }

    // ── Scope : livres disponibles ────────────
    public function scopeAvailable($query)
    {
        return $query->where('available_quantity', '>', 0);
    }
}
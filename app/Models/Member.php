<?php
// app/Models/Member.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'membership_number',
        'membership_date',
        'status',
    ];

    // Convertir automatiquement en objet Carbon (date)
    protected $casts = [
        'membership_date' => 'date',
    ];

    // ── Relations ─────────────────────────────

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans()
    {
        return $this->hasMany(Loan::class)->where('status', 'en_cours');
    }

    // ── Accesseur : nom complet ───────────────
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // ── Générer un numéro d'adhérent unique ───
    public static function generateMembershipNumber(): string
    {
        $last   = self::orderBy('id', 'desc')->first();
        $number = $last ? intval(substr($last->membership_number, 3)) + 1 : 1;

        return 'MEM' . str_pad($number, 5, '0', STR_PAD_LEFT);
        // Résultat : MEM00001, MEM00002, MEM00003...
    }
}
<?php
// app/Models/Loan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'member_id',
        'loan_date',
        'due_date',
        'return_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'loan_date'   => 'date',
        'due_date'    => 'date',
        'return_date' => 'date',
    ];

    // ── Relations ─────────────────────────────

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    // ── Accesseur : est en retard ? ───────────
    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'en_cours' && $this->due_date->isPast();
    }

    // ── Accesseur : jours de retard ───────────
    public function getOverdueDaysAttribute(): int
    {
        if (!$this->is_overdue) return 0;

        return $this->due_date->diffInDays(Carbon::now());
    }
}
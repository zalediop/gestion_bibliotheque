<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use App\Models\Category;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_books'      => Book::count(),
            'total_members'    => Member::where('status', 'actif')->count(),
            'active_loans'     => Loan::where('status', 'en_cours')->count(),
            'overdue_loans'    => Loan::where('status', 'en_cours')
                                     ->where('due_date', '<', Carbon::now())
                                     ->count(),
            'total_categories' => Category::count(),
            'available_books'  => Book::where('available_quantity', '>', 0)->count(),
        ];

        // 5 derniers emprunts
        $recent_loans = Loan::with(['book', 'member'])
            ->latest()
            ->take(5)
            ->get();

        // Emprunts en retard
        $overdue_loans = Loan::with(['book', 'member'])
            ->where('status', 'en_cours')
            ->where('due_date', '<', Carbon::now())
            ->get();

        return view('dashboard', compact('stats', 'recent_loans', 'overdue_loans'));
    }
}
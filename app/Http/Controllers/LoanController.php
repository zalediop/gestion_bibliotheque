<?php
// app/Http/Controllers/LoanController.php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['book', 'member']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->whereHas('book', fn($sub) =>
                    $sub->where('title', 'LIKE', "%{$term}%")
                )->orWhereHas('member', fn($sub) =>
                    $sub->where('first_name', 'LIKE', "%{$term}%")
                        ->orWhere('last_name', 'LIKE', "%{$term}%")
                );
            });
        }

        $loans = $query->latest()->paginate(15);

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $books   = Book::available()->get();
        $members = Member::where('status', 'actif')->get();

        return view('loans.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'   => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'due_date'  => 'required|date|after:today',
            'notes'     => 'nullable|string',
        ]);

        // Vérifier la disponibilité
        $book = Book::findOrFail($validated['book_id']);
        if ($book->available_quantity <= 0) {
            return back()->withInput()
                ->with('error', 'Ce livre n\'est plus disponible.');
        }

        // Vérifier la limite d'emprunts (max 3)
        $member = Member::findOrFail($validated['member_id']);
        if ($member->activeLoans()->count() >= 3) {
            return back()->withInput()
                ->with('error', 'Ce membre a atteint la limite de 3 emprunts.');
        }

        // Créer l'emprunt
        $validated['loan_date'] = Carbon::now();
        $validated['status']    = 'en_cours';
        Loan::create($validated);

        // Décrémenter le stock
        $book->decrement('available_quantity');

        return redirect()
            ->route('loans.index')
            ->with('success', 'Emprunt enregistré !');
    }

    public function show(Loan $loan)
    {
        $loan->load(['book', 'member']);
        return view('loans.show', compact('loan'));
    }

    /**
     * Retourner un livre
     */
    public function returnBook(Loan $loan)
    {
        if ($loan->status === 'retourne') {
            return back()->with('error', 'Déjà retourné.');
        }

        $loan->update([
            'return_date' => Carbon::now(),
            'status'      => 'retourne',
        ]);

        // Ré-incrémenter le stock
        $loan->book->increment('available_quantity');

        return back()->with('success', 'Livre retourné avec succès !');
    }
}
<?php
// app/Http/Controllers/BookController.php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Afficher la liste des livres
     * GET /books
     */
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Recherche
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filtre par catégorie
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filtre disponibilité
        if ($request->filled('available')) {
            $query->available();
        }

        $books      = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    /**
     * Afficher le formulaire de création
     * GET /books/create
     */
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Enregistrer un nouveau livre
     * POST /books
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'isbn'             => 'required|string|size:13|unique:books',
            'description'      => 'nullable|string',
            'cover_image'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category_id'      => 'required|exists:categories,id',
            'quantity'         => 'required|integer|min:1',
            'publication_year' => 'nullable|digits:4',
            'publisher'        => 'nullable|string|max:255',
        ]);

        // Quantité disponible = quantité totale au début
        $validated['available_quantity'] = $validated['quantity'];

        // Upload image de couverture
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        // Créer le livre en BDD
        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Livre ajouté avec succès !');
    }

    /**
     * Afficher un livre
     * GET /books/{book}
     */
    public function show(Book $book)
    {
        $book->load(['category', 'loans.member']);
        return view('books.show', compact('book'));
    }

    /**
     * Afficher le formulaire de modification
     * GET /books/{book}/edit
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Mettre à jour un livre
     * PUT /books/{book}
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'isbn'             => 'required|string|size:13|unique:books,isbn,' . $book->id,
            'description'      => 'nullable|string',
            'cover_image'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category_id'      => 'required|exists:categories,id',
            'quantity'         => 'required|integer|min:1',
            'publication_year' => 'nullable|digits:4',
            'publisher'        => 'nullable|string|max:255',
        ]);

        // Ajuster la quantité disponible
        $diff = $validated['quantity'] - $book->quantity;
        $validated['available_quantity'] = max(0, $book->available_quantity + $diff);

        // Nouvelle image ?
        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        $book->update($validated);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Livre mis à jour avec succès !');
    }

    /**
     * Supprimer un livre
     * DELETE /books/{book}
     */
    public function destroy(Book $book)
    {
        if ($book->activeLoans()->count() > 0) {
            return back()->with('error', 'Impossible : des emprunts sont en cours.');
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Livre supprimé avec succès !');
    }
}
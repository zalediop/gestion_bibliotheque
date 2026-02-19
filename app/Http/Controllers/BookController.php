<?php
// app/Http/Controllers/BookController.php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // ══ Liste des livres (tout le monde) ══
    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('available')) {
            $query->available();
        }

        $books      = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    // ══ Formulaire de création (admin seulement) ══
    public function create()
    {
        // Vérifier si admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    // ══ Enregistrer (admin seulement) ══
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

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

        $validated['available_quantity'] = $validated['quantity'];

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Livre ajouté avec succès !');
    }

    // ══ Détail d'un livre (tout le monde) ══
    public function show(Book $book)
    {
        $book->load(['category', 'loans.member']);
        return view('books.show', compact('book'));
    }

    // ══ Formulaire de modification (admin seulement) ══
    public function edit(Book $book)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    // ══ Mettre à jour (admin seulement) ══
    public function update(Request $request, Book $book)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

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

        $diff = $validated['quantity'] - $book->quantity;
        $validated['available_quantity'] = max(0, $book->available_quantity + $diff);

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

    // ══ Supprimer (admin seulement) ══
    public function destroy(Book $book)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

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
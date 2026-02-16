<!-- resources/views/books/index.blade.php -->
@extends('layouts.app')
@section('title', 'Gestion des livres')

@section('content')
    <!-- ── Barre d'actions ── -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Livres</h4>
            <small class="text-muted">{{ $books->total() }} livre(s) trouvé(s)</small>
        </div>
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Ajouter un livre
        </a>
    </div>

    <!-- ── Filtres ── -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('books.index') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control"
                           placeholder="Rechercher par titre, auteur, ISBN..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-2">
                        <input type="checkbox" name="available" value="1" class="form-check-input"
                               {{ request('available') ? 'checked' : '' }}>
                        <label class="form-check-label">Disponibles uniquement</label>
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-primary w-100">
                        <i class="bi bi-search"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Grille de livres ── -->
    <div class="row g-4">
        @forelse($books as $book)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    @if($book->cover_image)
                        <img src="{{ Storage::url($book->cover_image) }}"
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                             style="height: 200px;">
                            <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                        </div>
                    @endif

                    <div class="card-body">
                        <h6 class="card-title mb-1">{{ Str::limit($book->title, 30) }}</h6>
                        <p class="text-muted small mb-2">{{ $book->author }}</p>
                        <span class="badge bg-light text-dark">{{ $book->category->name }}</span>

                        <div class="mt-2">
                            @if($book->is_available)
                                <span class="badge bg-success">
                                    {{ $book->available_quantity }}/{{ $book->quantity }} dispo.
                                </span>
                            @else
                                <span class="badge bg-danger">Indisponible</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 d-flex gap-1">
                        <a href="{{ route('books.show', $book) }}"
                           class="btn btn-sm btn-outline-primary flex-fill">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('books.edit', $book) }}"
                           class="btn btn-sm btn-outline-warning flex-fill">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST"
                              onsubmit="return confirm('Supprimer ce livre ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                    <p class="mt-2">Aucun livre trouvé.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $books->withQueryString()->links() }}</div>
@endsection
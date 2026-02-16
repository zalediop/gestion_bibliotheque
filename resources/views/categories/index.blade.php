@extends('layouts.app')
@section('title', 'Gestion des catégories')

@section('content')

    <!-- ══ En-tête ══ -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="bi bi-tags"></i> Catégories</h4>
            <small class="text-muted">{{ $categories->total() }} catégorie(s)</small>
        </div>

        @if(auth()->user()->role === 'admin')
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="bi bi-plus-lg"></i> Nouvelle catégorie
            </button>
        @endif
    </div>

    <!-- ══ Tableau des catégories ══ -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Nombre de livres</th>
                        <th>Date de création</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>
                                <strong>
                                    <i class="bi bi-tag text-primary"></i>
                                    {{ $category->name }}
                                </strong>
                            </td>
                            <td>
                                <span class="text-muted">
                                    {{ $category->description ?? 'Aucune description' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-primary rounded-pill">
                                    {{ $category->books_count }} livre(s)
                                </span>
                            </td>
                            <td>{{ $category->created_at->format('d/m/Y') }}</td>

                            @if(auth()->user()->role === 'admin')
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- Bouton Modifier -->
                                        <button class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editCategoryModal{{ $category->id }}"
                                                title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <!-- Bouton Supprimer -->
                                        <form action="{{ route('categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Supprimer la catégorie « {{ $category->name }} » ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>

                        <!-- ══ Modal Modifier (un par catégorie) ══ -->
                        @if(auth()->user()->role === 'admin')
                            <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('categories.update', $category) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="bi bi-pencil"></i> Modifier : {{ $category->name }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Nom *</label>
                                                    <input type="text" name="name" class="form-control"
                                                           value="{{ $category->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Description</label>
                                                    <textarea name="description" class="form-control"
                                                              rows="3">{{ $category->description }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Annuler
                                                </button>
                                                <button type="submit" class="btn btn-warning">
                                                    <i class="bi bi-check-lg"></i> Mettre à jour
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif

                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">Aucune catégorie trouvée.</p>
                                @if(auth()->user()->role === 'admin')
                                    <button class="btn btn-primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#addCategoryModal">
                                        <i class="bi bi-plus"></i> Ajouter une catégorie
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">{{ $categories->links() }}</div>

    <!-- ══════════════════════════════════════════ -->
    <!-- MODAL : Ajouter une catégorie             -->
    <!-- ══════════════════════════════════════════ -->
    @if(auth()->user()->role === 'admin')
        <div class="modal fade" id="addCategoryModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-plus-circle"></i> Nouvelle catégorie
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Nom de la catégorie *</label>
                                <input type="text" name="name" class="form-control"
                                       placeholder="Ex: Roman, Science-Fiction..."
                                       required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3"
                                          placeholder="Description optionnelle..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Annuler
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Créer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

@endsection
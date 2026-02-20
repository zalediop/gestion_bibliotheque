@extends('layouts.app')
@section('title', 'Détail du livre')

@section('content')
    <div class="row">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">

                    @if($book->cover_image)
                        <img src="{{ Storage::url($book->cover_image) }}"
                             class="img-fluid rounded mb-3" style="max-height:300px;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center
                                    justify-content-center mb-3" style="height:200px;">
                            <i class="bi bi-book text-muted" style="font-size:4rem;"></i>
                        </div>
                    @endif

                    <h4>{{ $book->title }}</h4>
                    <p class="text-muted mb-2">{{ $book->author }}</p>
                    <span class="badge bg-primary">{{ $book->category->name }}</span>

                    <div class="mt-2">
                        @if($book->is_available)
                            <span class="badge bg-success fs-6">
                                {{ $book->available_quantity }}/{{ $book->quantity }} disponible(s)
                            </span>
                        @else
                            <span class="badge bg-danger fs-6">Indisponible</span>
                        @endif
                    </div>

                    <hr>

                    <table class="table table-borderless text-start mb-0">
                        <tr>
                            <th class="text-muted">ISBN</th>
                            <td><code>{{ $book->isbn }}</code></td>
                        </tr>
                        <tr>
                            <th class="text-muted">Éditeur</th>
                            <td>{{ $book->publisher ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Année</th>
                            <td>{{ $book->publication_year ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Quantité</th>
                            <td>{{ $book->quantity }} exemplaire(s)</td>
                        </tr>
                    </table>

                    @if($book->description)
                        <hr>
                        <p class="text-muted small text-start mb-0">
                            <strong>Description :</strong><br>
                            {{ $book->description }}
                        </p>
                    @endif

                    <hr>

                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce livre ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="bi bi-clock-history"></i> Historique des emprunts
                    </h6>
                    <span class="badge bg-primary">
                        {{ $book->loans->count() }} emprunt(s)
                    </span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Membre</th>
                                <th>Date emprunt</th>
                                <th>Retour prévu</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($book->loans->sortByDesc('created_at') as $loan)
                                <tr>
                                    <td>{{ $loan->id }}</td>
                                    <td>{{ $loan->member->full_name ?? 'N/A' }}</td>
                                    <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                                    <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                                    <td>
                                        @if($loan->status === 'en_cours')
                                            <span class="badge bg-warning text-dark">En cours</span>
                                        @elseif($loan->status === 'retourne')
                                            <span class="badge bg-success">Retourné</span>
                                        @else
                                            <span class="badge bg-danger">En retard</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($loan->status !== 'retourne')
                                            <form action="{{ route('loans.return', $loan) }}" method="POST"
                                                  onsubmit="return confirm('Confirmer le retour ?')">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-success">
                                                    <i class="bi bi-check-lg"></i> Retourner
                                                </button>
                                            </form>
                                        @else
                                            <small class="text-muted">
                                                {{ $loan->return_date->format('d/m/Y') }}
                                            </small>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Aucun emprunt pour ce livre.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
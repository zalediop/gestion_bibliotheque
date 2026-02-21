@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')

    <!-- ══ Statistiques ══ -->
    <div class="row g-4 mb-4">
        <div class="col-md-4 col-lg-2">
            <div class="stat-card text-center">
                <div class="icon bg-primary bg-opacity-10 text-primary mx-auto mb-2">
                    <i class="bi bi-book"></i>
                </div>
                <h3 class="mb-0">{{ $stats['total_books'] }}</h3>
                <small class="text-muted">Livres</small>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card text-center">
                <div class="icon bg-success bg-opacity-10 text-success mx-auto mb-2">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h3 class="mb-0">{{ $stats['available_books'] }}</h3>
                <small class="text-muted">Disponibles</small>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card text-center">
                <div class="icon bg-info bg-opacity-10 text-info mx-auto mb-2">
                    <i class="bi bi-people"></i>
                </div>
                <h3 class="mb-0">{{ $stats['total_members'] }}</h3>
                <small class="text-muted">Membres actifs</small>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card text-center">
                <div class="icon bg-warning bg-opacity-10 text-warning mx-auto mb-2">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
                <h3 class="mb-0">{{ $stats['active_loans'] }}</h3>
                <small class="text-muted">Emprunts actifs</small>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card text-center">
                <div class="icon bg-danger bg-opacity-10 text-danger mx-auto mb-2">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h3 class="mb-0">{{ $stats['overdue_loans'] }}</h3>
                <small class="text-muted">En retard</small>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card text-center">
                <div class="icon bg-secondary bg-opacity-10 text-secondary mx-auto mb-2">
                    <i class="bi bi-tags"></i>
                </div>
                <h3 class="mb-0">{{ $stats['total_categories'] }}</h3>
                <small class="text-muted">Catégories</small>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- ══ Emprunts récents ══ -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-clock-history"></i> Emprunts récents</h6>
                    <a href="{{ route('loans.index') }}" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Livre</th>
                                <th>Membre</th>
                                <th>Date retour</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_loans as $loan)
                                <tr>
                                    <td>{{ Str::limit($loan->book->title ?? 'N/A', 25) }}</td>
                                    <td>{{ $loan->member->full_name ?? 'N/A' }}</td>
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        <i class="bi bi-inbox"></i> Aucun emprunt pour le moment.
                                        <br>
                                        <a href="{{ route('loans.create') }}" class="btn btn-sm btn-primary mt-2">
                                            <i class="bi bi-plus"></i> Créer un emprunt
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ══ Emprunts en retard ══ -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm border-start border-danger border-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0 text-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i> Emprunts en retard
                    </h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($overdue_loans as $loan)
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>{{ $loan->book->title ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">
                                            {{ $loan->member->full_name ?? 'N/A' }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-danger">
                                            {{ $loan->overdue_days }} jour(s)
                                        </span>
                                        <form action="{{ route('loans.return', $loan) }}"
                                              method="POST" class="mt-1">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-check"></i> Retourner
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-3">
                                <i class="bi bi-check-circle text-success" style="font-size:1.5rem;"></i>
                                <p class="mb-0 mt-1">Aucun retard !</p>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <!-- ══ Accès rapide ══ -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-lightning"></i> Accès rapide</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('loans.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Nouvel emprunt
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('books.create') }}" class="btn btn-success">
                                <i class="bi bi-book"></i> Ajouter un livre
                            </a>
                            <a href="{{ route('members.create') }}" class="btn btn-info text-white">
                                <i class="bi bi-person-plus"></i> Nouveau membre
                            </a>
                        @endif
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-search"></i> Rechercher un livre
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
<!-- resources/views/loans/index.blade.php -->
@extends('layouts.app')
@section('title', 'Gestion des emprunts')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Emprunts</h4>
        <a href="{{ route('loans.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nouvel emprunt
        </a>
    </div>

    <!-- Filtres -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('loans.index') }}" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control"
                           placeholder="Rechercher par livre ou membre..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="en_cours" {{ request('status') === 'en_cours' ? 'selected' : '' }}>
                            En cours
                        </option>
                        <option value="retourne" {{ request('status') === 'retourne' ? 'selected' : '' }}>
                            Retourné
                        </option>
                        <option value="en_retard" {{ request('status') === 'en_retard' ? 'selected' : '' }}>
                            En retard
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-primary w-100">
                        <i class="bi bi-search"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Livre</th>
                        <th>Membre</th>
                        <th>Date emprunt</th>
                        <th>Date retour prévue</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                        <tr class="{{ $loan->is_overdue ? 'table-danger' : '' }}">
                            <td>{{ $loan->id }}</td>
                            <td>
                                <strong>{{ Str::limit($loan->book->title, 30) }}</strong><br>
                                <small class="text-muted">{{ $loan->book->author }}</small>
                            </td>
                            <td>{{ $loan->member->full_name }}</td>
                            <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                            <td>
                                {{ $loan->due_date->format('d/m/Y') }}
                                @if($loan->is_overdue)
                                    <br><small class="text-danger fw-bold">
                                        {{ $loan->overdue_days }} jour(s) de retard
                                    </small>
                                @endif
                            </td>
                            <td>
                                @switch($loan->status)
                                    @case('en_cours')
                                        <span class="badge bg-warning text-dark">En cours</span>
                                        @break
                                    @case('retourne')
                                        <span class="badge bg-success">Retourné</span>
                                        @break
                                    @case('en_retard')
                                        <span class="badge bg-danger">En retard</span>
                                        @break
                                @endswitch
                            </td>
                            <td>
                                @if($loan->status === 'en_cours' || $loan->status === 'en_retard')
                                    <form action="{{ route('loans.return', $loan) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Confirmer le retour ?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-success">
                                            <i class="bi bi-check-lg"></i> Retourner
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">
                                        Retourné le {{ $loan->return_date->format('d/m/Y') }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Aucun emprunt trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $loans->withQueryString()->links() }}</div>
@endsection
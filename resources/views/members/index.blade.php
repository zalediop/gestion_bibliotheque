@extends('layouts.app')
@section('title', 'Gestion des membres')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="bi bi-people"></i> Membres</h4>
            <small class="text-muted">{{ $members->total() }} membre(s)</small>
        </div>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('members.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Nouveau membre
            </a>
        @endif
    </div>

    <!-- Filtres -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('members.index') }}" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control"
                           placeholder="Rechercher par nom, email, N° adhérent..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="actif" {{ request('status') === 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="inactif" {{ request('status') === 'inactif' ? 'selected' : '' }}>Inactif</option>
                        <option value="suspendu" {{ request('status') === 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-primary w-100">
                        <i class="bi bi-search"></i> Rechercher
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
                        <th>N° Adhérent</th>
                        <th>Nom complet</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Emprunts actifs</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td><code>{{ $member->membership_number }}</code></td>
                            <td><strong>{{ $member->full_name }}</strong></td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone ?? '—' }}</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ $member->active_loans_count }} emprunt(s)
                                </span>
                            </td>
                            <td>
                                @if($member->status === 'actif')
                                    <span class="badge bg-success">Actif</span>
                                @elseif($member->status === 'inactif')
                                    <span class="badge bg-secondary">Inactif</span>
                                @else
                                    <span class="badge bg-danger">Suspendu</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('members.show', $member) }}"
                                       class="btn btn-sm btn-outline-primary" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('members.edit', $member) }}"
                                           class="btn btn-sm btn-outline-warning" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('members.destroy', $member) }}" method="POST"
                                              onsubmit="return confirm('Supprimer ce membre ?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Aucun membre trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $members->withQueryString()->links() }}</div>
@endsection
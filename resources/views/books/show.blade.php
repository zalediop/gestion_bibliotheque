@extends('layouts.app')
@section('title', 'Détail du membre')

@section('content')
    <div class="row">

        <!-- ══ Colonne gauche : Infos du membre ══ -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">

                    <!-- Avatar -->
                    <div class="rounded-circle bg-info text-white d-flex align-items-center
                                justify-content-center mx-auto mb-3"
                         style="width:80px; height:80px; font-size:2rem;">
                        {{ strtoupper(substr($member->first_name, 0, 1) . substr($member->last_name, 0, 1)) }}
                    </div>

                    <!-- Nom -->
                    <h4>{{ $member->full_name }}</h4>
                    <code class="fs-6">{{ $member->membership_number }}</code>

                    <!-- Statut -->
                    <div class="mt-2 mb-3">
                        @if($member->status === 'actif')
                            <span class="badge bg-success fs-6">
                                <i class="bi bi-check-circle"></i> Actif
                            </span>
                        @elseif($member->status === 'inactif')
                            <span class="badge bg-secondary fs-6">
                                <i class="bi bi-pause-circle"></i> Inactif
                            </span>
                        @else
                            <span class="badge bg-danger fs-6">
                                <i class="bi bi-x-circle"></i> Suspendu
                            </span>
                        @endif
                    </div>

                    <hr>

                    <!-- Informations détaillées -->
                    <table class="table table-borderless text-start mb-0">
                        <tr>
                            <th class="text-muted" style="width:40%;">
                                <i class="bi bi-envelope"></i> Email
                            </th>
                            <td>{{ $member->email }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">
                                <i class="bi bi-phone"></i> Téléphone
                            </th>
                            <td>{{ $member->phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">
                                <i class="bi bi-geo-alt"></i> Adresse
                            </th>
                            <td>{{ $member->address ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">
                                <i class="bi bi-calendar"></i> Inscrit le
                            </th>
                            <td>{{ $member->membership_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">
                                <i class="bi bi-book"></i> Emprunts actifs
                            </th>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ $member->activeLoans->count() }} emprunt(s)
                                </span>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <!-- Boutons d'action -->
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('members.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('members.edit', $member) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            <form action="{{ route('members.destroy', $member) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce membre ?')">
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

        <!-- ══ Colonne droite : Historique des emprunts ══ -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="bi bi-clock-history"></i> Historique des emprunts
                    </h6>
                    <span class="badge bg-primary">
                        {{ $member->loans->count() }} total
                    </span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Livre</th>
                                <th>Date emprunt</th>
                                <th>Retour prévu</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($member->loans->sortByDesc('created_at') as $loan)
                                <tr class="{{ $loan->is_overdue ? 'table-danger' : '' }}">
                                    <td>{{ $loan->id }}</td>
                                    <td>
                                        <strong>{{ $loan->book->title ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">{{ $loan->book->author ?? '' }}</small>
                                    </td>
                                    <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                                    <td>
                                        {{ $loan->due_date->format('d/m/Y') }}
                                        @if($loan->is_overdue)
                                            <br>
                                            <small class="text-danger fw-bold">
                                                {{ $loan->overdue_days }} jour(s) de retard
                                            </small>
                                        @endif
                                    </td>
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
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-2">Aucun emprunt pour ce membre.</p>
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
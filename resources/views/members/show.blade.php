@extends('layouts.app')
@section('title', 'Détail du membre')

@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-info text-white d-flex align-items-center
                                justify-content-center mx-auto mb-3"
                         style="width:80px; height:80px; font-size:2rem;">
                        {{ strtoupper(substr($member->first_name, 0, 1) . substr($member->last_name, 0, 1)) }}
                    </div>
                    <h5>{{ $member->full_name }}</h5>
                    <code>{{ $member->membership_number }}</code>
                    <div class="mt-2">
                        @if($member->status === 'actif')
                            <span class="badge bg-success">Actif</span>
                        @elseif($member->status === 'inactif')
                            <span class="badge bg-secondary">Inactif</span>
                        @else
                            <span class="badge bg-danger">Suspendu</span>
                        @endif
                    </div>
                    <hr>
                    <p class="text-muted mb-1"><i class="bi bi-envelope"></i> {{ $member->email }}</p>
                    <p class="text-muted mb-1"><i class="bi bi-phone"></i> {{ $member->phone ?? '—' }}</p>
                    <p class="text-muted mb-1"><i class="bi bi-geo-alt"></i> {{ $member->address ?? '—' }}</p>
                    <p class="text-muted"><i class="bi bi-calendar"></i> Inscrit le {{ $member->membership_date->format('d/m/Y') }}</p>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('members.edit', $member) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Modifier
                        </a>
                    @endif
                    <a href="{{ route('members.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-clock-history"></i> Historique des emprunts</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Livre</th>
                                <th>Date emprunt</th>
                                <th>Date retour prévue</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($member->loans as $loan)
                                <tr>
                                    <td>{{ $loan->book->title ?? 'N/A' }}</td>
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        Aucun emprunt.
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
@extends('layouts.app')
@section('title', 'Détail de l\'emprunt')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Emprunt #{{ $loan->id }}</h5>
                    <a href="{{ route('loans.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th class="text-muted">Livre</th>
                            <td>{{ $loan->book->title ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Membre</th>
                            <td>{{ $loan->member->full_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Date emprunt</th>
                            <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Retour prévu</th>
                            <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Statut</th>
                            <td>
                                @if($loan->status === 'en_cours')
                                    <span class="badge bg-warning text-dark">En cours</span>
                                @elseif($loan->status === 'retourne')
                                    <span class="badge bg-success">Retourné le {{ $loan->return_date->format('d/m/Y') }}</span>
                                @else
                                    <span class="badge bg-danger">En retard ({{ $loan->overdue_days }} jours)</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Notes</th>
                            <td>{{ $loan->notes ?? '—' }}</td>
                        </tr>
                    </table>

                    @if($loan->status !== 'retourne')
                        <hr>
                        <form action="{{ route('loans.return', $loan) }}" method="POST"
                              onsubmit="return confirm('Confirmer le retour ?')">
                            @csrf @method('PATCH')
                            <button class="btn btn-success w-100">
                                <i class="bi bi-check-lg"></i> Marquer comme retourné
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')
@section('title', 'Détail utilisateur')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-person-circle"></i> Profil</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Modifier
                        </a>
                        <a href="{{ route('users.index') }}" class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body text-center">

                    <!-- Avatar -->
                    <div class="rounded-circle bg-primary text-white d-flex
                                align-items-center justify-content-center mx-auto mb-3"
                         style="width:80px; height:80px; font-size:2rem;">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>

                    <h4>{{ $user->name }}</h4>

                    @if($user->role === 'admin')
                        <span class="badge bg-danger fs-6">
                            <i class="bi bi-shield-lock"></i> Administrateur
                        </span>
                    @else
                        <span class="badge bg-info fs-6">
                            <i class="bi bi-person"></i> Bibliothécaire
                        </span>
                    @endif

                    <hr>

                    <table class="table table-borderless text-start">
                        <tr>
                            <th class="text-muted" style="width:40%;">
                                <i class="bi bi-envelope"></i> Email
                            </th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">
                                <i class="bi bi-shield"></i> Rôle
                            </th>
                            <td>{{ ucfirst($user->role) }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">
                                <i class="bi bi-calendar"></i> Créé le
                            </th>
                            <td>{{ $user->created_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">
                                <i class="bi bi-clock"></i> Modifié le
                            </th>
                            <td>{{ $user->updated_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                    </table>

                    @if($user->id !== auth()->id())
                        <hr>
                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                              onsubmit="return confirm('Supprimer {{ $user->name }} ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger">
                                <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
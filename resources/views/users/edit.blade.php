@extends('layouts.app')
@section('title', 'Modifier l\'utilisateur')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Modifier : {{ $user->name }}
                    </h5>
                    <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-info' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Nom -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nom complet <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rôle -->
                        <div class="mb-3">
                            <label for="role" class="form-label">
                                Rôle <span class="text-danger">*</span>
                            </label>
                            <select name="role" id="role"
                                    class="form-select @error('role') is-invalid @enderror"
                                    required
                                    @if($user->id === auth()->id()) disabled @endif>
                                <option value="bibliothecaire"
                                    {{ old('role', $user->role) === 'bibliothecaire' ? 'selected' : '' }}>
                                    📚 Bibliothécaire
                                </option>
                                <option value="admin"
                                    {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                    🔒 Administrateur
                                </option>
                            </select>
                            @if($user->id === auth()->id())
                                <input type="hidden" name="role" value="{{ $user->role }}">
                                <small class="text-warning">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    Vous ne pouvez pas changer votre propre rôle.
                                </small>
                            @endif
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Nouveau mot de passe
                                <small class="text-muted">(laisser vide pour ne pas changer)</small>
                            </label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Nouveau mot de passe...">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirmation -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Confirmer le nouveau mot de passe
                            </label>
                            <input type="password" name="password_confirmation"
                                   id="password_confirmation" class="form-control"
                                   placeholder="Répéter...">
                        </div>

                        <!-- Info -->
                        <div class="alert alert-light mb-3">
                            <small>
                                <i class="bi bi-info-circle"></i>
                                Créé le : <strong>{{ $user->created_at->format('d/m/Y à H:i') }}</strong><br>
                                Modifié le : <strong>{{ $user->updated_at->format('d/m/Y à H:i') }}</strong>
                            </small>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-lg"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
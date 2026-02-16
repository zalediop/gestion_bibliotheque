@extends('layouts.app')
@section('title', 'Modifier le membre')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Modifier : {{ $member->full_name }}
                    </h5>
                    <code>{{ $member->membership_number }}</code>
                </div>
                <div class="card-body">
                    <form action="{{ route('members.update', $member) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">

                            <!-- Prénom -->
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">
                                    Prénom <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="first_name" id="first_name"
                                       class="form-control @error('first_name') is-invalid @enderror"
                                       value="{{ old('first_name', $member->first_name) }}"
                                       required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nom -->
                            <div class="col-md-6">
                                <label for="last_name" class="form-label">
                                    Nom <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="last_name" id="last_name"
                                       class="form-control @error('last_name') is-invalid @enderror"
                                       value="{{ old('last_name', $member->last_name) }}"
                                       required>
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $member->email) }}"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Téléphone -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Téléphone</label>
                                <input type="text" name="phone" id="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', $member->phone) }}"
                                       placeholder="Ex: 06 12 34 56 78">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Adresse -->
                            <div class="col-12">
                                <label for="address" class="form-label">Adresse</label>
                                <textarea name="address" id="address"
                                          class="form-control @error('address') is-invalid @enderror"
                                          rows="2"
                                          placeholder="Adresse complète...">{{ old('address', $member->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Statut -->
                            <div class="col-12">
                                <label for="status" class="form-label">
                                    Statut <span class="text-danger">*</span>
                                </label>
                                <select name="status" id="status"
                                        class="form-select @error('status') is-invalid @enderror"
                                        required>
                                    <option value="actif"
                                        {{ old('status', $member->status) === 'actif' ? 'selected' : '' }}>
                                        ✅ Actif
                                    </option>
                                    <option value="inactif"
                                        {{ old('status', $member->status) === 'inactif' ? 'selected' : '' }}>
                                        ⏸️ Inactif
                                    </option>
                                    <option value="suspendu"
                                        {{ old('status', $member->status) === 'suspendu' ? 'selected' : '' }}>
                                        🚫 Suspendu
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <!-- Alerte si le membre a des emprunts actifs et qu'on veut le suspendre -->
                                @if($member->activeLoans->count() > 0)
                                    <div class="alert alert-warning mt-2 mb-0 py-2">
                                        <small>
                                            <i class="bi bi-exclamation-triangle"></i>
                                            Ce membre a <strong>{{ $member->activeLoans->count() }}</strong>
                                            emprunt(s) en cours.
                                        </small>
                                    </div>
                                @endif
                            </div>

                        </div>

                        <!-- Infos supplémentaires -->
                        <div class="alert alert-light mt-3 mb-0">
                            <small>
                                <i class="bi bi-info-circle"></i>
                                N° Adhérent : <strong>{{ $member->membership_number }}</strong><br>
                                Inscrit le : <strong>{{ $member->membership_date->format('d/m/Y') }}</strong><br>
                                Dernière modification : <strong>{{ $member->updated_at->format('d/m/Y à H:i') }}</strong>
                            </small>
                        </div>

                        <hr>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('members.show', $member) }}" class="btn btn-secondary">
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
<!-- resources/views/loans/create.blade.php -->
@extends('layouts.app')
@section('title', 'Nouvel emprunt')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-arrow-right-circle"></i> Nouvel emprunt</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('loans.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Membre *</label>
                            <select name="member_id"
                                    class="form-select @error('member_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner un membre --</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}"
                                        {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->full_name }} ({{ $member->membership_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Livre *</label>
                            <select name="book_id"
                                    class="form-select @error('book_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner un livre --</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}"
                                        {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                        {{ $book->title }} — {{ $book->author }}
                                        ({{ $book->available_quantity }} dispo.)
                                    </option>
                                @endforeach
                            </select>
                            @error('book_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date de retour prévue *</label>
                            <input type="date" name="due_date"
                                   class="form-control @error('due_date') is-invalid @enderror"
                                   value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}"
                                   min="{{ now()->addDay()->format('Y-m-d') }}" required>
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control"
                                      rows="2">{{ old('notes') }}</textarea>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('loans.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Enregistrer l'emprunt
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
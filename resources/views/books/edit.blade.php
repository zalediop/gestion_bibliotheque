@extends('layouts.app')
@section('title', 'Modifier le livre')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Modifier : {{ $book->title }}
                    </h5>
                    <code>ISBN : {{ $book->isbn }}</code>
                </div>
                <div class="card-body">
                    <form action="{{ route('books.update', $book) }}" method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Titre -->
                            <div class="col-md-8">
                                <label class="form-label">Titre *</label>
                                <input type="text" name="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $book->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ISBN -->
                            <div class="col-md-4">
                                <label class="form-label">ISBN (13 chiffres) *</label>
                                <input type="text" name="isbn"
                                       class="form-control @error('isbn') is-invalid @enderror"
                                       value="{{ old('isbn', $book->isbn) }}" maxlength="13" required>
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Auteur -->
                            <div class="col-md-6">
                                <label class="form-label">Auteur *</label>
                                <input type="text" name="author"
                                       class="form-control @error('author') is-invalid @enderror"
                                       value="{{ old('author', $book->author) }}" required>
                                @error('author')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Catégorie -->
                            <div class="col-md-6">
                                <label class="form-label">Catégorie *</label>
                                <select name="category_id"
                                        class="form-select @error('category_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Éditeur -->
                            <div class="col-md-4">
                                <label class="form-label">Éditeur</label>
                                <input type="text" name="publisher" class="form-control"
                                       value="{{ old('publisher', $book->publisher) }}">
                            </div>

                            <!-- Année -->
                            <div class="col-md-4">
                                <label class="form-label">Année de publication</label>
                                <input type="number" name="publication_year" class="form-control"
                                       value="{{ old('publication_year', $book->publication_year) }}"
                                       min="1000" max="{{ date('Y') }}">
                            </div>

                            <!-- Quantité -->
                            <div class="col-md-4">
                                <label class="form-label">Quantité *</label>
                                <input type="number" name="quantity"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       value="{{ old('quantity', $book->quantity) }}" min="1" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    Actuellement : {{ $book->available_quantity }} disponible(s)
                                </small>
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control"
                                          rows="3">{{ old('description', $book->description) }}</textarea>
                            </div>

                            <!-- Image -->
                            <div class="col-12">
                                <label class="form-label">Image de couverture</label>

                                @if($book->cover_image)
                                    <div class="mb-2">
                                        <img src="{{ Storage::url($book->cover_image) }}"
                                             class="rounded" style="height:80px;">
                                        <small class="text-muted d-block">Image actuelle</small>
                                    </div>
                                @endif

                                <input type="file" name="cover_image"
                                       class="form-control @error('cover_image') is-invalid @enderror"
                                       accept="image/*">
                                <small class="text-muted">
                                    Laisser vide pour garder l'image actuelle
                                </small>
                                @error('cover_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-secondary">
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
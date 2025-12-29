@extends('layouts.app')

@section('title', 'Nuevo Libro - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="text-white">
            <i class="bi bi-book-fill"></i> Registrar Nuevo Libro
        </h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle"></i> Formulario de Registro
            </div>
            <div class="card-body">
                <form action="{{ route('libros.store') }}" method="POST">
                    @csrf

                    <!-- Título -->
                    <div class="mb-4">
                        <label for="titulo" class="form-label">
                            <i class="bi bi-card-text"></i> Título del Libro *
                        </label>
                        <input type="text" 
                               class="form-control @error('titulo') is-invalid @enderror" 
                               id="titulo" 
                               name="titulo" 
                               value="{{ old('titulo') }}"
                               placeholder="Ej: El Quijote de la Mancha"
                               required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- ISBN -->
                    <div class="mb-4">
                        <label for="isbn" class="form-label">
                            <i class="bi bi-upc"></i> ISBN *
                        </label>
                        <input type="text" 
                               class="form-control @error('isbn') is-invalid @enderror" 
                               id="isbn" 
                               name="isbn" 
                               value="{{ old('isbn') }}"
                               placeholder="Ej: 9781234567890"
                               required>
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Código único de 13 dígitos</small>
                    </div>

                    <!-- Páginas -->
                    <div class="mb-4">
                        <label for="paginas" class="form-label">
                            <i class="bi bi-file-text"></i> Número de Páginas *
                        </label>
                        <input type="number" 
                               class="form-control @error('paginas') is-invalid @enderror" 
                               id="paginas" 
                               name="paginas" 
                               value="{{ old('paginas') }}"
                               min="1"
                               placeholder="Ej: 350"
                               required>
                        @error('paginas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Editorial -->
                    <div class="mb-4">
                        <label for="editorial_id" class="form-label">
                            <i class="bi bi-building"></i> Editorial *
                        </label>
                        <select class="form-select @error('editorial_id') is-invalid @enderror" 
                                id="editorial_id" 
                                name="editorial_id" 
                                required>
                            <option value="">-- Selecciona una editorial --</option>
                            @foreach($editoriales as $editorial)
                                <option value="{{ $editorial->id }}" {{ old('editorial_id') == $editorial->id ? 'selected' : '' }}>
                                    {{ $editorial->nombre }} ({{ $editorial->pais }})
                                </option>
                            @endforeach
                        </select>
                        @error('editorial_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Autores (Múltiple) -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-people"></i> Autor(es) *
                        </label>
                        <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto; background-color: #f8f9fa;">
                            @foreach($autores as $autor)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="autores[]" 
                                           value="{{ $autor->id }}" 
                                           id="autor{{ $autor->id }}"
                                           {{ in_array($autor->id, old('autores', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="autor{{ $autor->id }}">
                                        <strong>{{ $autor->nombre_real }}</strong> 
                                        <span class="badge bg-info">{{ $autor->seudonimo->nombre_pluma }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('autores')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Selecciona uno o varios autores</small>
                    </div>

                    <!-- Botones -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('libros.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar Libro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
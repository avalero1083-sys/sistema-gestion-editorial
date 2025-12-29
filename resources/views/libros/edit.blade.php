@extends('layouts.app')

@section('title', 'Editar Libro - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="text-white">
            <i class="bi bi-pencil-square"></i> Editar Libro
        </h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil"></i> Formulario de Edición
            </div>
            <div class="card-body">
                <form action="{{ route('libros.update', $libro) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Título -->
                    <div class="mb-4">
                        <label for="titulo" class="form-label">
                            <i class="bi bi-card-text"></i> Título del Libro *
                        </label>
                        <input type="text" 
                               class="form-control @error('titulo') is-invalid @enderror" 
                               id="titulo" 
                               name="titulo" 
                               value="{{ old('titulo', $libro->titulo) }}"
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
                               value="{{ old('isbn', $libro->isbn) }}"
                               required>
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                               value="{{ old('paginas', $libro->paginas) }}"
                               min="1"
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
                                <option value="{{ $editorial->id }}" 
                                    {{ old('editorial_id', $libro->editorial_id) == $editorial->id ? 'selected' : '' }}>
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
                            @php
                                $autoresSeleccionados = old('autores', $libro->autores->pluck('id')->toArray());
                            @endphp
                            @foreach($autores as $autor)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="autores[]" 
                                           value="{{ $autor->id }}" 
                                           id="autor{{ $autor->id }}"
                                           {{ in_array($autor->id, $autoresSeleccionados) ? 'checked' : '' }}>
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
                    </div>

                    <!-- Botones -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('libros.show', $libro) }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Actualizar Libro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
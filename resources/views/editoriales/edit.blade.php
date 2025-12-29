@extends('layouts.app')

@section('title', 'Editar Editorial - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="text-white">
            <i class="bi bi-pencil-square"></i> Editar Editorial
        </h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 offset-lg-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil"></i> Formulario de Edición
            </div>
            <div class="card-body">
                <form action="{{ route('editoriales.update', $editorial) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nombre -->
                    <div class="mb-4">
                        <label for="nombre" class="form-label">
                            <i class="bi bi-building-fill"></i> Nombre de la Editorial *
                        </label>
                        <input type="text" 
                               class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" 
                               name="nombre" 
                               value="{{ old('nombre', $editorial->nombre) }}"
                               required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- País -->
                    <div class="mb-4">
                        <label for="pais" class="form-label">
                            <i class="bi bi-geo-alt-fill"></i> País *
                        </label>
                        <input type="text" 
                               class="form-control @error('pais') is-invalid @enderror" 
                               id="pais" 
                               name="pais" 
                               value="{{ old('pais', $editorial->pais) }}"
                               required>
                        @error('pais')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Botones -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('editoriales.show', $editorial) }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle"></i> Actualizar Editorial
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
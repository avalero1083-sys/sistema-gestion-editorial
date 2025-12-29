@extends('layouts.app')

@section('title', 'Nueva Editorial - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="text-white">
            <i class="bi bi-building"></i> Registrar Nueva Editorial
        </h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 offset-lg-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle"></i> Formulario de Registro
            </div>
            <div class="card-body">
                <form action="{{ route('editoriales.store') }}" method="POST">
                    @csrf

                    <!-- Nombre -->
                    <div class="mb-4">
                        <label for="nombre" class="form-label">
                            <i class="bi bi-building-fill"></i> Nombre de la Editorial *
                        </label>
                        <input type="text" 
                               class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" 
                               name="nombre" 
                               value="{{ old('nombre') }}"
                               placeholder="Ej: Penguin Random House"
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
                               value="{{ old('pais') }}"
                               placeholder="Ej: España"
                               required>
                        @error('pais')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Botones -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('editoriales.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Guardar Editorial
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
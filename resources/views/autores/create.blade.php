@extends('layouts.app')

@section('title', 'Nuevo Autor - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="text-white">
            <i class="bi bi-person-plus-fill"></i> Registrar Nuevo Autor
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
                <form action="{{ route('autores.store') }}" method="POST">
                    @csrf

                    <!-- Nombre Real -->
                    <div class="mb-4">
                        <label for="nombre_real" class="form-label">
                            <i class="bi bi-person-circle"></i> Nombre Real *
                        </label>
                        <input type="text" 
                               class="form-control @error('nombre_real') is-invalid @enderror" 
                               id="nombre_real" 
                               name="nombre_real" 
                               value="{{ old('nombre_real') }}"
                               placeholder="Ej: Gabriel García Márquez"
                               required>
                        @error('nombre_real')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Correo Electrónico *
                        </label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="Ej: autor@ejemplo.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Seudónimo -->
                    <div class="mb-4">
                        <label for="nombre_pluma" class="form-label">
                            <i class="bi bi-pen"></i> Seudónimo / Nombre Artístico *
                        </label>
                        <input type="text" 
                               class="form-control @error('nombre_pluma') is-invalid @enderror" 
                               id="nombre_pluma" 
                               name="nombre_pluma" 
                               value="{{ old('nombre_pluma') }}"
                               placeholder="Ej: Gabo"
                               required>
                        @error('nombre_pluma')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Nombre con el que publica sus obras</small>
                    </div>

                    <!-- Fecha de Registro -->
                    <div class="mb-4">
                        <label for="fecha_registro" class="form-label">
                            <i class="bi bi-calendar"></i> Fecha de Registro *
                        </label>
                        <input type="date" 
                               class="form-control @error('fecha_registro') is-invalid @enderror" 
                               id="fecha_registro" 
                               name="fecha_registro" 
                               value="{{ old('fecha_registro', date('Y-m-d')) }}"
                               required>
                        @error('fecha_registro')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Botones -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('autores.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> Guardar Autor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
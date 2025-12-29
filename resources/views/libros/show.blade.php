@extends('layouts.app')

@section('title', 'Ver Libro - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1 class="text-white">
            <i class="bi bi-book-fill"></i> Detalles del Libro
        </h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('libros.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
        <a href="{{ route('libros.edit', $libro) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Información del Libro
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="bi bi-book text-primary"></i> Título:</strong>
                    </div>
                    <div class="col-md-9">
                        <h4>{{ $libro->titulo }}</h4>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="bi bi-upc text-secondary"></i> ISBN:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="badge bg-secondary fs-6">{{ $libro->isbn }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="bi bi-file-text text-info"></i> Páginas:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $libro->paginas }} páginas
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="bi bi-building text-warning"></i> Editorial:</strong>
                    </div>
                    <div class="col-md-9">
                        <a href="{{ route('editoriales.show', $libro->editorial) }}">
                            {{ $libro->editorial->nombre }}
                        </a>
                        <span class="badge bg-light text-dark">{{ $libro->editorial->pais }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong><i class="bi bi-calendar text-success"></i> Fecha de Registro:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $libro->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people-fill"></i> Autores</span>
                <span class="badge bg-primary">{{ $libro->autores->count() }}</span>
            </div>
            <div class="card-body">
                @if($libro->autores->count() > 0)
                    <div class="row g-3">
                        @foreach($libro->autores as $autor)
                        <div class="col-md-6">
                            <div class="card h-100" style="background: linear-gradient(135deg, #e0f7fa 0%, #e1bee7 100%);">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="bi bi-person-circle"></i>
                                        {{ $autor->nombre_real }}
                                    </h5>
                                    <p class="card-text">
                                        <span class="badge bg-info">
                                            <i class="bi bi-pen"></i> {{ $autor->seudonimo->nombre_pluma }}
                                        </span>
                                    </p>
                                    <p class="card-text">
                                        <small><i class="bi bi-envelope"></i> {{ $autor->email }}</small>
                                    </p>
                                    <a href="{{ route('autores.show', $autor) }}" class="btn btn-sm btn-primary">
                                        Ver perfil <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-person-x" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-2">No hay autores asignados a este libro</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning-fill"></i> Acciones
            </div>
            <div class="card-body">
                <a href="{{ route('libros.edit', $libro) }}" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-pencil"></i> Editar Libro
                </a>
                
                <form action="{{ route('libros.destroy', $libro) }}" 
                      method="POST" 
                      onsubmit="return confirm('¿Estás seguro de eliminar este libro?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-trash"></i> Eliminar Libro
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Estadísticas
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h2 class="text-primary">{{ $libro->autores->count() }}</h2>
                    <p class="text-muted mb-0">Autores</p>
                </div>
                <hr>
                <div class="text-center">
                    <h2 class="text-success">{{ $libro->paginas }}</h2>
                    <p class="text-muted mb-0">Páginas</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Dashboard - Sistema de Libros')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <h1 class="text-white text-center mb-4">
            <i class="bi bi-speedometer2"></i> Dashboard
        </h1>
    </div>
</div>

<!-- Estadísticas -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="bi bi-person-fill" style="color: #4361ee;"></i>
            </div>
            <div class="stats-number">{{ $totalAutores }}</div>
            <div class="stats-label">AUTORES REGISTRADOS</div>
            <a href="{{ route('autores.index') }}" class="btn btn-primary btn-sm mt-3">
                Ver todos <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="bi bi-book-fill" style="color: #7209b7;"></i>
            </div>
            <div class="stats-number">{{ $totalLibros }}</div>
            <div class="stats-label">LIBROS PUBLICADOS</div>
            <a href="{{ route('libros.index') }}" class="btn btn-primary btn-sm mt-3">
                Ver todos <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="bi bi-building" style="color: #f72585;"></i>
            </div>
            <div class="stats-number">{{ $totalEditoriales }}</div>
            <div class="stats-label">EDITORIALES ASOCIADAS</div>
            <a href="{{ route('editoriales.index') }}" class="btn btn-primary btn-sm mt-3">
                Ver todas <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Libros Recientes -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history"></i> Libros Agregados Recientemente
            </div>
            <div class="card-body">
                @if($librosRecientes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>ISBN</th>
                                    <th>Editorial</th>
                                    <th>Autores</th>
                                    <th>Páginas</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($librosRecientes as $libro)
                                <tr>
                                    <td>
                                        <strong>{{ $libro->titulo }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $libro->isbn }}</span>
                                    </td>
                                    <td>
                                        <i class="bi bi-building"></i> {{ $libro->editorial->nombre }}
                                    </td>
                                    <td>
                                        @foreach($libro->autores as $autor)
                                            <span class="badge bg-info">
                                                {{ $autor->seudonimo->nombre_pluma }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <i class="bi bi-file-earmark-text"></i> {{ $libro->paginas }}
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $libro->created_at->format('d/m/Y') }}
                                        </small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">No hay libros registrados aún</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Acciones Rápidas -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning-fill"></i> Acciones Rápidas
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="{{ route('autores.create') }}" class="btn btn-success w-100 btn-lg">
                            <i class="bi bi-person-plus-fill"></i> Nuevo Autor
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('libros.create') }}" class="btn btn-primary w-100 btn-lg">
                            <i class="bi bi-book"></i> Nuevo Libro
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('editoriales.create') }}" class="btn btn-warning w-100 btn-lg">
                            <i class="bi bi-building"></i> Nueva Editorial
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Ver Editorial - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1 class="text-white">
            <i class="bi bi-building"></i> Detalles de la Editorial
        </h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('editoriales.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
        <a href="{{ route('editoriales.edit', $editorial) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Información de la Editorial
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-building-fill text-warning"></i> Nombre:</strong>
                    </div>
                    <div class="col-md-8">
                        <h5>{{ $editorial->nombre }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-geo-alt-fill text-danger"></i> País:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $editorial->pais }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-calendar-check text-success"></i> Fecha de Registro:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $editorial->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-book-fill"></i> Catálogo de Libros</span>
                <span class="badge bg-primary">{{ $editorial->libros->count() }}</span>
            </div>
            <div class="card-body">
                @if($editorial->libros->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>ISBN</th>
                                    <th>Autores</th>
                                    <th>Páginas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($editorial->libros as $libro)
                                <tr>
                                    <td>
                                        <i class="bi bi-book"></i>
                                        <strong>{{ $libro->titulo }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $libro->isbn }}</span>
                                    </td>
                                    <td>
                                        @foreach($libro->autores->take(2) as $autor)
                                            <span class="badge bg-info">{{ $autor->seudonimo->nombre_pluma }}</span>
                                        @endforeach
                                        @if($libro->autores->count() > 2)
                                            <span class="badge bg-secondary">+{{ $libro->autores->count() - 2 }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $libro->paginas }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-2">Esta editorial aún no tiene libros publicados</p>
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
                <a href="{{ route('editoriales.edit', $editorial) }}" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-pencil"></i> Editar Editorial
                </a>
                
                <form action="{{ route('editoriales.destroy', $editorial) }}" 
                      method="POST" 
                      onsubmit="return confirm('¿Estás seguro de eliminar esta editorial? También se eliminarán sus libros.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-trash"></i> Eliminar Editorial
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Estadísticas
            </div>
            <div class="card-body text-center">
                <h2 class="text-primary">{{ $editorial->libros->count() }}</h2>
                <p class="text-muted">Libros Publicados</p>
            </div>
        </div>
    </div>
</div>
@endsection
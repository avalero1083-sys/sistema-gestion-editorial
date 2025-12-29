@extends('layouts.app')

@section('title', 'Ver Autor - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1 class="text-white">
            <i class="bi bi-person-circle"></i> Detalles del Autor
        </h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('autores.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
        <a href="{{ route('autores.edit', $autor) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Información Personal
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-person-fill text-primary"></i> Nombre Real:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $autor->nombre_real }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-pen text-info"></i> Seudónimo:</strong>
                    </div>
                    <div class="col-md-8">
                        <span class="badge bg-info">{{ $autor->seudonimo->nombre_pluma }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-envelope text-danger"></i> Email:</strong>
                    </div>
                    <div class="col-md-8">
                        <a href="mailto:{{ $autor->email }}">{{ $autor->email }}</a>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-calendar text-success"></i> Fecha de Registro:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ \Carbon\Carbon::parse($autor->seudonimo->fecha_registro)->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-book-fill"></i> Libros Escritos</span>
                <span class="badge bg-primary">{{ $autor->libros->count() }}</span>
            </div>
            <div class="card-body">
                @if($autor->libros->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>ISBN</th>
                                    <th>Editorial</th>
                                    <th>Páginas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($autor->libros as $libro)
                                <tr>
                                    <td>
                                        <i class="bi bi-book"></i>
                                        <strong>{{ $libro->titulo }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $libro->isbn }}</span>
                                    </td>
                                    <td>
                                        <i class="bi bi-building"></i> {{ $libro->editorial->nombre }}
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
                        <p class="text-muted mt-2">Este autor aún no tiene libros registrados</p>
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
                <a href="{{ route('autores.edit', $autor) }}" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-pencil"></i> Editar Autor
                </a>
                
                <form action="{{ route('autores.destroy', $autor) }}" 
                      method="POST" 
                      onsubmit="return confirm('¿Estás seguro de eliminar este autor? También se eliminarán sus relaciones.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-trash"></i> Eliminar Autor
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Estadísticas
            </div>
            <div class="card-body text-center">
                <h2 class="text-primary">{{ $autor->libros->count() }}</h2>
                <p class="text-muted">Libros Publicados</p>
            </div>
        </div>
    </div>
</div>
@endsection
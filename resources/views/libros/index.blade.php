@extends('layouts.app')

@section('title', 'Libros - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1 class="text-white">
            <i class="bi bi-book-fill"></i> Gestión de Libros
        </h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('libros.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle-fill"></i> Nuevo Libro
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul"></i> Catálogo de Libros</span>
        <span class="badge bg-light text-dark">Total: {{ $libros->total() }}</span>
    </div>
    <div class="card-body">
        @if($libros->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Título</th>
                            <th width="15%">ISBN</th>
                            <th width="20%">Editorial</th>
                            <th width="15%">Autores</th>
                            <th width="5%" class="text-center">Págs</th>
                            <th width="10%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($libros as $libro)
                        <tr>
                            <td><strong>{{ $libro->id }}</strong></td>
                            <td>
                                <i class="bi bi-book text-primary"></i>
                                <strong>{{ Str::limit($libro->titulo, 50) }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $libro->isbn }}</span>
                            </td>
                            <td>
                                <i class="bi bi-building"></i> {{ Str::limit($libro->editorial->nombre, 30) }}
                            </td>
                            <td>
                                @foreach($libro->autores->take(2) as $autor)
                                    <span class="badge bg-info mb-1">
                                        {{ $autor->seudonimo->nombre_pluma }}
                                    </span>
                                @endforeach
                                @if($libro->autores->count() > 2)
                                    <span class="badge bg-secondary">+{{ $libro->autores->count() - 2 }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <small>{{ $libro->paginas }}</small>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('libros.show', $libro) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('libros.edit', $libro) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('libros.destroy', $libro) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este libro?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger" 
                                                title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="d-flex justify-content-center mt-4">
                {{ $libros->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-book-x" style="font-size: 5rem; color: #ccc;"></i>
                <h4 class="text-muted mt-3">No hay libros registrados</h4>
                <p class="text-muted">Comienza agregando tu primer libro</p>
                <a href="{{ route('libros.create') }}" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle-fill"></i> Crear Primer Libro
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
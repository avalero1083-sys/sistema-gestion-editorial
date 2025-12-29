***********@extends('layouts.app')

@section('title', 'Autores - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1 class="text-white">
            <i class="bi bi-people-fill"></i> Gestión de Autores
        </h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('autores.create') }}" class="btn btn-success btn-lg">
            <i class="bi bi-person-plus-fill"></i> Nuevo Autor
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul"></i> Lista de Autores</span>
        <span class="badge bg-light text-dark">Total: {{ $autores->total() }}</span>
    </div>
    <div class="card-body">
        @if($autores->count() > 0)[http://127.0.0.1:8000[http://127.0.0.1:8000[http://127.0.0.1:8000[http://127.0.0.1:8000[http://127.0.0.1:8000
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">Nombre Real</th>
                            <th width="20%">Seudónimo</th>
                            <th width="25%">Email</th>
                            <th width="10%" class="text-center">Libros</th>
                            <th width="15%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($autores as $autor)
                        <tr>
                            <td><strong>{{ $autor->id }}</strong></td>
                            <td>
                                <i class="bi bi-person-circle text-primary"></i>
                                <strong>{{ $autor->nombre_real }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <i class="bi bi-pen"></i> {{ $autor->seudonimo->nombre_pluma }}
                                </span>
                            </td>
                            <td>
                                <i class="bi bi-envelope"></i> {{ $autor->email }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">
                                    {{ $autor->libros->count() }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('autores.show', $autor) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('autores.edit', $autor) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('autores.destroy', $autor) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este autor?');">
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
                {{ $autores->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-person-x" style="font-size: 5rem; color: #ccc;"></i>
                <h4 class="text-muted mt-3">No hay autores registrados</h4>
                <p class="text-muted">Comienza agregando tu primer autor</p>
                <a href="{{ route('autores.create') }}" class="btn btn-success mt-3">
                    <i class="bi bi-person-plus-fill"></i> Crear Primer Autor
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
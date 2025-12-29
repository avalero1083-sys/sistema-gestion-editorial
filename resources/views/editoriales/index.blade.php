@extends('layouts.app')

@section('title', 'Editoriales - Sistema de Libros')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1 class="text-white">
            <i class="bi bi-building"></i> Gestión de Editoriales
        </h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('editoriales.create') }}" class="btn btn-warning btn-lg">
            <i class="bi bi-plus-circle-fill"></i> Nueva Editorial
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul"></i> Lista de Editoriales</span>
        <span class="badge bg-light text-dark">Total: {{ $editoriales->total() }}</span>
    </div>
    <div class="card-body">
        @if($editoriales->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="40%">Nombre</th>
                            <th width="25%">País</th>
                            <th width="15%" class="text-center">Libros Publicados</th>
                            <th width="15%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($editoriales as $editorial)
                        <tr>
                            <td><strong>{{ $editorial->id }}</strong></td>
                            <td>
                                <i class="bi bi-building-fill text-warning"></i>
                                <strong>{{ $editorial->nombre }}</strong>
                            </td>
                            <td>
                                <i class="bi bi-geo-alt-fill text-danger"></i> 
                                {{ $editorial->pais }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">
                                    {{ $editorial->libros_count }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('editoriales.show', $editorial) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('editoriales.edit', $editorial) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('editoriales.destroy', $editorial) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('¿Estás seguro de eliminar esta editorial?');">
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
                {{ $editoriales->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-building-x" style="font-size: 5rem; color: #ccc;"></i>
                <h4 class="text-muted mt-3">No hay editoriales registradas</h4>
                <p class="text-muted">Comienza agregando tu primera editorial</p>
                <a href="{{ route('editoriales.create') }}" class="btn btn-warning mt-3">
                    <i class="bi bi-plus-circle-fill"></i> Crear Primera Editorial
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
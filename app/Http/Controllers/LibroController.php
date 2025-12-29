<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Autor;
use App\Models\Editorial;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::with('editorial', 'autores')->paginate(10);
        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        $autores = Autor::with('seudonimo')->get();
        $editoriales = Editorial::all();
        return view('libros.create', compact('autores', 'editoriales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'isbn' => 'required|string|unique:libros,isbn',
            'paginas' => 'required|integer|min:1',
            'editorial_id' => 'required|exists:editorials,id',
            'autores' => 'required|array|min:1',
            'autores.*' => 'exists:autors,id'
        ]);

        $libro = Libro::create([
            'titulo' => $request->titulo,
            'isbn' => $request->isbn,
            'paginas' => $request->paginas,
            'editorial_id' => $request->editorial_id
        ]);

        $libro->autores()->attach($request->autores);

        return redirect()->route('libros.index')->with('success', 'Libro creado exitosamente');
    }

    public function show(Libro $libro)
    {
        $libro->load('editorial', 'autores.seudonimo');
        return view('libros.show', compact('libro'));
    }

    public function edit(Libro $libro)
    {
        $autores = Autor::with('seudonimo')->get();
        $editoriales = Editorial::all();
        $libro->load('autores');
        return view('libros.edit', compact('libro', 'autores', 'editoriales'));
    }

    public function update(Request $request, Libro $libro)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'isbn' => 'required|string|unique:libros,isbn,' . $libro->id,
            'paginas' => 'required|integer|min:1',
            'editorial_id' => 'required|exists:editorials,id',
            'autores' => 'required|array|min:1',
            'autores.*' => 'exists:autors,id'
        ]);

        $libro->update([
            'titulo' => $request->titulo,
            'isbn' => $request->isbn,
            'paginas' => $request->paginas,
            'editorial_id' => $request->editorial_id
        ]);

        $libro->autores()->sync($request->autores);

        return redirect()->route('libros.index')->with('success', 'Libro actualizado exitosamente');
    }

    public function destroy(Libro $libro)
    {
        $libro->delete();
        return redirect()->route('libros.index')->with('success', 'Libro eliminado exitosamente');
    }
}
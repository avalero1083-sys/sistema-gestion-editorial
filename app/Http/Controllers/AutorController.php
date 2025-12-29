<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index()
    {
        $autores = Autor::with('seudonimo', 'libros')->paginate(10);
        return view('autores.index', compact('autores'));
    }

    public function create()
    {
        return view('autores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_real' => 'required|string|max:255',
            'email' => 'required|email|unique:autors,email',
            'nombre_pluma' => 'required|string|max:255|unique:seudonimos,nombre_pluma',
            'fecha_registro' => 'required|date'
        ]);

        $autor = Autor::create([
            'nombre_real' => $request->nombre_real,
            'email' => $request->email
        ]);

        $autor->seudonimo()->create([
            'nombre_pluma' => $request->nombre_pluma,
            'fecha_registro' => $request->fecha_registro
        ]);

        return redirect()->route('autores.index')->with('success', 'Autor creado exitosamente');
    }

    public function show(Autor $autor)
    {
        $autor->load('seudonimo', 'libros.editorial');
        return view('autores.show', compact('autor'));
    }

    public function edit(Autor $autor)
    {
        $autor->load('seudonimo');
        return view('autores.edit', compact('autor'));
    }

    public function update(Request $request, Autor $autor)
    {
        $request->validate([
            'nombre_real' => 'required|string|max:255',
            'email' => 'required|email|unique:autors,email,' . $autor->id,
            'nombre_pluma' => 'required|string|max:255|unique:seudonimos,nombre_pluma,' . $autor->seudonimo->id,
            'fecha_registro' => 'required|date'
        ]);

        $autor->update([
            'nombre_real' => $request->nombre_real,
            'email' => $request->email
        ]);

        $autor->seudonimo()->update([
            'nombre_pluma' => $request->nombre_pluma,
            'fecha_registro' => $request->fecha_registro
        ]);

        return redirect()->route('autores.index')->with('success', 'Autor actualizado exitosamente');
    }

    public function destroy(Autor $autor)
    {
        $autor->delete();
        return redirect()->route('autores.index')->with('success', 'Autor eliminado exitosamente');
    }
}
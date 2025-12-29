<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use App\Models\Editorial;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAutores = Autor::count();
        $totalLibros = Libro::count();
        $totalEditoriales = Editorial::count();
        
        $librosRecientes = Libro::with('editorial', 'autores')
            ->latest()
            ->take(5)
            ->get();
        
        return view('dashboard', compact(
            'totalAutores',
            'totalLibros',
            'totalEditoriales',
            'librosRecientes'
        ));
    }
}
<?php

namespace App\Http\Controllers;

use App\Enums\Departament;
use App\Models\Categoria;
use App\Models\Producte;
use App\Enums\Plataforma;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();

        return view('productes.index', compact('productes'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::where('plataforma', $plataforma)->orderBy('nom')->get();

        return view('productes.index', compact('productes', 'plataforma'));
    }

    public function perCategoria(Categoria $categoria)
    {
        $productes = $categoria->productes()->orderBy('nom')->get();

        return view('productes.index', compact('productes', 'categoria'));
    }

}

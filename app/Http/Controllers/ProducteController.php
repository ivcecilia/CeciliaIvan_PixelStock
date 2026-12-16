<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::with('categoria')->where('plataforma', $plataforma)->orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes', 'plataforma'));
    }
    public function create()
    {
        return view('productes.create', [
            'plataformes' => Plataforma::cases(),
            'categories' => Categoria::all()
        ]);
    }

    public function store(Request $request)
    {
        $dades = $request->validate([
            'sku' => ['required', 'string', 'max:12', 'unique:productes,sku'],
            'nom' => ['required', 'string', 'max:100'],
            'plataforma' => ['required', Rule::enum(Plataforma::class)],
            'categoria_id' => ['required', 'exists:categories,id'],
            'preu_venda' => ['required', 'numeric', 'gt:0'],
        ]);

        $dades['sku'] = strtoupper($dades['sku']);
        Producte::create($dades);

        return redirect()->route('productes.index')->with('success', 'Producte creat');
    }
}

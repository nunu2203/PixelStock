<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

        return view('productes.create', ['plataformes' => Plataforma::cases(), 'categories' => Categoria::all()]);
    }

    public function store(Request $request)
    {
        $sku = Str::upper(trim($request -> input('sku')));

        $validated = $request->validate([
            'sku' => 'required|unique:Productes,sku|max:12|regex:/^[a-z]{3}-\d{4}$/i',
            'nom' => 'required|max:100',
            'plataforma' => ['required', Rule::enum(Plataforma::class)],
            'preu_venda' => 'required|numeric|max:100|min:0',

            'categoria_id' => 'required|exists:categories,id'
        ],[
            'sku.regex' => 'Error: El SKU ha de tenir el format: LLETRES-0000 (per exemple NES-0001)'
        ]);
        $validated['sku'] = $sku;
        Producte::create($validated);
        return redirect()->route('productes.index')->with('success', 'Producte creat');
    }


}

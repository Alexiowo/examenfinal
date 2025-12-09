<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;


class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        // Crear producto con datos fijos
        Producto::create([
            'nombre' => 'Producto 1',
            'precio' => 100.50,
            'stock' => 10,
            'categoria' => 'Categoría A',
        ]);

        Producto::create([
            'nombre' => 'Producto 2',
            'precio' => 50.00,
            'stock' => 5,
            'categoria' => 'Categoría B',
        ]);

        Producto::create([
            'nombre' => 'Producto 3',
            'precio' => 75.25,
            'stock' => 8,
            'categoria' => 'Categoría A',
        ]);

        Producto::create([
            'nombre' => 'Producto 4',
            'precio' => 120.00,
            'stock' => 3,
            'categoria' => 'Categoría C',
        ]);

        return redirect()->route('productos.index');
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all();
        return view('products.index', ['products' => $productos]);
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('products.create', ['categories' => $categorias]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categorias,id',
        ]);

        Producto::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id, // <-- aquí cambia
        ]);

        return redirect()->route('products.index');
    }

    public function edit(Producto $product)
    {
        $categorias = Categoria::all();
        return view('products.edit', ['product' => $product, 'categories' => $categorias]);
    }

    public function update(Request $request, Producto $product)
    {
        $request->validate([
            'name'=>'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categorias,id',
        ]);

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('products.index');
    }

    public function destroy(Producto $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}
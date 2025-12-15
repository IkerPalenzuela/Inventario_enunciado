<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class AlmacenController extends Controller
{
    /**
     * Mostrar todas las categorías con sus productos.
     */
    public function index()
    {
        $categories = Categoria::with('products')->get();
        return view('almacenes.index', compact('categories'));
    }

    /**
     * Mostrar formulario para crear categoría o producto.
     */
    public function create()
    {
        $categories = Categoria::all(); // Para asignar productos a categorías
        return view('almacenes.create', compact('categories'));
    }

    /**
     * Guardar categoría o producto desde la misma vista.
     */
    public function store(Request $request)
    {
        // Crear categoría si se envió el formulario de categoría
        if ($request->has('category_name')) {
            $request->validate([
                'category_name' => 'required|string|max:255',
                'category_description' => 'nullable|string',
            ]);

            Categoria::create([
                'name' => $request->category_name,
                'description' => $request->category_description,
            ]);
        }

        // Crear producto si se envió el formulario de producto
        if ($request->has('product_name')) {
            $request->validate([
                'product_name' => 'required|string|max:255',
                'category_id' => 'required|exists:categorias,id',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
            ]);

            Producto::create([
                'name' => $request->product_name,
                'category_id' => $request->category_id,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);
        }

        return redirect()->route('almacenes.index');
    }

    /**
     * Editar categoría.
     */
    public function edit(Categoria $category)
    {
        return view('almacenes.edit', compact('category'));
    }

    /**
     * Actualizar categoría.
     */
    public function update(Request $request, Categoria $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('almacenes.index');
    }

    /**
     * Eliminar categoría.
     */
    public function destroyCategory(Categoria $category)
    {
        $category->delete();
        return redirect()->route('almacenes.index');
    }

    /**
     * Eliminar producto desde la vista de Almacenes.
     */
    public function destroyProduct(Producto $product)
    {
        $product->delete();
        return redirect()->route('almacenes.index');
    }
}
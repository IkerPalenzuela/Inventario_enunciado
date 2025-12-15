<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proveedores = Proveedor::with('productos')->get();
        return view('proveedores.index', compact('proveedores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $productos=Productos::all();
        return view('proveedores.create', compact('productos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validación básica (Validamos que products sea un array si viene algo)
        $request->validate([
            'name' => 'required',
            'email' => 'nullable|email',
            'productos' => 'nullable|array', // Validamos que sea una lista
        ]);

        // 2. Creamos al Proveedor (Igual que antes)
        // PERO lo guardamos en una variable ($proveedor) para usarlo ahora mismo
        $proveedor = Proveedor::create($request->all());

        // 3. LA MAGIA: Conectamos los productos
        // Preguntamos: ¿El usuario marcó alguna casilla?
        if ($request->has('productos')) {
            // La función 'attach' (adjuntar) escribe en la tabla intermedia por ti
            $proveedor->productos()->attach($request->productos);
        }

        // 4. Volvemos al listado
        return redirect()->route('proveedores.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proveedor $proveedor)
    {
        return view('proveedores.show', compact('proveedor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proveedor $proveedor)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $proveedor->update($request->all());
        return redirect()->route('proveedores.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();
        return redirect()->route('proveedores.index');
    }
}
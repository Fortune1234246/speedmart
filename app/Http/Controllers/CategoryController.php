<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; // Importante

class CategoryController extends Controller
{
    // 1. LISTAR LAS CATEGORÍAS
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // 2. FORMULARIO DE CREAR
    public function create()
    {
        return view('categories.create');
    }

    // 3. GUARDAR EN LA BASE DE DATOS
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50|unique:categories,name'
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')->with('success', 'Categoría creada con éxito');
    }

    // 4. FORMULARIO DE EDITAR
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    // 5. ACTUALIZAR
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|max:50'
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')->with('success', 'Categoría actualizada');
    }

    // 6. ELIMINAR
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // Ojo: Si borras una categoría, sus productos podrían quedar huérfanos.
        // Por seguridad básica, borramos la categoría.
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Categoría eliminada');
    }
}
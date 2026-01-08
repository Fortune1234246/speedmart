<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Importante: Llamamos al modelo
use App\Models\Category;
use Illuminate\Support\Facades\Storage; // Para borrar fotos viejas

class ProductController extends Controller
{
    public function index()
    {
        // Traemos todos los productos y cargamos su categoría
        $products = Product::with('category')->get();
        
        // Se los enviamos a la vista
        return view('products.index', compact('products'));
    }
    // MOSTRAR FORMULARIO DE CREAR
    public function create()
    {
        $categories = Category::all(); // Necesitamos las categorías para el select
        return view('products.create', compact('categories'));
    }

    // GUARDAR EN BASE DE DATOS
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'nullable|image|max:2048' // Máximo 2MB
        ]);

        $input = $request->all();

        // Si subió imagen
        if ($request->hasFile('image')) {
            // Guardar en carpeta 'public/products'
            $path = $request->file('image')->store('products', 'public');
            $input['image'] = '/storage/' . $path; // Guardamos la ruta con /storage/
        }

        Product::create($input);

        return redirect()->route('products.index')->with('success', 'Producto creado correctamente');
    }

    // MOSTRAR FORMULARIO DE EDITAR
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // ACTUALIZAR EN BASE DE DATOS
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            // Borrar imagen anterior si existe
            if ($product->image) {
                // Quitamos el "/storage/" para obtener la ruta real
                $oldPath = str_replace('/storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            }
            
            $path = $request->file('image')->store('products', 'public');
            $input['image'] = '/storage/' . $path;
        } else {
            // Si no sube imagen nueva, mantenemos la vieja
            unset($input['image']); 
        }

        $product->update($input);

        return redirect()->route('products.index')->with('success', 'Producto actualizado');
    }

    // ELIMINAR (O DESACTIVAR)
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        // Opcional: Borrar imagen del servidor
        // $product->delete(); // Esto lo borra físicamente
        
        // Mejor solo lo desactivamos para no romper el historial de ventas
        $product->is_active = false; 
        $product->save();

        return redirect()->route('products.index')->with('success', 'Producto desactivado del menú');
    }
}

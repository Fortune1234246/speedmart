<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Table;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Crear Usuarios
        // Usuario Administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@admin.com',
            'role' => 'admin',
            'password' => Hash::make('password'), // La contraseña es 'password'
        ]);

        // Usuario Mesero
        User::create([
            'name' => 'Mesero Juan',
            'email' => 'juan@mesero.com',
            'role' => 'waiter',
            'password' => Hash::make('password'),
        ]);

        // 2. Crear Mesas
        $mesas = ['Mesa 1', 'Mesa 2', 'Mesa 3', 'Mesa 4', 'Barra'];
        foreach ($mesas as $nombreMesa) {
            Table::create([
                'name' => $nombreMesa,
                'status' => 'available'
            ]);
        }

        // 3. Crear Categorías y Productos
        
        // Categoría: Comidas
        $catComida = Category::create([
            'name' => 'Comidas',
            'image' => 'comidas.png'
        ]);

        Product::create([
            'category_id' => $catComida->id,
            'name' => 'Hamburguesa Clásica',
            'price' => 35.00,
            'is_active' => true
        ]);
        
        Product::create([
            'category_id' => $catComida->id,
            'name' => 'Alitas BBQ (6 pzas)',
            'price' => 45.00,
            'is_active' => true
        ]);

        // Categoría: Bebidas
        $catBebidas = Category::create([
            'name' => 'Bebidas',
            'image' => 'bebidas.png'
        ]);

        Product::create([
            'category_id' => $catBebidas->id,
            'name' => 'Coca Cola',
            'price' => 10.00,
            'is_active' => true
        ]);

        Product::create([
            'category_id' => $catBebidas->id,
            'name' => 'Cerveza Nacional',
            'price' => 20.00,
            'is_active' => true
        ]);

        // Categoría: Postres
        $catPostres = Category::create([
            'name' => 'Postres',
            'image' => 'postres.png'
        ]);
        
        Product::create([
            'category_id' => $catPostres->id,
            'name' => 'Helado de Vainilla',
            'price' => 15.00,
            'is_active' => true
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Facades\DB; // Para transacciones (seguridad de datos)
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->get();
        
        // Agrupamos por categoría para el menú
        $categories = Category::with(['products' => function($query) {
            $query->where('is_active', true);
        }])->get();

        // TRUCO: Traemos las mesas y verificamos si tienen órdenes pendientes
        // Esto crea un campo virtual 'has_open_order'
        $tables = Table::leftJoin('orders', function($join) {
            $join->on('tables.id', '=', 'orders.table_id')
                 ->where('orders.status', '=', 'pending');
        })
        ->select('tables.*', DB::raw('COUNT(orders.id) as open_orders_count'))
        ->groupBy('tables.id')
        ->get();

        return view('orders.create', compact('products', 'categories', 'tables'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'products' => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $order = null;

            // 1. ESTRATEGIA DE CUENTAS ABIERTAS
            // Si seleccionó una mesa, buscamos si ya tiene cuenta abierta (status 'pending')
            if ($request->table_id) {
                $order = Order::where('table_id', $request->table_id)
                              ->where('status', 'pending') // Solo cuentas sin pagar
                              ->first();
            }

            // 2. SI NO EXISTE CUENTA, CREAMOS UNA NUEVA
            if (!$order) {
                $order = Order::create([
                    'user_id' => Auth::id() ?? 1,
                    'table_id' => $request->table_id, // Puede ser null (Para llevar)
                    'status' => 'pending',
                    'total' => 0,
                    'payment_type' => 'efectivo',
                ]);
            }

            // 3. AGREGAR LOS PRODUCTOS A LA CUENTA (SEA NUEVA O VIEJA)
            $totalAgregado = 0;

            foreach ($request->products as $item) {
                $product = Product::find($item['id']);
                
                if ($product) {
                    // Verificamos si este producto YA estaba en la orden para solo sumar cantidad
                    // Esto evita tener 5 filas de "Coca Cola" en el ticket
                    $existingDetail = OrderDetail::where('order_id', $order->id)
                                                 ->where('product_id', $product->id)
                                                 ->first();

                    if ($existingDetail) {
                        // Si ya existía, sumamos la cantidad
                        $existingDetail->quantity += $item['quantity'];
                        $existingDetail->save();
                    } else {
                        // Si es nuevo en esta orden, creamos la fila
                        OrderDetail::create([
                            'order_id' => $order->id,
                            'product_id' => $product->id,
                            'quantity' => $item['quantity'],
                            'price' => $product->price,
                        ]);
                    }

                    $totalAgregado += $product->price * $item['quantity'];
                }
            }

            // 4. ACTUALIZAR EL TOTAL DE LA ORDEN
            // Sumamos lo nuevo al total que ya tenía la orden
            $order->total += $totalAgregado;
            $order->save();

            DB::commit();

            return response()->json([
                'success' => true, 
                'message' => 'Productos agregados a la cuenta correctamente',
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function history()
    {
        // Traemos las órdenes ordenadas desde la más reciente
        // Usamos 'with' para traer el nombre del usuario y la mesa automáticamente
        $orders = Order::with(['user', 'table'])->latest()->get();

        return view('orders.history', compact('orders'));
    }

    public function show($id)
    {
        // Buscamos la orden por ID.
        // Usamos 'details.product' para traer los platos anidados sin hacer 100 consultas a la DB.
        $order = Order::with(['user', 'table', 'details.product'])->findOrFail($id);

        return view('orders.show', compact('order'));
    }
    // --- PEGA ESTO ANTES DE LA ÚLTIMA LLAVE } DEL ARCHIVO ---

    // 1. Mostrar el formulario de edición
    public function edit($id)
    {
        // Buscamos la orden
        $order = Order::findOrFail($id);
        
        // Buscamos las mesas disponibles O la mesa que ya tiene asignada esta orden
        // (Para que no desaparezca la mesa actual de la lista)
        $tables = Table::where('status', 'available')
                       ->orWhere('id', $order->table_id) 
                       ->get();
                       
        return view('orders.edit', compact('order', 'tables'));
    }

    // 2. Guardar los cambios de la edición
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        // 1. Actualizar Datos Generales (Mesa, Estado, etc)
        $order->update([
            'table_id' => $request->table_id,
            'status' => $request->status,
            'payment_type' => $request->payment_type
        ]);

        // 2. Actualizar Cantidades y Recalcular Total
        if ($request->has('quantities')) {
            $nuevoTotal = 0;

            foreach ($request->quantities as $detailId => $cantidad) {
                $detail = OrderDetail::find($detailId);
                
                // Seguridad: Verificar que el detalle pertenezca a esta orden
                if ($detail && $detail->order_id == $order->id) {
                    if ($cantidad > 0) {
                        // Si la cantidad es mayor a 0, actualizamos
                        $detail->quantity = $cantidad;
                        $detail->save();
                        
                        // Sumamos al nuevo total
                        $nuevoTotal += $detail->price * $cantidad;
                    } else {
                        // Si pusieron 0, borramos el item
                        $detail->delete();
                    }
                }
            }

            // 3. Guardar el nuevo total en la orden
            $order->total = $nuevoTotal;
            $order->save();
        }

        return redirect()->route('orders.history')->with('success', 'Orden actualizada y total recalculado');
    }

    // 3. Eliminar la orden (El botón de basurero)
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete(); // Adiós orden

        return redirect()->route('orders.history')->with('success', 'Orden eliminada');
    }

    public function getOrderDetails($tableId)
    {
        // Buscamos si hay orden pendiente
        $order = Order::where('table_id', $tableId)
                      ->where('status', 'pending')
                      ->with('details.product') // Traemos los nombres de los productos
                      ->first();

        if (!$order) {
            return response()->json(['has_order' => false]);
        }

        // Preparamos los datos limpios para Javascript
        $items = $order->details->map(function($detail) {
            return [
                'name' => $detail->product->name,
                'quantity' => $detail->quantity,
                'subtotal' => $detail->quantity * $detail->price
            ];
        });

        return response()->json([
            'has_order' => true,
            'total_accumulated' => $order->total,
            'items' => $items
        ]);
    }
}

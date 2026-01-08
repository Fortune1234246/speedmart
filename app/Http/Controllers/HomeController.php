<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon; // Para manejar fechas

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
    // Fecha de hoy
    $hoy = Carbon::today();

    // 1. Dinero total vendido hoy
    $ingresosHoy = Order::whereDate('created_at', $hoy)
                        ->where('status', '!=', 'cancelled') // Ignoramos canceladas
                        ->sum('total');

    // 2. Cantidad de órdenes hoy
    $ordenesHoy = Order::whereDate('created_at', $hoy)->count();

    // 3. Últimas 5 órdenes (para vista rápida)
    $ultimasOrdenes = Order::with('user', 'table')
                           ->latest()
                           ->take(5)
                           ->get();

    return view('home', compact('ingresosHoy', 'ordenesHoy', 'ultimasOrdenes'));
    }
    // 1. Mostrar formulario de edición
    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $tables = Table::where('status', 'available')
                       ->orWhere('id', $order->table_id) // Incluimos la mesa actual aunque esté ocupada
                       ->get();
                       
        return view('orders.edit', compact('order', 'tables'));
    }

    // 2. Guardar cambios (Solo encabezados: Mesa, Estado, Pago)
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        // Si cambiamos de mesa, liberar la anterior y ocupar la nueva (Opcional, lógica avanzada)
        // Por simplicidad, actualizaremos los datos directos:
        
        $order->update([
            'table_id' => $request->table_id,
            'status' => $request->status,
            'payment_type' => $request->payment_type
        ]);

        return redirect()->route('orders.history')->with('success', 'Orden actualizada correctamente');
    }

    // 3. Eliminar Orden
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        
        // Al borrar la orden, se borran los detalles en cascada (gracias a la migración)
        $order->delete();

        return redirect()->route('orders.history')->with('success', 'Orden eliminada del sistema');
    }
}

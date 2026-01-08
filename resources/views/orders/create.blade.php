@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Menú SpeedMart</h5>
                </div>
                <div class="card-body" style="height: 75vh; overflow-y: auto;">
                    
                    @foreach($categories as $category)
                        <h5 class="mt-2 text-muted text-uppercase font-weight-bold">{{ $category->name }}</h5>
                        <div class="row">
                            @foreach($category->products as $product)
                                <div class="col-md-4 col-lg-3 mb-3">
                                    <div class="card h-100 shadow-sm btn-add-product" 
                                         style="cursor: pointer; transition: transform 0.2s;"
                                         onclick="addProduct({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})">
                                        
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 80px;">
                                            @if($product->image)
                                                <img src="{{ $product->image }}" style="max-height: 80px;">
                                            @else
                                                <span class="text-muted small">SIN FOTO</span>
                                            @endif
                                        </div>
                                        
                                        <div class="card-body p-2 text-center">
                                            <h6 class="card-title mb-1 small font-weight-bold">{{ $product->name }}</h6>
                                            <p class="card-text text-primary font-weight-bold">Q. {{ number_format($product->price, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="h5 mb-0">Orden Actual</span>
                    <span class="badge badge-light" id="cart-count">0 items</span>
                </div>
                <div class="card-body p-0 d-flex flex-column" style="height: 75vh;">
                    
                    <div class="p-3 bg-light border-bottom">
                        <div class="form-group mb-0">
                            <label class="small font-weight-bold">Mesa / Cliente:</label>
                            <select class="form-control" id="table_id">
                                <option value="">-- Cliente en Barra / Llevar --</option>
                                @foreach($tables as $table)
                                <option value="{{ $table->id }}" 
                                {{ $table->open_orders_count > 0 ? 'style=color:red;font-weight:bold;' : '' }}>{{ $table->name }} {{ $table->open_orders_count > 0 ? '(CUENTA ABIERTA 🔴)' : '' }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div id="previous-order-section" class="px-3 pt-3 pb-0 bg-secondary text-white border-bottom" style="display: none;">
    <h6 class="small font-weight-bold border-bottom pb-1 mb-2">
        📦 YA SERVIDO EN ESTA MESA:
    </h6>
    <div style="max-height: 120px; overflow-y: auto;">
        <table class="table table-sm table-borderless text-white mb-0 small">
            <tbody id="previous-order-list">
                </tbody>
        </table>
    </div>
    <div class="text-right py-2 font-weight-bold">
        Acumulado: <span id="accumulated-total">Q. 0.00</span>
    </div>
</div>

                    <div class="table-responsive flex-grow-1">
                        <table class="table table-striped table-sm mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th width="10%">Cant.</th>
                                    <th>Producto</th>
                                    <th width="20%" class="text-right">Subtotal</th>
                                    <th width="10%"></th>
                                </tr>
                            </thead>
                            <tbody id="cart-body">
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">
                                        No hay productos seleccionados
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 bg-light border-top">
                        <div class="d-flex justify-content-between align-items-end mb-3">
                            <span class="h4 text-muted mb-0">Total:</span>
                            <span class="h2 font-weight-bold text-success mb-0" id="total-amount">Q. 0.00</span>
                        </div>
                        <button class="btn btn-success btn-lg btn-block shadow-sm" onclick="submitOrder()">
                            CONFIRMAR VENTA
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // Detectar cambio de mesa
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('table_id').addEventListener('change', loadTableDetails);
    });

    function loadTableDetails() {
        let tableId = document.getElementById('table_id').value;
        let section = document.getElementById('previous-order-section');
        let list = document.getElementById('previous-order-list');
        let totalSpan = document.getElementById('accumulated-total');

        // Si selecciona "Para llevar" o nada, ocultamos la caja gris
        if (!tableId) {
            section.style.display = 'none';
            return;
        }

        // Consultamos al servidor
        fetch('/ordenes/mesa/' + tableId + '/detalles')
            .then(response => response.json())
            .then(data => {
                if (data.has_order) {
                    // SI HAY CUENTA: Mostramos la caja gris y llenamos datos
                    list.innerHTML = ''; // Limpiar lista anterior
                    
                    data.items.forEach(item => {
                        list.innerHTML += `
                            <tr>
                                <td>${item.quantity} x ${item.name}</td>
                                <td class="text-right">Q. ${parseFloat(item.subtotal).toFixed(2)}</td>
                            </tr>
                        `;
                    });

                    totalSpan.innerText = 'Q. ' + parseFloat(data.total_accumulated).toFixed(2);
                    section.style.display = 'block'; // Mostrar caja
                } else {
                    // NO HAY CUENTA: Ocultar caja
                    section.style.display = 'none';
                }
            })
            .catch(error => console.error('Error al cargar mesa:', error));
    }
    // Aquí guardaremos los productos temporalmente
    let cart = [];

    // Función que se ejecuta al hacer clic en un producto
    function addProduct(id, name, price) {
        // 1. Buscamos si el producto ya está en el carrito
        let existingProduct = cart.find(item => item.id === id);

        if (existingProduct) {
            existingProduct.quantity++; // Si existe, aumentamos cantidad
        } else {
            // Si no existe, lo agregamos nuevo
            cart.push({
                id: id,
                name: name,
                price: parseFloat(price),
                quantity: 1
            });
        }
        
        // Actualizamos la vista
        renderCart();
    }

    // Función para borrar o restar
    function removeProduct(index) {
        cart.splice(index, 1); // Elimina el elemento del arreglo
        renderCart();
    }

    // Función que dibuja la tabla HTML basada en el arreglo 'cart'
    function renderCart() {
        let tbody = document.getElementById('cart-body');
        let totalSpan = document.getElementById('total-amount');
        let countSpan = document.getElementById('cart-count');
        
        tbody.innerHTML = ''; // Limpiamos la tabla
        let total = 0;
        let itemCount = 0;

        if (cart.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-5">No hay productos seleccionados</td></tr>';
        }

        // Recorremos el carrito y creamos las filas
        cart.forEach((item, index) => {
            let subtotal = item.price * item.quantity;
            total += subtotal;
            itemCount += item.quantity;

            let row = `
                <tr>
                    <td class="align-middle text-center font-weight-bold">${item.quantity}</td>
                    <td class="align-middle">${item.name}</td>
                    <td class="align-middle text-right">Q. ${subtotal.toFixed(2)}</td>
                    <td class="align-middle text-center">
                        <button class="btn btn-danger btn-sm px-2" onclick="removeProduct(${index})">&times;</button>
                    </td>
                </tr>
            `;
            tbody.innerHTML += row;
        });

        // Actualizamos el total visual
        totalSpan.innerText = 'Q. ' + total.toFixed(2);
        countSpan.innerText = itemCount + ' items';
    }

    // Función para enviar la venta al servidor (Paso final)
    function submitOrder() {
        if (cart.length === 0) {
            alert('¡La orden está vacía!');
            return;
        }

        // Desactivar botón para evitar doble clic
        let btn = document.querySelector('button[onclick="submitOrder()"]');
        btn.disabled = true;
        btn.innerText = "Procesando...";
        
        let tableId = document.getElementById('table_id').value;

        // Datos a enviar
        let data = {
            table_id: tableId,
            products: cart
        };

        // ENVIAR A LARAVEL USANDO FETCH
        fetch('/ventas/guardar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                // ESTO ES VITAL: El token de seguridad de Laravel
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // 1. Preguntar si quiere ticket
                let imprimir = confirm("¡Venta Guardada con Éxito! \n\n¿Deseas imprimir el ticket ahora?");

                if (imprimir) {
                    // 2. Abrir el ticket en una pestaña nueva con la orden de auto-imprimir
                    // Usamos '_blank' para que no se cierre tu pantalla de ventas
                    window.open('/ordenes/' + data.order_id + '?print=true', '_blank');
                }

                // 3. Limpiar el carrito para la siguiente venta
                cart = [];
                renderCart();
                document.getElementById('table_id').value = "";
                document.getElementById('total-amount').innerText = 'Q. 0.00';
                document.getElementById('cart-count').innerText = '0 items';
                
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ocurrió un error en la conexión');
        })
        .finally(() => {
            // Reactivar botón
            btn.disabled = false;
            btn.innerText = "CONFIRMAR VENTA";
        });
    }
    
</script>

<style>
    .btn-add-product:hover {
        transform: scale(1.02);
        border-color: #3490dc;
    }
    .btn-add-product:active {
        transform: scale(0.98);
    }
</style>
@endsection
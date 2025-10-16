@extends('layouts.app')

@section('title', 'Carrito de Compras - Mi E-commerce')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-6 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-orange-500">Inicio</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800 font-semibold">Carrito de Compras</span>
    </nav>

    <h1 class="text-3xl font-bold mb-8">Carrito de Compras</h1>

    @if(!empty($cart) && count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Productos en el Carrito -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b">
                        <div class="flex items-center justify-between">
                            <h2 class="font-semibold text-gray-800">
                                Productos ({{ count($cart) }} {{ count($cart) == 1 ? 'artículo' : 'artículos' }})
                            </h2>
                            <a href="{{ route('products.index') }}" class="text-orange-500 hover:text-orange-600 text-sm">
                                <i class="fas fa-shopping-bag mr-1"></i>Seguir Comprando
                            </a>
                        </div>
                    </div>

                    <div class="divide-y">
                        @foreach($cart as $id => $item)
                            <div class="p-6 flex gap-4">
                                <!-- Imagen del Producto -->
                                <div class="w-24 h-24 flex-shrink-0">
                                    @if($item['image'])
                                        <img
                                            src="{{ asset('storage/' . $item['image']) }}"
                                            alt="{{ $item['name'] }}"
                                            class="w-full h-full object-cover rounded-lg"
                                        >
                                    @else
                                        <div class="w-full h-full bg-gray-200 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-image text-2xl text-gray-400"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Información del Producto -->
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800 mb-2">{{ $item['name'] }}</h3>
                                    <p class="text-orange-500 font-bold text-lg mb-3">
                                        ${{ number_format($item['price'], 0) }}
                                    </p>

                                    <div class="flex items-center gap-4">
                                        <!-- Control de Cantidad -->
                                        <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center border rounded-lg">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="button"
                                                onclick="updateQuantity({{ $id }}, -1, this.form)"
                                                class="px-3 py-2 hover:bg-gray-100 transition"
                                            >
                                                <i class="fas fa-minus text-sm"></i>
                                            </button>
                                            <input
                                                type="number"
                                                name="quantity"
                                                value="{{ $item['quantity'] }}"
                                                min="1"
                                                class="w-16 text-center border-x py-2 focus:outline-none"
                                                readonly
                                            >
                                            <button
                                                type="button"
                                                onclick="updateQuantity({{ $id }}, 1, this.form)"
                                                class="px-3 py-2 hover:bg-gray-100 transition"
                                            >
                                                <i class="fas fa-plus text-sm"></i>
                                            </button>
                                        </form>

                                        <!-- Eliminar -->
                                        <form action="{{ route('cart.remove', $id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="text-red-500 hover:text-red-700 transition"
                                            >
                                                <i class="fas fa-trash mr-1"></i>Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Subtotal -->
                                <div class="text-right">
                                    <p class="text-sm text-gray-600 mb-1">Subtotal</p>
                                    <p class="font-bold text-gray-800 text-xl">
                                        ${{ number_format($item['price'] * $item['quantity'], 0) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Cupón de Descuento -->
                <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                    <h3 class="font-semibold text-gray-800 mb-4">¿Tienes un cupón de descuento?</h3>
                    <form class="flex gap-2">
                        <input
                            type="text"
                            placeholder="Ingresa tu código"
                            class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                        >
                        <button
                            type="submit"
                            class="bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-900 transition font-semibold"
                        >
                            Aplicar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Resumen del Pedido -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h2 class="text-xl font-bold mb-6">Resumen del Pedido</h2>

                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal ({{ array_sum(array_column($cart, 'quantity')) }} artículos)</span>
                            <span class="font-semibold">${{ number_format($total, 0) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Envío</span>
                            @if($total >= 50000)
                                <span class="font-semibold text-green-600">¡GRATIS!</span>
                            @else
                                <span class="font-semibold">${{ number_format(5000, 0) }}</span>
                            @endif
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>IVA (19%)</span>
                            <span class="font-semibold">${{ number_format($total * 0.19, 0) }}</span>
                        </div>
                    </div>

                    @if($total < 50000)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <p class="text-sm text-blue-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                Añade <strong>${{ number_format(50000 - $total, 0) }}</strong> más para obtener envío gratis
                            </p>
                            <div class="mt-2 bg-blue-200 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full transition-all" style="width: {{ ($total / 50000) * 100 }}%"></div>
                            </div>
                        </div>
                    @endif

                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-gray-800">Total</span>
                            <span class="text-2xl font-bold text-orange-500">
                                ${{ number_format($total + ($total >= 50000 ? 0 : 5000) + ($total * 0.19), 0) }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">IVA incluido</p>
                    </div>

                    @auth
                        <a
                            href="{{ route('checkout.index') }}"
                            class="block w-full bg-orange-500 text-white text-center py-3 rounded-lg hover:bg-orange-600 transition font-semibold mb-3"
                        >
                            <i class="fas fa-lock mr-2"></i>Proceder al Pago
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="block w-full bg-orange-500 text-white text-center py-3 rounded-lg hover:bg-orange-600 transition font-semibold mb-3"
                        >
                            <i class="fas fa-sign-in-alt mr-2"></i>Iniciar Sesión para Comprar
                        </a>
                    @endauth

                    <a
                        href="{{ route('products.index') }}"
                        class="block w-full border-2 border-gray-300 text-gray-700 text-center py-3 rounded-lg hover:border-gray-400 transition font-semibold"
                    >
                        <i class="fas fa-arrow-left mr-2"></i>Continuar Comprando
                    </a>

                    <!-- Características de Seguridad -->
                    <div class="mt-6 pt-6 border-t space-y-3">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-shield-alt text-green-500 mr-3"></i>
                            <span>Compra 100% segura</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-undo text-blue-500 mr-3"></i>
                            <span>Devoluciones en 30 días</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-truck text-orange-500 mr-3"></i>
                            <span>Envío rápido y confiable</span>
                        </div>
                    </div>

                    <!-- Métodos de Pago -->
                    <div class="mt-6 pt-6 border-t">
                        <p class="text-sm text-gray-600 mb-3">Métodos de pago aceptados:</p>
                        <div class="flex gap-2">
                            <i class="fab fa-cc-visa text-3xl text-blue-600"></i>
                            <i class="fab fa-cc-mastercard text-3xl text-red-600"></i>
                            <i class="fab fa-cc-paypal text-3xl text-blue-500"></i>
                            <i class="fab fa-cc-amex text-3xl text-blue-400"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Carrito Vacío -->
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="mb-6">
                <i class="fas fa-shopping-cart text-8xl text-gray-300"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Tu carrito está vacío</h2>
            <p class="text-gray-600 mb-8">¡Añade productos para comenzar tu compra!</p>
            <a
                href="{{ route('products.index') }}"
                class="inline-block bg-orange-500 text-white px-8 py-3 rounded-lg hover:bg-orange-600 transition font-semibold"
            >
                <i class="fas fa-shopping-bag mr-2"></i>Explorar Productos
            </a>
        </div>
    @endif

    <!-- Productos Recomendados -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold mb-6">También te podría interesar</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @for($i = 0; $i < 4; $i++)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-4xl text-gray-400"></i>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-2">Producto Recomendado {{ $i + 1 }}</h3>
                        <div class="text-orange-500 font-bold text-lg mb-3">$99.990</div>
                        <button class="w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600 transition">
                            <i class="fas fa-shopping-cart mr-2"></i>Agregar
                        </button>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>

@push('scripts')
<script>
    function updateQuantity(productId, change, form) {
        const input = form.querySelector('input[name="quantity"]');
        let currentValue = parseInt(input.value);
        let newValue = currentValue + change;

        if (newValue >= 1) {
            input.value = newValue;
            form.submit();
        }
    }
</script>
@endpush
@endsection

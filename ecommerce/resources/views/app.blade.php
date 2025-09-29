<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mi E-commerce')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff6b35;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-gray-900 text-white">
        <!-- Top Bar -->
        <div class="bg-gray-800 py-2">
            <div class="container mx-auto px-4 flex justify-between items-center text-sm">
                <div>
                    <i class="fas fa-map-marker-alt"></i> Envío a <strong>Colombia</strong>
                </div>
                <div class="flex gap-4">
                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:text-orange-400">
                            <i class="fas fa-box"></i> Mis Pedidos
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-orange-400">
                                <i class="fas fa-sign-out-alt"></i> Salir
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-orange-400">
                            <i class="fas fa-user"></i> Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="hover:text-orange-400">
                            <i class="fas fa-user-plus"></i> Registrarse
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Main Navigation -->
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between gap-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-2xl font-bold">
                    <i class="fas fa-shopping-bag text-orange-500"></i>
                    <span class="text-orange-500">Mi</span>Tienda
                </a>

                <!-- Search Bar -->
                <div class="flex-1 max-w-2xl">
                    <form action="{{ route('products.index') }}" method="GET" class="flex">
                        <input
                            type="text"
                            name="search"
                            placeholder="Buscar productos..."
                            class="flex-1 px-4 py-2 rounded-l-md text-gray-900 focus:outline-none"
                            value="{{ request('search') }}"
                        >
                        <button
                            type="submit"
                            class="bg-orange-500 px-6 py-2 rounded-r-md hover:bg-orange-600 transition"
                        >
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative hover:text-orange-400 transition">
                    <i class="fas fa-shopping-cart text-2xl"></i>
                    @if(session('cart') && count(session('cart')) > 0)
                        <span class="cart-badge">{{ array_sum(array_column(session('cart'), 'quantity')) }}</span>
                    @endif
                    <div class="text-xs mt-1">Carrito</div>
                </a>
            </div>
        </div>

        <!-- Categories Navigation -->
        <nav class="bg-gray-800 border-t border-gray-700">
            <div class="container mx-auto px-4">
                <ul class="flex gap-6 py-3 text-sm overflow-x-auto">
                    <li>
                        <a href="{{ route('products.index') }}" class="hover:text-orange-400 transition whitespace-nowrap">
                            <i class="fas fa-th"></i> Todos los Productos
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index', ['category' => 'electronics']) }}" class="hover:text-orange-400 transition whitespace-nowrap">
                            <i class="fas fa-laptop"></i> Electrónica
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index', ['category' => 'fashion']) }}" class="hover:text-orange-400 transition whitespace-nowrap">
                            <i class="fas fa-tshirt"></i> Moda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index', ['category' => 'home']) }}" class="hover:text-orange-400 transition whitespace-nowrap">
                            <i class="fas fa-home"></i> Hogar
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index', ['category' => 'toys']) }}" class="hover:text-orange-400 transition whitespace-nowrap">
                            <i class="fas fa-gamepad"></i> Juguetes
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative container mx-auto mt-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative container mx-auto mt-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div>
                    <h3 class="text-lg font-bold mb-4 text-orange-500">Acerca de Nosotros</h3>
                    <p class="text-gray-400 text-sm">
                        Tu tienda en línea de confianza para productos de calidad al mejor precio.
                    </p>
                </div>

                <!-- Customer Service -->
                <div>
                    <h3 class="text-lg font-bold mb-4 text-orange-500">Servicio al Cliente</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white">Contacto</a></li>
                        <li><a href="#" class="hover:text-white">Preguntas Frecuentes</a></li>
                        <li><a href="#" class="hover:text-white">Devoluciones</a></li>
                        <li><a href="#" class="hover:text-white">Términos y Condiciones</a></li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4 text-orange-500">Enlaces Rápidos</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Inicio</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-white">Productos</a></li>
                        <li><a href="#" class="hover:text-white">Ofertas</a></li>
                        <li><a href="#" class="hover:text-white">Blog</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div>
                    <h3 class="text-lg font-bold mb-4 text-orange-500">Síguenos</h3>
                    <div class="flex gap-4">
                        <a href="#" class="text-2xl hover:text-orange-500 transition">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-2xl hover:text-orange-500 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-2xl hover:text-orange-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-2xl hover:text-orange-500 transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                    <div class="mt-4">
                        <h4 class="font-semibold mb-2">Métodos de Pago</h4>
                        <div class="flex gap-2">
                            <i class="fab fa-cc-visa text-2xl"></i>
                            <i class="fab fa-cc-mastercard text-2xl"></i>
                            <i class="fab fa-cc-paypal text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} MiTienda. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

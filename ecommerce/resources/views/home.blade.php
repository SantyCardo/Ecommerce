@extends('layouts.app')

@section('title', 'Inicio - Mi E-commerce')

@section('content')
    <!-- Hero Banner -->
    <section class="bg-gradient-to-r from-orange-500 to-pink-500 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-2xl">
                <h1 class="text-5xl font-bold mb-4">Encuentra Todo lo que Necesitas</h1>
                <p class="text-xl mb-8">Productos de calidad con los mejores precios y envío gratis en compras mayores a $50.000</p>
                <a href="{{ route('products.index') }}" class="bg-white text-orange-500 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-block">
                    Explorar Productos <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-8 bg-white border-b">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center">
                <div class="flex flex-col items-center">
                    <div class="bg-orange-100 rounded-full p-4 mb-3">
                        <i class="fas fa-shipping-fast text-3xl text-orange-500"></i>
                    </div>
                    <h3 class="font-semibold">Envío Rápido</h3>
                    <p class="text-sm text-gray-600">Gratis en compras +$50.000</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="bg-blue-100 rounded-full p-4 mb-3">
                        <i class="fas fa-shield-alt text-3xl text-blue-500"></i>
                    </div>
                    <h3 class="font-semibold">Compra Segura</h3>
                    <p class="text-sm text-gray-600">Protección al comprador</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="bg-green-100 rounded-full p-4 mb-3">
                        <i class="fas fa-undo text-3xl text-green-500"></i>
                    </div>
                    <h3 class="font-semibold">Devoluciones Fáciles</h3>
                    <p class="text-sm text-gray-600">30 días de garantía</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="bg-purple-100 rounded-full p-4 mb-3">
                        <i class="fas fa-headset text-3xl text-purple-500"></i>
                    </div>
                    <h3 class="font-semibold">Soporte 24/7</h3>
                    <p class="text-sm text-gray-600">Siempre estamos aquí</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold">Productos Destacados</h2>
                <a href="{{ route('products.index') }}" class="text-orange-500 hover:text-orange-600 font-semibold">
                    Ver todos <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            @if($featuredProducts->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredProducts as $product)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                            <a href="{{ route('products.show', $product->slug) }}">
                                <div class="relative overflow-hidden">
                                    @if($product->primaryImage)
                                        <img
                                            src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                            alt="{{ $product->name }}"
                                            class="w-full h-64 object-cover group-hover:scale-110 transition duration-300"
                                        >
                                    @else
                                        <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-image text-4xl text-gray-400"></i>
                                        </div>
                                    @endif

                                    @if($product->discount_percentage > 0)
                                        <span class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                            -{{ $product->discount_percentage }}%
                                        </span>
                                    @endif
                                </div>
                            </a>

                            <div class="p-4">
                                <p class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</p>
                                <a href="{{ route('products.show', $product->slug) }}" class="block">
                                    <h3 class="font-semibold text-gray-800 mb-2 hover:text-orange-500 transition line-clamp-2">
                                        {{ $product->name }}
                                    </h3>
                                </a>

                                <div class="flex items-center mb-2">
                                    <div class="text-yellow-400">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                    <span class="text-xs text-gray-500 ml-2">({{ rand(50, 500) }})</span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        @if($product->discount_price)
                                            <span class="text-gray-400 line-through text-sm">${{ number_format($product->price, 0) }}</span>
                                            <span class="text-orange-500 font-bold text-xl ml-2">${{ number_format($product->discount_price, 0) }}</span>
                                        @else
                                            <span class="text-orange-500 font-bold text-xl">${{ number_format($product->price, 0) }}</span>
                                        @endif
                                    </div>
                                </div>

                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-4">
                                    @csrf
                                    <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600 transition font-semibold">
                                        <i class="fas fa-shopping-cart mr-2"></i>Agregar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No hay productos destacados disponibles</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Categories -->
    <section class="py-12 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-8 text-center">Compra por Categoría</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                       class="bg-white rounded-lg p-6 text-center hover:shadow-lg transition group">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}"
                                 alt="{{ $category->name }}"
                                 class="w-20 h-20 mx-auto mb-3 object-cover rounded-full group-hover:scale-110 transition">
                        @else
                            <div class="w-20 h-20 mx-auto mb-3 bg-orange-100 rounded-full flex items-center justify-center group-hover:scale-110 transition">
                                <i class="fas fa-folder text-3xl text-orange-500"></i>
                            </div>
                        @endif
                        <h3 class="font-semibold text-gray-800 group-hover:text-orange-500 transition">
                            {{ $category->name }}
                        </h3>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Banner Promocional -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-8 md:p-12 text-white text-center">
                <h2 class="text-4xl font-bold mb-4">¡Ofertas Especiales!</h2>
                <p class="text-xl mb-6">Hasta 50% de descuento en productos seleccionados</p>
                <a href="{{ route('products.index', ['sort' => 'discount']) }}"
                   class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-block">
                    Ver Ofertas
                </a>
            </div>
        </div>
    </section>
@endsection

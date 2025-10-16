@extends('layouts.app')

@section('title', 'Productos - Mi E-commerce')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-6 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-orange-500">Inicio</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800 font-semibold">Productos</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Sidebar - Filtros -->
        <aside class="lg:w-1/4">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h3 class="text-xl font-bold mb-4 flex items-center justify-between">
                    Filtros
                    @if(request()->hasAny(['category', 'min_price', 'max_price', 'brand']))
                        <a href="{{ route('products.index') }}" class="text-sm text-orange-500 hover:text-orange-600">
                            Limpiar
                        </a>
                    @endif
                </h3>

                <form action="{{ route('products.index') }}" method="GET" id="filterForm">
                    <!-- Categorías -->
                    <div class="mb-6">
                        <h4 class="font-semibold mb-3 text-gray-800">Categorías</h4>
                        <div class="space-y-2">
                            @foreach($categories as $category)
                                <label class="flex items-center cursor-pointer hover:text-orange-500">
                                    <input
                                        type="radio"
                                        name="category"
                                        value="{{ $category->slug }}"
                                        {{ request('category') == $category->slug ? 'checked' : '' }}
                                        class="mr-2 text-orange-500 focus:ring-orange-500"
                                        onchange="this.form.submit()"
                                    >
                                    <span>{{ $category->name }}</span>
                                    <span class="ml-auto text-sm text-gray-500">({{ $category->products->count() }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Rango de Precio -->
                    <div class="mb-6">
                        <h4 class="font-semibold mb-3 text-gray-800">Precio</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm text-gray-600">Mínimo</label>
                                <input
                                    type="number"
                                    name="min_price"
                                    value="{{ request('min_price') }}"
                                    placeholder="$0"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                >
                            </div>
                            <div>
                                <label class="text-sm text-gray-600">Máximo</label>
                                <input
                                    type="number"
                                    name="max_price"
                                    value="{{ request('max_price') }}"
                                    placeholder="$1,000,000"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Disponibilidad -->
                    <div class="mb-6">
                        <h4 class="font-semibold mb-3 text-gray-800">Disponibilidad</h4>
                        <label class="flex items-center cursor-pointer hover:text-orange-500">
                            <input
                                type="checkbox"
                                name="in_stock"
                                value="1"
                                {{ request('in_stock') ? 'checked' : '' }}
                                class="mr-2 text-orange-500 focus:ring-orange-500"
                            >
                            <span>Solo productos en stock</span>
                        </label>
                    </div>

                    <!-- Botón Aplicar -->
                    <button
                        type="submit"
                        class="w-full bg-orange-500 text-white py-3 rounded-lg hover:bg-orange-600 transition font-semibold"
                    >
                        <i class="fas fa-filter mr-2"></i>Aplicar Filtros
                    </button>
                </form>
            </div>
        </aside>

        <!-- Productos -->
        <main class="lg:w-3/4">
            <!-- Header con resultados y ordenamiento -->
            <div class="bg-white rounded-lg shadow-md p-4 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        @if(request('search'))
                            Resultados para "{{ request('search') }}"
                        @elseif(request('category'))
                            {{ $categories->firstWhere('slug', request('category'))->name ?? 'Productos' }}
                        @else
                            Todos los Productos
                        @endif
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Mostrando {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} de {{ $products->total() }} productos
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600 whitespace-nowrap">Ordenar por:</label>
                    <select
                        name="sort"
                        class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                        onchange="window.location.href='{{ route('products.index') }}?' + new URLSearchParams(Object.assign({}, Object.fromEntries(new URLSearchParams(window.location.search)), {sort: this.value})).toString()"
                    >
                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Destacados</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Más recientes</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Precio: Menor a Mayor</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Precio: Mayor a Menor</option>
                    </select>
                </div>
            </div>

            <!-- Grid de Productos -->
            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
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

                                    @if($product->stock < 10 && $product->stock > 0)
                                        <span class="absolute top-2 left-2 bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                            ¡Últimas unidades!
                                        </span>
                                    @endif

                                    @if($product->stock == 0)
                                        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                            <span class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold">
                                                Agotado
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </a>

                            <div class="p-4">
                                <p class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</p>
                                <a href="{{ route('products.show', $product->slug) }}" class="block">
                                    <h3 class="font-semibold text-gray-800 mb-2 hover:text-orange-500 transition line-clamp-2 h-12">
                                        {{ $product->name }}
                                    </h3>
                                </a>

                                @if($product->brand)
                                    <p class="text-xs text-gray-500 mb-2">
                                        <i class="fas fa-tag"></i> {{ $product->brand }}
                                    </p>
                                @endif

                                <div class="flex items-center mb-3">
                                    <div class="text-yellow-400 text-sm">
                                        @for($i = 0; $i < 5; $i++)
                                            <i class="fas fa-star"></i>
                                        @endfor
                                    </div>
                                    <span class="text-xs text-gray-500 ml-2">({{ rand(10, 500) }})</span>
                                </div>

                                <div class="mb-3">
                                    @if($product->discount_price)
                                        <span class="text-gray-400 line-through text-sm">${{ number_format($product->price, 0) }}</span>
                                        <span class="text-orange-500 font-bold text-xl ml-2">${{ number_format($product->discount_price, 0) }}</span>
                                    @else
                                        <span class="text-orange-500 font-bold text-xl">${{ number_format($product->price, 0) }}</span>
                                    @endif
                                </div>

                                @if($product->stock > 0)
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600 transition font-semibold">
                                            <i class="fas fa-shopping-cart mr-2"></i>Agregar al Carrito
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full bg-gray-300 text-gray-600 py-2 rounded-lg cursor-not-allowed font-semibold">
                                        No Disponible
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Paginación -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <!-- Sin resultados -->
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No se encontraron productos</h3>
                    <p class="text-gray-600 mb-6">Intenta ajustar tus filtros o realizar una nueva búsqueda</p>
                    <a href="{{ route('products.index') }}" class="bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition font-semibold inline-block">
                        <i class="fas fa-redo mr-2"></i>Ver Todos los Productos
                    </a>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection

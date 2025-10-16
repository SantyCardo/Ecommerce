@extends('layouts.app')

@section('title', $product->name . ' - Mi E-commerce')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-6 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-orange-500">Inicio</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index') }}" class="hover:text-orange-500">Productos</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-orange-500">
            {{ $product->category->name }}
        </a>
        <span class="mx-2">/</span>
        <span class="text-gray-800 font-semibold">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <!-- Galería de Imágenes -->
        <div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-4">
                @if($product->images->count() > 0)
                    <img
                        id="mainImage"
                        src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                        alt="{{ $product->name }}"
                        class="w-full h-96 object-contain p-4"
                    >
                @else
                    <div class="w-full h-96 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-6xl text-gray-400"></i>
                    </div>
                @endif
            </div>

            <!-- Miniaturas -->
            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach($product->images as $image)
                        <button
                            onclick="changeMainImage('{{ asset('storage/' . $image->image_path) }}')"
                            class="border-2 border-transparent hover:border-orange-500 rounded-lg overflow-hidden transition"
                        >
                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-20 object-cover"
                            >
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Información del Producto -->
        <div>
            <div class="bg-white rounded-lg shadow-lg p-6">
                @if($product->brand)
                    <p class="text-orange-500 font-semibold mb-2">{{ $product->brand }}</p>
                @endif

                <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>

                <!-- Rating -->
                <div class="flex items-center mb-4">
                    <div class="text-yellow-400 text-lg">
                        @for($i = 0; $i < 5; $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <span class="text-gray-600 ml-2">({{ rand(50, 500) }} valoraciones)</span>
                </div>

                <!-- Precio -->
                <div class="mb-6 pb-6 border-b">
                    @if($product->discount_price)
                        <div class="flex items-center gap-3">
                            <span class="text-gray-400 line-through text-2xl">${{ number_format($product->price, 0) }}</span>
                            <span class="text-orange-500 font-bold text-4xl">${{ number_format($product->discount_price, 0) }}</span>
                            <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                -{{ $product->discount_percentage }}%
                            </span>
                        </div>
                        <p class="text-sm text-green-600 mt-2">
                            <i class="fas fa-check-circle"></i> Ahorras ${{ number_format($product->price - $product->discount_price, 0) }}
                        </p>
                    @else
                        <span class="text-orange-500 font-bold text-4xl">${{ number_format($product->price, 0) }}</span>
                    @endif
                </div>

                <!-- Stock -->
                <div class="mb-6">
                    @if($product->stock > 0)
                        <div class="flex items-center text-green-600 mb-2">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span class="font-semibold">En stock</span>
                            @if($product->stock < 10)
                                <span class="ml-2 text-orange-500">(Solo quedan {{ $product->stock }} unidades)</span>
                            @endif
                        </div>
                    @else
                        <div class="flex items-center text-red-600 mb-2">
                            <i class="fas fa-times-circle mr-2"></i>
                            <span class="font-semibold">Agotado</span>
                        </div>
                    @endif

                    <p class="text-sm text-gray-600">
                        <i class="fas fa-barcode mr-2"></i>SKU: {{ $product->sku }}
                    </p>
                </div>

                <!-- Cantidad y Agregar al Carrito -->
                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-6">
                        @csrf
                        <div class="flex gap-4">
                            <div class="flex items-center border rounded-lg">
                                <button
                                    type="button"
                                    onclick="decreaseQuantity()"
                                    class="px-4 py-3 hover:bg-gray-100 transition"
                                >
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input
                                    type="number"
                                    id="quantity"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    class="w-16 text-center border-x py-3 focus:outline-none"
                                    readonly
                                >
                                <button
                                    type="button"
                                    onclick="increaseQuantity({{ $product->stock }})"
                                    class="px-4 py-3 hover:bg-gray-100 transition"
                                >
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>

                            <button
                                type="submit"
                                class="flex-1 bg-orange-500 text-white py-3 px-6 rounded-lg hover:bg-orange-600 transition font-semibold text-lg"
                            >
                                <i class="fas fa-shopping-cart mr-2"></i>Agregar al Carrito
                            </button>
                        </div>
                    </form>

                    <button class="w-full border-2 border-orange-500 text-orange-500 py-3 px-6 rounded-lg hover:bg-orange-50 transition font-semibold mb-6">
                        <i class="fas fa-bolt mr-2"></i>Comprar Ahora
                    </button>
                @else
                    <button disabled class="w-full bg-gray-300 text-gray-600 py-3 px-6 rounded-lg cursor-not-allowed font-semibold mb-6">
                        Producto No Disponible
                    </button>
                @endif

                <!-- Información de Envío -->
                <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                    <div class="flex items-start">
                        <i class="fas fa-truck text-orange-500 mt-1 mr-3"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Envío gratis</p>
                            <p class="text-sm text-gray-600">En compras superiores a $50.000</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-shield-alt text-orange-500 mt-1 mr-3"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Garantía de devolución</p>
                            <p class="text-sm text-gray-600">30 días para devoluciones sin complicaciones</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-credit-card text-orange-500 mt-1 mr-3"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Pago seguro</p>
                            <p class="text-sm text-gray-600">Tus datos están protegidos</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs: Descripción, Especificaciones, Reviews -->
    <div class="bg-white rounded-lg shadow-lg mb-12">
        <div class="border-b">
            <nav class="flex">
                <button
                    onclick="showTab('description')"
                    id="tab-description"
                    class="px-6 py-4 font-semibold border-b-2 border-orange-500 text-orange-500"
                >
                    Descripción
                </button>
                <button
                    onclick="showTab('specifications')"
                    id="tab-specifications"
                    class="px-6 py-4 font-semibold text-gray-600 hover:text-orange-500 transition"
                >
                    Especificaciones
                </button>
                <button
                    onclick="showTab('reviews')"
                    id="tab-reviews"
                    class="px-6 py-4 font-semibold text-gray-600 hover:text-orange-500 transition"
                >
                    Reseñas ({{ rand(10, 200) }})
                </button>
            </nav>
        </div>

        <div class="p-6">
            <!-- Descripción -->
            <div id="content-description" class="tab-content">
                <h2 class="text-2xl font-bold mb-4">Acerca de este producto</h2>
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>

            <!-- Especificaciones -->
            <div id="content-specifications" class="tab-content hidden">
                <h2 class="text-2xl font-bold mb-4">Especificaciones técnicas</h2>
                <table class="w-full">
                    <tbody>
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-700 w-1/3">SKU</td>
                            <td class="py-3 text-gray-600">{{ $product->sku }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-700">Categoría</td>
                            <td class="py-3 text-gray-600">{{ $product->category->name }}</td>
                        </tr>
                        @if($product->brand)
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-700">Marca</td>
                            <td class="py-3 text-gray-600">{{ $product->brand }}</td>
                        </tr>
                        @endif
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-700">Disponibilidad</td>
                            <td class="py-3 text-gray-600">
                                @if($product->stock > 0)
                                    <span class="text-green-600 font-semibold">En stock ({{ $product->stock }} unidades)</span>
                                @else
                                    <span class="text-red-600 font-semibold">Agotado</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Reviews -->
            <div id="content-reviews" class="tab-content hidden">
                <h2 class="text-2xl font-bold mb-6">Valoraciones de clientes</h2>

                <!-- Resumen de valoraciones -->
                <div class="flex items-start gap-8 mb-8 p-6 bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <div class="text-5xl font-bold text-gray-800 mb-2">4.5</div>
                        <div class="text-yellow-400 text-xl mb-2">
                            @for($i = 0; $i < 5; $i++)
                                <i class="fas fa-star"></i>
                            @endfor
                        </div>
                        <p class="text-sm text-gray-600">{{ rand(50, 500) }} valoraciones</p>
                    </div>
                    <div class="flex-1">
                        @foreach([5,4,3,2,1] as $stars)
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-sm text-gray-600 w-12">{{ $stars }} <i class="fas fa-star text-yellow-400 text-xs"></i></span>
                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ rand(20, 90) }}%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-12">{{ rand(10, 80) }}%</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Reseñas individuales -->
                <div class="space-y-6">
                    @for($i = 0; $i < 3; $i++)
                        <div class="border-b pb-6">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ chr(65 + $i) }}
                                </div>
                                <div>
                                    <p class="font-semibold">Cliente {{ $i + 1 }}</p>
                                    <div class="text-yellow-400 text-sm">
                                        @for($j = 0; $j < 5; $j++)
                                            <i class="fas fa-star"></i>
                                        @endfor
                                    </div>
                                </div>
                                <span class="text-sm text-gray-500 ml-auto">Hace {{ rand(1, 30) }} días</span>
                            </div>
                            <h4 class="font-semibold mb-2">Excelente producto</h4>
                            <p class="text-gray-600">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Muy buena calidad y llegó en perfectas condiciones. Totalmente recomendado.
                            </p>
                        </div>
                    @endfor
                </div>

                <button class="mt-6 text-orange-500 font-semibold hover:text-orange-600">
                    Ver todas las reseñas <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Productos Relacionados -->
    @if($relatedProducts->count() > 0)
        <div class="mb-12">
            <h2 class="text-3xl font-bold mb-6">Productos Relacionados</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                        <a href="{{ route('products.show', $related->slug) }}">
                            <div class="relative overflow-hidden">
                                @if($related->primaryImage)
                                    <img
                                        src="{{ asset('storage/' . $related->primaryImage->image_path) }}"
                                        alt="{{ $related->name }}"
                                        class="w-full h-48 object-cover group-hover:scale-110 transition duration-300"
                                    >
                                @else
                                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-image text-3xl text-gray-400"></i>
                                    </div>
                                @endif
                            </div>
                        </a>
                        <div class="p-4">
                            <a href="{{ route('products.show', $related->slug) }}">
                                <h3 class="font-semibold text-gray-800 mb-2 hover:text-orange-500 transition line-clamp-2">
                                    {{ $related->name }}
                                </h3>
                            </a>
                            <div class="text-orange-500 font-bold text-lg">
                                ${{ number_format($related->final_price, 0) }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    function changeMainImage(imageSrc) {
        document.getElementById('mainImage').src = imageSrc;
    }

    function increaseQuantity(max) {
        const input = document.getElementById('quantity');
        const current = parseInt(input.value);
        if (current < max) {
            input.value = current + 1;
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('quantity');
        const current = parseInt(input.value);
        if (current > 1) {
            input.value = current - 1;
        }
    }

    function showTab(tabName) {
        // Ocultar todos los contenidos
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        // Remover estilos activos de todos los tabs
        document.querySelectorAll('nav button').forEach(tab => {
            tab.classList.remove('border-orange-500', 'text-orange-500');
            tab.classList.add('text-gray-600');
        });

        // Mostrar contenido seleccionado
        document.getElementById('content-' + tabName).classList.remove('hidden');

        // Activar tab seleccionado
        const activeTab = document.getElementById('tab-' + tabName);
        activeTab.classList.add('border-orange-500', 'text-orange-500');
        activeTab.classList.remove('text-gray-600');
    }
</script>
@endpush
@endsection

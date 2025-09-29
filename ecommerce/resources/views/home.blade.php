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
                    <h3 class="font-semibold">Compra Seg

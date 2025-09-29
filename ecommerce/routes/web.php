<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('products',function(){
    return "Listado de Productos";
});

Route::get('products/create', function () {
    return "FORMULARIO DE CREACION DE PRODUCTOS";
});

Route::get('products/{name}',function($name){
    return "detalle de cada producto" . $name;
});

Route::get('products/producto-2',function(){
    return "detalle de cada producto";
});

Route::get('products/producto-3',function(){
    return "detalle de cada producto";
});
Route::get('/perfil', function () {
    return view('welcome');
});

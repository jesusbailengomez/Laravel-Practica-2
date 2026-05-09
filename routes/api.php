<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\PedidoController;
use App\Http\Controllers\Api\FacturaController;

Route::get('/clientes/{id}/pedidos', [ClienteController::class, 'pedidos']);
Route::get('/pedidos/{id}/cliente', [PedidoController::class, 'cliente']);
Route::get('/pedidos/{id}/factura', [PedidoController::class, 'factura']);
Route::get('/facturas/{id}/pedido', [FacturaController::class, 'pedido']);



/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

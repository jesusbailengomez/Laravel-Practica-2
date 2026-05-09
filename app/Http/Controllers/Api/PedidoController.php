<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pedido;

class PedidoController extends Controller
{
    public function cliente($id){
        $pedido = Pedido::findOrFail($id);

        return response()->json($pedido->cliente);
    }

    public function factura($id){
        $pedido = Pedido::findOrFail($id);

        return response()->json($pedido->factura);
    }
}

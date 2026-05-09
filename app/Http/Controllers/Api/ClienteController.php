<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function pedidos($id){

        $cliente = Cliente::findOrFail($id);

        return response()->json($cliente->pedidos);

    }
}

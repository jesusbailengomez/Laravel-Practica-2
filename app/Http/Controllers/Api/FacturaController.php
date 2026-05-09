<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Factura;

class FacturaController extends Controller
{
    public function pedido($id){
        $factura = Factura::findOrFail($id);

        return response()->json($factura->pedido);
    }
}

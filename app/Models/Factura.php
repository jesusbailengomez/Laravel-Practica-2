<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Factura extends Model
{
    protected $fillable = [
        'numero_factura',
        'fecha',
        'pedido_id',
    ];

    public function pedido():BelongsTo{
        return $this->belongsTo(Pedido::class);
    }
}

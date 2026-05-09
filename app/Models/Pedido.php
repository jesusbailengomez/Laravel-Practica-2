<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pedido extends Model
{
    protected $fillable = [
        'producto',
        'cantidad',
        'precio',
        'cliente_id',
    ];

    public function cliente():BelongsTo{
        return $this->belongsTo(Cliente::class);
    }

    public function factura():HasOne{
        return $this->hasOne(Factura::class);
    }
}

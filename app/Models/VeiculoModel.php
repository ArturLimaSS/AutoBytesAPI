<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VeiculoModel extends Model
{
    protected $fillable = [
        "placa",
        "ano",
        "modelo",
        "marca",
        "cor",
        "cliente_id",
    ];

    protected $table = "tb_veiculo";
}

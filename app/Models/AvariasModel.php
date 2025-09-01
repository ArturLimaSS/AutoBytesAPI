<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvariasModel extends Model
{
    protected $fillable = [
        "orcamento_id",
        "oficina_id",
        "peca",
        "detalhes",
        "ativo",
    ];

    protected $table = "tb_avarias";
}

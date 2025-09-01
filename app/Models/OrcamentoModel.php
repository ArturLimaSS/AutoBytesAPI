<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrcamentoModel extends Model
{
    protected $table = "tb_orcamento";

    protected $fillable = [
        "cliente_id",
        "veiculo_id",
        "oficina_id",
        "data_prevista",
        "aprovado",
    ];
}

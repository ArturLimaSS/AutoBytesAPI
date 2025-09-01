<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicoModel extends Model
{
    protected $fillable = [
        "orcamento_id",
        "peca",
        "preco",
        "nome",
        "ativo",
    ];

    protected $table = "tb_servicos";
}

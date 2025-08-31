<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteModel extends Model
{
    protected $table = "tb_cliente";

    protected $fillable = [
        "cliente_nome",
        "oficina_id",
        "cpf",
        "telefone",
        "email",
        "cep",
        "rua",
        "numero",
        "bairro",
        "cidade",
        "estado",
        "ativo",
    ];
}

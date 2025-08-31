<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OficinaUserModel extends Model
{
    protected $table = "tb_oficina_user";
    protected $fillable = [
        "oficina_id",
        "user_id",

        // TODO: Adicionar ativo na tabela
    ];
}

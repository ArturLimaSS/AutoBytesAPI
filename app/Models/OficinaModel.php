<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OficinaModel extends Model
{
    protected $table = "tb_oficina";
    protected $fillable = [
        "nome",
        "documento",
        "cep",
        "rua",
        "numero",
        "bairro",
        "cidade",
        "uf",
        "ativo"
    ];
}

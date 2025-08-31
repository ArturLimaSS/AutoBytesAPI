<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_orcamento', function (Blueprint $table) {
            $table->id();
            $table->integer("cliente_id");
            $table->integer("veiculo_id");
            $table->integer("oficina_id");
            $table->date("data_prevista")->default(now());
            $table->boolean("aprovado")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_orcamento');
    }
};

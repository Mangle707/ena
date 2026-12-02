<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();//todos ja vem com a configuraçao de not null para poder deixar como null se usa nullable();
           $table->string('nome', 100);->nullable();
           $table->decimal('preco', 10, 2);
           $table->integer('quantidade');->default(10);
           $table->timestamps();//salva a data de algo que foi salvo ou atualizado
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('produtos');
    }
};

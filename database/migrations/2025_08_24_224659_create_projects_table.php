<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained();
            $table->foreignId('user_id')->constrained();

            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('status', ['planejamento', 'ativo', 'pausado', 'finalizado']);
            $table->enum('billing_type', ['fixed', 'hourly']);
            $table->decimal('fixed_price', 8, 2)->nullable();
            $table->decimal('hourly_rate', 8, 2)->nullable();

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

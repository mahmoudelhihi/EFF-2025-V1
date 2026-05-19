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
        Schema::create('changements', function (Blueprint $table) {
            $table->id();
            $table->date('date_changement');
            $table->string('raison');
            // foreign key velo
            $table->foreignId('id_velo')->constrained('velos')->references('id');
            // foreign key id_ancienne_batterie du table betteries
            $table->foreignId('id_ancienne_batterie')->constrained('batteries')->references('id');
            // foreign key id_nouvelle_batterie du table betteries
            $table->foreignId('id_nouvelle_batterie')->constrained('batteries')->references('id');
            // foreign key technicien
            $table->foreignId('id_technicien')->constrained('techniciens')->references('id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('changements');
    }
};

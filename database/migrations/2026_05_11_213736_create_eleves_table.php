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
        // Schema::create('eleves', function (Blueprint $table) {

        //     // type: string, integer, 
        //     $table->id();
        //     $table->string('nom')->default('ahmed');
        //     // group [G1, G2, G3]
        //     $table->enum('groupe' ,['G1', 'G2', 'G3']);
            
        //     $table->date("date_naissance");
        //     $table->integer('age')->nullable(); // nullable
        //     // $table->text('story')->unique()->nullable(); // unique + nullabe


        //     // FEIGN KEY ... CONSTRAIMED ... REFRENCES ...
        //     $table->foreignId('user_id')->constrained('users')->references('id');
        //                       //table_id   //
        //     $table->foreignId('user_id')->constrained();
        //     // created_at, updated_at
        //     // $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eleves');
    }
};


/**
 * Les commandes du Laravel:
 * php artisan make:model
 * php artisan make:view
 * php artisan make:controller
 * -----------
 * php artisan make:migration
 * php artisan migrate (applique une migration)
 * php artisan migrate:roollback ( inverser derniere modification)
 * php artisan migrate:reset
 * -----------
 */
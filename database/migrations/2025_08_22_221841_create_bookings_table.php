<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Pour l’instant on confirme directement (pas de workflow d’approbation)
            $table->string('status')->default('confirmed'); // confirmed|cancelled (évolutif)
            $table->timestamps();

            $table->unique(['shift_id','user_id']); // un user ne peut pas réserver 2x le même shift
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

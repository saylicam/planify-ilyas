<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('clockings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['in','out'])->default('in'); // si tu veux aussi le “dépointage”
            $table->timestamp('occurred_at');                  // quand l’employé a pointé
            $table->string('flag')->nullable();                // early | during | after
            $table->integer('delta_minutes')->nullable();      // minutes d’écart vs début/fin
            $table->json('meta')->nullable();                  // extensible (ip, device, etc.)
            $table->timestamps();

            $table->index(['user_id','shift_id','occurred_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('clockings');
    }
};

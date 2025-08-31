<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
            $table->timestamp('clock_in')->nullable();
            $table->timestamp('clock_out')->nullable();
            $table->string('source')->nullable(); // 'pin'
            $table->timestamps();
            $table->unique(['user_id','shift_id']); // 1 fiche de pointage par shift
        });
    }
    public function down(): void {
        Schema::dropIfExists('attendances');
    }
};

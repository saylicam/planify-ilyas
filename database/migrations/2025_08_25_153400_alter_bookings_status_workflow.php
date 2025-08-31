<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // On standardise: tinyint 0=pending,1=approved,2=rejected
            $table->tinyInteger('status')->default(0)->comment('0=pending,1=approved,2=rejected')->change();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->tinyInteger('status')->default(1)->change(); // reviens à ce que tu avais si besoin
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_path')->nullable()->after('email');
            $table->string('locale', 5)->default('fr')->after('avatar_path');
            $table->string('timezone')->default('Europe/Brussels')->after('locale');
            $table->boolean('notify_mail')->default(true)->after('timezone');
            $table->boolean('notify_inapp')->default(true)->after('notify_mail');
            $table->string('pin_hash')->nullable()->after('password'); // 6 chiffres hashés
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar_path','locale','timezone','notify_mail','notify_inapp','pin_hash']);
        });
    }
};

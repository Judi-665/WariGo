<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('boutique_nom')->nullable()->after('name');
            $table->string('telephone')->nullable()->after('boutique_nom');
            $table->timestamp('trial_ends_at')->nullable()->after('telephone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['boutique_nom', 'telephone', 'trial_ends_at']);
        });
    }
};
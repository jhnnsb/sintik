<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->boolean('ditinjau')->default(false)->after('status');
            $table->timestamp('ditinjau_pada')->nullable()->after('ditinjau');
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropColumn(['ditinjau', 'ditinjau_pada']);
        });
    }
};

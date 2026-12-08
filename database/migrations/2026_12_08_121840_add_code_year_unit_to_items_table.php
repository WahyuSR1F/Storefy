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
        Schema::table('items', function (Blueprint $table) {
            $table->string('code')->nullable()->after('name');
            $table->integer('year')->nullable()->after('code');
            $table->string('unit')->nullable()->default('unit')->after('quantity');
            $table->unique('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'year', 'unit']);
        });
    }
};

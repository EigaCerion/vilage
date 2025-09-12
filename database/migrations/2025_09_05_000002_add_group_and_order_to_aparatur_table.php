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
        Schema::table('aparatur', function (Blueprint $table) {
            $table->string('group')->nullable()->after('photo');
            $table->integer('sort_order')->default(0)->after('group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aparatur', function (Blueprint $table) {
            $table->dropColumn(['group', 'sort_order']);
        });
    }
};

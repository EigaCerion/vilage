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
        Schema::create('ppid_documents', function (Blueprint $table) {
           $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category'); // e.g., 'Berkala', 'Setiap Saat', 'Serta Merta'
            $table->string('file_path')->nullable(); // Path ke file yang diupload
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppid_documents');
    }
};

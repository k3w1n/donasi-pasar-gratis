<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->constrained()->onDelete('cascade');
            $table->string('photo_url', 500);
            $table->string('firebase_path', 500);
            $table->boolean('is_primary')->default(false);
            $table->timestamp('uploaded_at')->useCurrent();

            $table->index('donation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_photos');
    }
};

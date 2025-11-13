<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('donation_code', 50)->unique();
            $table->foreignId('donor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('community_id')->nullable()->constrained('users')->onDelete('set null');

            // Detail Barang
            $table->string('item_category', 100);
            $table->string('item_name');
            $table->integer('quantity');
            $table->string('unit', 50)->default('pcs');
            $table->enum('condition', ['baru', 'layak_pakai', 'perlu_perbaikan'])->default('layak_pakai');
            $table->text('description')->nullable();

            // Lokasi Pickup
            $table->text('pickup_address');
            $table->decimal('pickup_latitude', 10, 8)->nullable();
            $table->decimal('pickup_longitude', 11, 8)->nullable();
            $table->text('pickup_notes')->nullable();

            // Status
            $table->enum('status', [
                'pending',
                'accepted',
                'picked_up',
                'distributed',
                'cancelled',
                'rejected'
            ])->default('pending');

            // Timeline
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('distributed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('donor_id');
            $table->index('community_id');
            $table->index('status');
            $table->index('item_category');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};

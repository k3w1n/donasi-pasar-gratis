<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove password column (kita pakai Firebase Auth)
            $table->dropColumn('password');

            // Add Firebase UID
            $table->string('firebase_uid')->unique()->after('id');

            // Add role
            $table->enum('role', ['donatur', 'komunitas'])->after('email');

            // Add phone
            $table->string('phone', 20)->nullable()->after('email_verified_at');

            // Add photo URL
            $table->string('photo_url', 500)->nullable()->after('phone');

            // Fields untuk Komunitas
            $table->string('organization_name')->nullable()->after('photo_url');
            $table->text('description')->nullable()->after('organization_name');
            $table->text('address')->nullable()->after('description');
            $table->decimal('latitude', 10, 8)->nullable()->after('address');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');

            // Status & FCM
            $table->boolean('is_active')->default(true)->after('longitude');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->string('fcm_token', 500)->nullable()->after('last_login_at');

            // Indexes
            $table->index('firebase_uid');
            $table->index('email');
            $table->index('role');
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password');
            $table->dropColumn([
                'firebase_uid',
                'role',
                'phone',
                'photo_url',
                'organization_name',
                'description',
                'address',
                'latitude',
                'longitude',
                'is_active',
                'last_login_at',
                'fcm_token'
            ]);
        });
    }
};

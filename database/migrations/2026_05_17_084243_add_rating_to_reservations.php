<?php
 
// ══════════════════════════════════════════════════════════════
// 1. MIGRATION
// File: database/migrations/xxxx_add_rating_to_reservations.php
// Jalankan: php artisan make:migration add_rating_to_reservations
// ══════════════════════════════════════════════════════════════
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Rating 1–5 dari admin
            $table->unsignedTinyInteger('rating')->nullable()->after('status');
            // Ulasan teks dari admin
            $table->text('rating_note')->nullable()->after('rating');
            // Waktu dinilai
            $table->timestamp('rated_at')->nullable()->after('rating_note');
        });
    }
 
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['rating', 'rating_note', 'rated_at']);
        });
    }
};
 
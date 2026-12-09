<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('landing_popups', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text', 100)->nullable();
            $table->string('title', 200)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path', 500)->nullable();
            $table->string('link_url', 500)->nullable();
            $table->string('cta_text', 100)->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        DB::table('landing_popups')->insert([
            'badge_text' => 'Promo Spesial BSD',
            'title' => 'Paket Virtual Office & Private Office Siap Pakai',
            'description' => 'Dapatkan alamat domisili komersial resmi di Greenwich Business Park, BSD City untuk pendirian PT/CV dan pengurusan PKP.',
            'image_path' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
            'link_url' => '#virtual-office',
            'cta_text' => 'Lihat Paket VO',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_popups');
    }
};

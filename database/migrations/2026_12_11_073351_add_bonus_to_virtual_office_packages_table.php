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
        Schema::table('virtual_office_packages', function (Blueprint $table) {
            $table->text('bonus')->nullable()->after('cta_link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('virtual_office_packages', function (Blueprint $table) {
            $table->dropColumn('bonus');
        });
    }
};

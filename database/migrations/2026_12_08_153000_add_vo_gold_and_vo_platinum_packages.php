<?php

use App\Models\VirtualOfficePackage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (DatabaseSeeder::defaultVirtualOfficePackagesData() as $pkgData) {
            VirtualOfficePackage::updateOrCreate(
                ['slug' => $pkgData['slug']],
                $pkgData
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        VirtualOfficePackage::whereIn('slug', ['vo-gold', 'vo-platinum'])->delete();
        VirtualOfficePackage::where('slug', 'penerbitan-cv-vo')->update(['order_position' => 2]);
        VirtualOfficePackage::where('slug', 'penerbitan-pt-vo')->update(['order_position' => 3]);
    }
};

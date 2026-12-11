<?php

use App\Models\HeroSlide;
use App\Models\VirtualOfficePackage;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $replacements = [
            '6281908797799' => '6285183440300',
            '081908797799' => '6285183440300',
        ];

        HeroSlide::all()->each(function (HeroSlide $slide) use ($replacements) {
            $updated = false;
            foreach (['cta_primary_link', 'cta_secondary_link'] as $field) {
                $val = $slide->{$field};
                if (! empty($val)) {
                    $newVal = str_replace(array_keys($replacements), array_values($replacements), $val);
                    if ($newVal !== $val) {
                        $slide->{$field} = $newVal;
                        $updated = true;
                    }
                }
            }
            if ($updated) {
                $slide->save();
            }
        });

        VirtualOfficePackage::all()->each(function (VirtualOfficePackage $pkg) use ($replacements) {
            if (! empty($pkg->cta_link)) {
                $newVal = str_replace(array_keys($replacements), array_values($replacements), $pkg->cta_link);
                if ($newVal !== $pkg->cta_link) {
                    $pkg->update(['cta_link' => $newVal]);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reversal needed
    }
};

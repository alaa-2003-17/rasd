<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Governorate;
use App\Models\Neighborhood;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['gov' => 'شمال غزة', 'areas' => ['جباليا', 'بيت لاهيا', 'بيت حانون']],
            ['gov' => 'غزة', 'areas' => ['الرمال', 'الشجاعية', 'تل الهوا', 'الزيتون', 'الشيخ رضوان']],
            ['gov' => 'الوسطى', 'areas' => ['دير البلح', 'النصيرات', 'البريج', 'المغازي']],
            ['gov' => 'خان يونس', 'areas' => ['وسط البلد', 'بني سهيلا', 'عبسان الكبيرة', 'القرارة', 'خزاعة']],
            ['gov' => 'رفح', 'areas' => ['الشابورة', 'تل السلطان', 'الجنينة', 'البرازيل']],
        ];

        foreach ($locations as $item) {
            $gov = Governorate::create([
                'governorate_name' => $item['gov'],
            ]);

            foreach ($item['areas'] as $area) {
                Neighborhood::create([
                    'neighborhood_name' => $area,
                    'governorate_id' => $gov->id,
                ]);
            }
        }
    }
}

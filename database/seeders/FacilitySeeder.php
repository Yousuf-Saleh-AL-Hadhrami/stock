<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('facilities')->insert([
            ['id' => 1, 'facility_name' => 'مكتب إداري'],
            ['id' => 2, 'facility_name' => 'مختبر الحاسوب 1'],
            ['id' => 3, 'facility_name' => 'مختبر الحاسوب 2'],
            ['id' => 4, 'facility_name' => 'مركز مصادر التعلم'],
            ['id' => 5, 'facility_name' => 'صف دراسي'],
            ['id' => 6, 'facility_name' => 'قاعة متعددة الأغراض'],
            ['id' => 7, 'facility_name' => 'مختبرات العلوم'],
            ['id' => 8, 'facility_name' => 'أخرى'],
        ]);
    }
}
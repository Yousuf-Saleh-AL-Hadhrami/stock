<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacilitiesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('facilities')->insert([
            ['facility_name' => 'مكتب إداري'],
            ['facility_name' => 'مختبر الحاسوب 1'],
            ['facility_name' => 'مختبر الحاسوب 2'],
            ['facility_name' => 'مركز مصادر التعلم'],
            ['facility_name' => 'صف دراسي'],
            ['facility_name' => 'قاعة متعددة الأغراض'],
            ['facility_name' => 'مختبرات العلوم'],
            ['facility_name' => 'أخرى'],
        ]);
    }
}
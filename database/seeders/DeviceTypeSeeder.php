<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeviceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('device_types')->insert([
            [
                'id' => 1,
                'name' => 'حاسوب محمول',
                'created_at' => now(),
                
            
            ],
            [
                'id' => 2,
                'name' => 'بروكسيما',
                'created_at'=> now(),
                
            ],
            [
                'id' => 3,
                'name' => 'سماعة رأس',
                'created_at'=> now(),
               
            ],
            [
                'id' => 4,
                'name' => 'وصلات مساعدة',
                'created_at'=> now(),
                
            ],
            [
                'id' => 5,
                'name' => 'قارئ بطاقة',
                'created_at'=> now(),
               
            ],
            [
                'id' => 6,
                'name' => 'كاميرا ويب',
                'created_at'=> now(),
                
            ],
            [
                'id' => 7,
                'name' => 'مؤشر عرض',
                'created_at'=> now(),
              
            ],
            [
                'id' => 8,
                'name' => 'شاشات تلفزيون',
                'created_at'=> now(),
           
            ],
        ]);
    }
}

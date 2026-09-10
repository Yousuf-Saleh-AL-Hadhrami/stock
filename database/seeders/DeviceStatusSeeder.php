<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeviceStatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('device_status')->insert([
            [
                'id' => 1,
                'dstatus' => 'متوفر',
            ],
            [
                'id' => 2,
                'dstatus' => 'غير متوفر',
            ],
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void            
    {
        DB::table('sections')->insert([
            ['name' => 'مكتب المدير العام', 'department_id' => 1],
            ['name' => 'قسم أمن المديرية', 'department_id' => 1],
            ['name' => 'قسم التنسيق والمتابعة', 'department_id' => 1],
            ['name' => 'قسم البريد والوثائق', 'department_id' => 1],
            ['name' => 'قسم التواصل والإعلام', 'department_id' => 1],
            ['name' => 'قسم الشؤون القانونية', 'department_id' => 1],
            ['name' => 'قسم الابتكار والأولمبياد العلمي', 'department_id' => 1],
            ['name' => 'قسم خدمة المراجعين', 'department_id' => 1],

            ['name' => 'مكتب الشؤون الإدارية', 'department_id' => 2],
            ['name' => 'قسم التعيينات والتنقلات', 'department_id' => 2],
            ['name' => 'قسم الموارد البشرية', 'department_id' => 2],
            ['name' => 'قسم التدريب والتأهيل', 'department_id' => 2],
            ['name' => 'قسم رعاية الموظفين', 'department_id' => 2],

            ['name' => 'مكتب الشؤون المالية', 'department_id' => 3],
            ['name' => 'قسم المخازن', 'department_id' => 3],
            ['name' => 'قسم الإيرادات والمصروفات', 'department_id' => 3],
            ['name' => 'قسم الموازنة', 'department_id' => 3],

            ['name' => 'مكتب تقنية المعلومات', 'department_id' => 4],
            ['name' => 'قسم نظم المعلومات', 'department_id' => 4],
            ['name' => 'قسم الدعم الفني وإدارة الأجهزة', 'department_id' => 4],
            ['name' => 'قسم الشبكات والاتصالات', 'department_id' => 4],

            ['name' => 'مكتب التخطيط والتطوير', 'department_id' => 5],
            ['name' => 'قسم تخطيط الاحتياجات التعليمية', 'department_id' => 5],
            ['name' => 'قسم الإحصاء والمعلومات', 'department_id' => 5],
            ['name' => 'قسم الجودة', 'department_id' => 5],

            ['name' => 'مكتب المدارس الخاصة', 'department_id' => 6],
            ['name' => 'قسم التراخيص', 'department_id' => 6],
            ['name' => 'قسم التعليم المبكر', 'department_id' => 6],

            ['name' => 'مكتب التربية الخاصة والتعليم المستمر', 'department_id' => 7],
            ['name' => 'قسم التربية الخاصة', 'department_id' => 7],
            ['name' => 'قسم التعلم مدى الحياة', 'department_id' => 7],

            ['name' => 'مكتب الإشراف التربوي', 'department_id' => 8],
            ['name' => 'قسم الإشراف الفني', 'department_id' => 8],
            ['name' => 'قسم الإدارة المدرسية', 'department_id' => 8],

            ['name' => 'مكتب القياس والتقويم', 'department_id' => 9],
            ['name' => 'قسم الامتحانات', 'department_id' => 9],
            ['name' => 'قسم الشهادات', 'department_id' => 9],

            ['name' => 'مكتب التوجيه المهني', 'department_id' => 10],
            ['name' => 'قسم الإرشاد الطلابي', 'department_id' => 10],

            ['name' => 'إدارة التربية والتعليم بسمائل', 'department_id' => 11],
            ['name' => 'قسم الشؤون الإدارية', 'department_id' => 11],

            ['name' => 'مكتب المشاريع والخدمات', 'department_id' => 12],
            ['name' => 'قسم الصيانة', 'department_id' => 12],
            ['name' => 'قسم المشتريات', 'department_id' => 12],
        ]);
    }
}



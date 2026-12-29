<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | جلب جميع الصلاحيات من config/permissions.php
        |--------------------------------------------------------------------------
        */

        $permissionsConfig = config('permissions');

        $permissions = [];

        foreach ($permissionsConfig as $group) {

            // صلاحية مباشرة مثل view_dashboard
            if (is_string($group)) {
                $permissions[] = $group;

                continue;
            }

            // مجموعة صلاحيات
            if (is_array($group)) {

                foreach ($group as $permission => $label) {
                    $permissions[] = $permission;
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | إنشاء / تحديث دور مشرف النظام
        |--------------------------------------------------------------------------
        */

        $adminRole = Role::updateOrCreate(
            [
                'name' => 'مدير النظام',
            ],
            [
                'permissions' => $permissions,
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | إنشاء / تحديث مستخدم المشرف
        |--------------------------------------------------------------------------
        */

        $user = User::updateOrCreate(
            [
                'username' => 'admin',
            ],
            [
                'fname' => 'يوسف',

                'sname' => 'صالح',

                'lname' => 'عيسى',

                'tname' => 'الحضرمي',

                'email' => 'admin@example.com',

                'password' => Hash::make('admin@1234567'),

                'role' => 'admin',

                'active' => 1,

                'phone' => '00000000',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | ربط المستخدم بالدور
        |--------------------------------------------------------------------------
        */

        $user->roles()->sync([
            $adminRole->id,
        ]);
    }
}

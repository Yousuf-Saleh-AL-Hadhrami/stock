<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\In;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

    // Gate::before(function ($user, $ability) {
    //     if ($user->id === 1) { // افترض أن المستخدم صاحب ID = 1 هو المدير الأعلى
    //         return true; // يمنح جميع الصلاحيات للمستخدمين الذين لديهم is_admin = true
    //     }
    // });

    
    //     Gate::define('users.index', function( $user) {

    //     //user has relationship with roles and roles have relationship with abilities
    //     foreach($user->roles as $role) {
    //         if(in_array('users.index', $role->abilities)) {
    //             return true;
    //         }
    //     }
    //     return false;
    //     });

    // }

       // هنا عرفنا كل الصلاحيات في ملف config/permissions.php
        // foreach (config('permissions') as $permission => $label) {
        //     Gate::define($permission, function ($user) use ($permission) {
        //          return $user->hasPermission($permission);
        //     });
        // }

            foreach (config('permissions') as $key => $value) {

        // إذا كان القسم فيه صلاحيات (array داخلي)
        if (is_array($value)) {

            foreach ($value as $permission => $label) {

                Gate::define($permission, function ($user) use ($permission) {
                    return $user->hasPermission($permission);
                });

            }

        } else {

            // صلاحية مباشرة مثل view_dashboard
            Gate::define($key, function ($user) use ($key) {
                return $user->hasPermission($key);
            });

        }
    }



    }
}

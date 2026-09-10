<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DeviceOrder extends Model
{
    public $timestamps = false;

    /**
     * Get merged orders (employee + school)
     */
// public static function getAll($filters = [])
// {
//     $type = $filters['type'] ?? null;
//     $search = $filters['search'] ?? null;
//     $requestType = $filters['request_type'] ?? null;


//     /*
//     |--------------------------------------------------------------------------
//     | طلبات الموظفين
//     |--------------------------------------------------------------------------
//     */

//     $employeeQuery = DB::table('employee_device_orders')
//         ->selectRaw("
//             id,
//             1 as type,
//             employee_name as name,
//             job_number,
//             request_type,
//             correspondence_no,
//             order_date,
//             notes,
//             created_at
//         ");


//     if ($type == 2) {
//         $employeeQuery->whereRaw('1 = 0');
//     }


//     if ($requestType) {
//         $employeeQuery->where('request_type', $requestType);
//     }


//     if ($search) {

//         $employeeQuery->where(function ($q) use ($search) {

//             $q->where('employee_name', 'like', "%{$search}%")
//               ->orWhere('job_number', 'like', "%{$search}%")
//               ->orWhere('correspondence_no', 'like', "%{$search}%");

//         });

//     }



//     /*
//     |--------------------------------------------------------------------------
//     | طلبات المدارس
//     |--------------------------------------------------------------------------
//     */

//     $schoolQuery = DB::table('school_device_orders as s')

//         ->leftJoin('expenses.applicants as a', function ($join) {

//             $join->on('a.id', '=', 's.school_id')
//                  ->where('a.applicant_type_id', 2);

//         })

//         ->selectRaw("
//             s.id,
//             2 as type,
//             a.applicant_name as name,
//             '' as job_number,
//             s.request_type,
//             s.correspondence_no,
//             s.order_date,
//             s.notes,
//             s.created_at
//         ");



//     if ($type == 1) {
//         $schoolQuery->whereRaw('1 = 0');
//     }



//     if ($requestType) {

//         $schoolQuery->where('s.request_type', $requestType);

//     }



//     if ($search) {

//         $schoolQuery->where(function ($q) use ($search) {

//             $q->where('a.applicant_name', 'like', "%{$search}%")
//               ->orWhere('s.correspondence_no', 'like', "%{$search}%");

//         });

//     }



//     /*
//     |--------------------------------------------------------------------------
//     | دمج الطلبات
//     |--------------------------------------------------------------------------
//     */

//     return $employeeQuery->unionAll($schoolQuery);
// }

public static function getAll(array $filters = [])
{
    /*
    |--------------------------------------------------------------------------
    | طلبات الموظفين
    |--------------------------------------------------------------------------
    */

    $employeeOrders = DB::table('employee_device_orders as e')
        ->leftJoin('departments as d', 'd.id', '=', 'e.department_id')
        ->leftJoin('sections as sec', 'sec.id', '=', 'e.section_id')
        ->select(
            'e.id',
            DB::raw('1 as type'),
            'e.employee_name as name',
            'e.job_number',
            'e.request_type',
            'e.correspondence_no',
            'e.order_date',
            'e.notes',
            'e.received_status',
            'e.created_at',
            'd.name as department_name',
            'sec.name as section_name'
        );

    /*
    |--------------------------------------------------------------------------
    | طلبات المدارس
    |--------------------------------------------------------------------------
    */

    $schoolOrders = DB::table('school_device_orders as s')
        ->leftJoin('expenses.applicants as a', function ($join) {
            $join->on('a.id', '=', 's.school_id')
                ->where('a.applicant_type_id', '=', 2);
        })
        ->select(
            's.id',
            DB::raw('2 as type'),
            DB::raw("COALESCE(a.applicant_name, 'مدرسة غير معروفة') as name"),
            DB::raw("'' as job_number"),
            's.request_type',
            's.correspondence_no',
            's.order_date',
            's.notes',
            's.received_status',
            's.created_at',
            DB::raw("NULL as department_name"),
            DB::raw("NULL as section_name")
        );

    /*
    |--------------------------------------------------------------------------
    | دمج طلبات الموظفين والمدارس
    |--------------------------------------------------------------------------
    */

    $query = DB::query()
        ->fromSub($employeeOrders->unionAll($schoolOrders), 'temp_table');

    /*
    |--------------------------------------------------------------------------
    | فلترة حسب النوع
    |--------------------------------------------------------------------------
    | 1 = طلب موظف
    | 2 = طلب مدرسة
    */

    if (!empty($filters['type'])) {
        $query->where('type', $filters['type']);
    }

    /*
    |--------------------------------------------------------------------------
    | فلترة حسب نوع الطلب
    |--------------------------------------------------------------------------
    */

    if (!empty($filters['request_type'])) {
        $query->where('request_type', $filters['request_type']);
    }

    /*
    |--------------------------------------------------------------------------
    | البحث
    |--------------------------------------------------------------------------
    */

    if (!empty($filters['search'])) {
        $search = $filters['search'];

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('job_number', 'like', "%{$search}%")
                ->orWhere('correspondence_no', 'like', "%{$search}%")
                ->orWhere('department_name', 'like', "%{$search}%")
                ->orWhere('section_name', 'like', "%{$search}%")
                ->orWhere('notes', 'like', "%{$search}%");
        });
    }

    return $query;
}

}
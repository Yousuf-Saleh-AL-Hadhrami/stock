<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use AuthorizesRequests;


    public function index()
{
    $this->authorize('dashboard.view');

    /*
    |--------------------------------------------------------------------------
    | إحصائيات عامة
    |--------------------------------------------------------------------------
    */

    $totalDevices = DB::table('devices')->count();

    $devicesByStatus = [
        'active'    => DB::table('devices')->where('status', 'active')->count(),
        'damaged'   => DB::table('devices')->where('status', 'damaged')->count(),
        'in_repair' => DB::table('devices')->where('status', 'in_repair')->count(),
        'lost'      => DB::table('devices')->where('status', 'lost')->count(),
    ];

    $totalDeviceTypes = DB::table('device_types')->count();
    $totalBrands      = DB::table('device_brands')->count();
    $totalModels      = DB::table('device_models')->count();

    $totalWarehouses = DB::table('warehouses')->count();

    $activeWarehouses = DB::table('warehouses')
        ->where('active', 1)
        ->count();

    $totalDepartments = DB::table('departments')->count();
    $totalSections    = DB::table('sections')->count();

    /*
    |--------------------------------------------------------------------------
    | المدارس من قاعدة بيانات expenses
    |--------------------------------------------------------------------------
    */

    $totalSchools = DB::connection('expenses')
        ->table('applicants')
        ->where('applicant_type_id', 2)
        ->count();

    $totalUsers = DB::table('users')->count();

    $activeUsers = DB::table('users')
        ->where('active', 1)
        ->count();

    /*
    |--------------------------------------------------------------------------
    | إحصائيات الطلبات
    |--------------------------------------------------------------------------
    */

    $employeeOrdersTotal = DB::table('employee_device_orders')->count();
    $schoolOrdersTotal   = DB::table('school_device_orders')->count();

    $totalOrders = $employeeOrdersTotal + $schoolOrdersTotal;

    $employeeReceived = DB::table('employee_device_orders')
        ->where('received_status', 'received')
        ->count();

    $schoolReceived = DB::table('school_device_orders')
        ->where('received_status', 'received')
        ->count();

    $receivedOrders = $employeeReceived + $schoolReceived;

    $notReceivedOrders = $totalOrders - $receivedOrders;

    $newEmployeeOrders = DB::table('employee_device_orders')
        ->where('request_type', 'new')
        ->count();

    $newSchoolOrders = DB::table('school_device_orders')
        ->where('request_type', 'new')
        ->count();

    $replaceEmployeeOrders = DB::table('employee_device_orders')
        ->where('request_type', 'replace')
        ->count();

    $replaceSchoolOrders = DB::table('school_device_orders')
        ->where('request_type', 'replace')
        ->count();

    $newOrders = $newEmployeeOrders + $newSchoolOrders;

    $replaceOrders = $replaceEmployeeOrders + $replaceSchoolOrders;

    /*
    |--------------------------------------------------------------------------
    | إحصائيات العهد
    |--------------------------------------------------------------------------
    */

    $totalCustodyForms = DB::table('custody_forms')->count();

    $signedCustodyForms = DB::table('custody_forms')
        ->whereNotNull('recipient_signature')
        ->count();

    $unsignedCustodyForms = DB::table('custody_forms')
        ->whereNull('recipient_signature')
        ->count();

    /*
    |--------------------------------------------------------------------------
    | أكثر أنواع الأجهزة طلباً
    |--------------------------------------------------------------------------
    */

    $ordersByDeviceType = DB::table(DB::raw("
        (
            SELECT device_type_id, COUNT(*) AS total
            FROM employee_device_orders
            GROUP BY device_type_id

            UNION ALL

            SELECT device_type_id, COUNT(*) AS total
            FROM school_device_orders
            GROUP BY device_type_id
        ) AS orders_union
    "))
        ->join(
            'device_types',
            'device_types.id',
            '=',
            'orders_union.device_type_id'
        )
        ->select(
            'device_types.name',
            DB::raw('SUM(orders_union.total) AS total')
        )
        ->groupBy('device_types.name')
        ->orderByDesc('total')
        ->limit(8)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | الطلبات حسب الأشهر - آخر 12 شهر
    |--------------------------------------------------------------------------
    */

    $monthlyOrders = DB::table(DB::raw("
        (
            SELECT
                DATE_FORMAT(order_date, '%Y-%m') AS month_name,
                COUNT(*) AS total
            FROM employee_device_orders
            WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(order_date, '%Y-%m')

            UNION ALL

            SELECT
                DATE_FORMAT(order_date, '%Y-%m') AS month_name,
                COUNT(*) AS total
            FROM school_device_orders
            WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(order_date, '%Y-%m')
        ) AS monthly_union
    "))
        ->select(
            'month_name',
            DB::raw('SUM(total) AS total')
        )
        ->groupBy('month_name')
        ->orderBy('month_name')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | آخر طلبات الموظفين
    |--------------------------------------------------------------------------
    */

    $latestEmployeeOrders = DB::table('employee_device_orders')
        ->leftJoin(
            'departments',
            'departments.id',
            '=',
            'employee_device_orders.department_id'
        )
        ->leftJoin(
            'sections',
            'sections.id',
            '=',
            'employee_device_orders.section_id'
        )
        ->join(
            'device_types',
            'device_types.id',
            '=',
            'employee_device_orders.device_type_id'
        )
        ->select(
            'employee_device_orders.id',

            DB::raw("NULL AS school_id"),

            'employee_device_orders.employee_name AS requester_name',

            'employee_device_orders.job_number',

            'employee_device_orders.request_type',

            'employee_device_orders.received_status',

            'employee_device_orders.order_date',

            'employee_device_orders.correspondence_no',

            'departments.name AS department_name',

            'sections.name AS section_name',

            'device_types.name AS device_type_name',

            DB::raw("'employee' AS order_source")
        )
        ->latest('employee_device_orders.created_at')
        ->limit(5)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | آخر طلبات المدارس
    |--------------------------------------------------------------------------
    */

    $latestSchoolOrders = DB::table('school_device_orders')
        ->join(
            'facilities',
            'facilities.id',
            '=',
            'school_device_orders.facility_id'
        )
        ->join(
            'device_types',
            'device_types.id',
            '=',
            'school_device_orders.device_type_id'
        )
        ->select(
            'school_device_orders.id',

            'school_device_orders.school_id',

            DB::raw("NULL AS requester_name"),

            DB::raw("NULL AS job_number"),

            'school_device_orders.request_type',

            'school_device_orders.received_status',

            'school_device_orders.order_date',

            'school_device_orders.correspondence_no',

            DB::raw("NULL AS department_name"),

            'facilities.facility_name AS section_name',

            'device_types.name AS device_type_name',

            DB::raw("'school' AS order_source")
        )
        ->latest('school_device_orders.created_at')
        ->limit(5)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | جلب أسماء المدارس من قاعدة expenses
    |--------------------------------------------------------------------------
    */

    $schoolIds = $latestSchoolOrders
        ->pluck('school_id')
        ->filter()
        ->unique()
        ->values();

    $schoolNames = collect();

    if ($schoolIds->count() > 0) {

        $schoolNames = DB::connection('expenses')
            ->table('applicants')
            ->where('applicant_type_id', 2)
            ->whereIn('id', $schoolIds)
            ->pluck('applicant_name', 'id');
    }

    $latestSchoolOrders = $latestSchoolOrders->map(
        function ($order) use ($schoolNames) {

            $order->requester_name = $schoolNames->get(
                $order->school_id,
                'مدرسة غير معروفة'
            );

            return $order;
        }
    );

    /*
    |--------------------------------------------------------------------------
    | دمج آخر طلبات الموظفين والمدارس
    |--------------------------------------------------------------------------
    */

    $latestOrders = $latestEmployeeOrders
        ->merge($latestSchoolOrders)
        ->sortByDesc('order_date')
        ->take(8)
        ->values();

    /*
    |--------------------------------------------------------------------------
    | آخر الأجهزة المضافة
    |--------------------------------------------------------------------------
    */

    $latestDevices = DB::table('devices')
        ->join(
            'device_models',
            'device_models.id',
            '=',
            'devices.device_model_id'
        )
        ->join(
            'device_brands',
            'device_brands.id',
            '=',
            'device_models.brand_id'
        )
        ->join(
            'device_types',
            'device_types.id',
            '=',
            'device_brands.device_type_id'
        )
        ->select(
            'devices.id',
            'devices.serial_number',
            'devices.status',
            'devices.created_at',
            'device_types.name AS device_type_name',
            'device_brands.name AS brand_name',
            'device_models.name AS model_name'
        )
        ->latest('devices.created_at')
        ->limit(6)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | آخر استمارات العهدة
    |--------------------------------------------------------------------------
    */

    $latestCustodyForms = DB::table('custody_forms')
        ->leftJoin(
            'device_types',
            'device_types.id',
            '=',
            'custody_forms.device_type_id'
        )
        ->leftJoin(
            'device_brands',
            'device_brands.id',
            '=',
            'custody_forms.device_brand_id'
        )
        ->leftJoin(
            'device_models',
            'device_models.id',
            '=',
            'custody_forms.device_model_id'
        )
        ->leftJoin(
            'departments',
            'departments.id',
            '=',
            'custody_forms.department_id'
        )
        ->leftJoin(
            'sections',
            'sections.id',
            '=',
            'custody_forms.section_id'
        )
        ->leftJoin(
            'users',
            'users.id',
            '=',
            'custody_forms.delivered_by'
        )
        ->select(
            'custody_forms.id',

            'custody_forms.beneficiary_type',

            'custody_forms.employee_name',

            'custody_forms.school_id',

            'custody_forms.received_by',

            'custody_forms.serial_number',

            'custody_forms.asset_code',

            'custody_forms.issued_date',

            'custody_forms.recipient_signature',

            'device_types.name AS device_type_name',

            'device_brands.name AS brand_name',

            'device_models.name AS model_name',

            'departments.name AS department_name',

            'sections.name AS section_name',

            /*
            |--------------------------------------------------------------------------
            | اسم المستخدم الكامل
            |--------------------------------------------------------------------------
            */

            DB::raw("
                CONCAT_WS(
                    ' ',
                    users.fname,
                    users.sname,
                    users.lname,
                    users.tname
                ) AS delivered_by_name
            ")
        )
        ->latest('custody_forms.created_at')
        ->limit(6)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | جلب أسماء المدارس لاستمارات العهدة
    |--------------------------------------------------------------------------
    */

    $custodySchoolIds = $latestCustodyForms
        ->pluck('school_id')
        ->filter()
        ->unique()
        ->values();

    $custodySchoolNames = collect();

    if ($custodySchoolIds->count() > 0) {

        $custodySchoolNames = DB::connection('expenses')
            ->table('applicants')
            ->where('applicant_type_id', 2)
            ->whereIn('id', $custodySchoolIds)
            ->pluck('applicant_name', 'id');
    }

    $latestCustodyForms = $latestCustodyForms->map(
        function ($custody) use ($custodySchoolNames) {

            if ($custody->beneficiary_type === 'employee') {

                $custody->beneficiary_name =
                    $custody->employee_name ?? 'موظف غير محدد';

            } elseif ($custody->beneficiary_type === 'school') {

                $custody->beneficiary_name =
                    $custodySchoolNames->get(
                        $custody->school_id,
                        'مدرسة غير معروفة'
                    );

            } elseif ($custody->beneficiary_type === 'department') {

                $custody->beneficiary_name =
                    $custody->department_name ?? 'دائرة غير محددة';

            } else {

                $custody->beneficiary_name = 'غير محدد';
            }

            $custody->signature_status =
                !empty($custody->recipient_signature)
                    ? 'signed'
                    : 'unsigned';

            return $custody;
        }
    );

    /*
    |--------------------------------------------------------------------------
    | إرسال البيانات إلى صفحة dashboard
    |--------------------------------------------------------------------------
    */

    return view('dashboard', compact(
        'totalDevices',
        'devicesByStatus',

        'totalDeviceTypes',
        'totalBrands',
        'totalModels',

        'totalWarehouses',
        'activeWarehouses',

        'totalDepartments',
        'totalSections',

        'totalSchools',

        'totalUsers',
        'activeUsers',

        'employeeOrdersTotal',
        'schoolOrdersTotal',
        'totalOrders',

        'receivedOrders',
        'notReceivedOrders',

        'newOrders',
        'replaceOrders',

        'ordersByDeviceType',
        'monthlyOrders',

        'latestOrders',
        'latestDevices',

        'totalCustodyForms',
        'signedCustodyForms',
        'unsignedCustodyForms',

        'latestCustodyForms'
    ));
}

}
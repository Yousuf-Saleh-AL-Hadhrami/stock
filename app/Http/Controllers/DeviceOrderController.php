<?php
namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\DeviceOrder;
use App\Models\DeviceType;
use App\Models\EmployeeDeviceOrder;
use App\Models\SchoolDeviceOrder;
use App\Models\Section;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeviceOrderController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
    $this->authorize('device-orders.index');

        $orders = DeviceOrder::getAll([
            'type' => $request->type,
            'search' => $request->search,
            'request_type' => $request->request_type,
      
        ])
        ->orderBy('created_at', 'desc')
        ->paginate();

        return view('device_orders.index', compact('orders'));
    }


    public function create()
    {
    $this->authorize('device-orders.create');

        $departments = Department::all();

        // المدارس من قاعدة expenses
        $applicants = DB::connection('expenses')
            ->table('applicants')
            ->where('applicant_type_id', 2)
            ->orderBy('applicant_name')
            ->get();

        $facilities = DB::table('facilities')->get();

        $deviceTypes = DeviceType::all();

        return view('device_orders.create', compact(
            'departments',
            'applicants',
            'facilities',
            'deviceTypes',
            
        ));
    }


    public function store(Request $request)
    {
    $this->authorize('device-orders.create');

        $request->validate([
            'applicant_type' => 'required|in:employee,school',
        ]);


        DB::beginTransaction();

        try {


            /*
            |--------------------------------------------------------------------------
            | طلب موظف
            |--------------------------------------------------------------------------
            */

            if ($request->applicant_type === 'employee') {


                $request->validate([

                    'employee_name' => 'required|string|max:255',

                    'job_number' => 'required|string|max:100',

                    'department_id' => 'required|exists:departments,id',

                    'section_id' => 'required|exists:sections,id',

                    'device_type_id' => 'required|exists:device_types,id',

                    'employee_status' => 'required|in:new,registered,seconded',

                    'request_type' => 'required|in:new,replace',

                    'order_date' => 'required|date',

                    'correspondence_no' => 'nullable|string|max:100',

                    'notes' => 'nullable|string',

                ]);



                EmployeeDeviceOrder::create([

                    'employee_name' => $request->employee_name,

                    'job_number' => $request->job_number,

                    'department_id' => $request->department_id,

                    'section_id' => $request->section_id,

                    'device_type_id' => $request->device_type_id,

                    'employee_status' => $request->employee_status,

                    'request_type' => $request->request_type,

                    'order_date' => $request->order_date,

                    'correspondence_no' => $request->correspondence_no,

                    'notes' => $request->notes,

                ]);

            }



            /*
            |--------------------------------------------------------------------------
            | طلب مدرسة
            |--------------------------------------------------------------------------
            */

            elseif ($request->applicant_type === 'school') {


                $request->validate([

                    'school_id' => [

                        'required',

                        'integer',

                        function ($attribute, $value, $fail) {


                            $exists = DB::connection('expenses')

                                ->table('applicants')

                                ->where('id', $value)

                                ->where('applicant_type_id', 2)

                                ->exists();


                            if (!$exists) {

                                $fail('المدرسة غير موجودة.');

                            }

                        }

                    ],


                    'facility_id' => 'required|exists:facilities,id',

                    'device_type_id' => 'required|exists:device_types,id',

                    'request_type' => 'required|in:new,replace',

                    'order_date' => 'required|date',

                    'correspondence_no' => 'nullable|string|max:100',

                    'notes' => 'nullable|string',

                ]);




                SchoolDeviceOrder::create([

                    'school_id' => $request->school_id,

                    'facility_id' => $request->facility_id,

                    'device_type_id' => $request->device_type_id,

                    'request_type' => $request->request_type,

                    'order_date' => $request->order_date,

                    'correspondence_no' => $request->correspondence_no,

                    'notes' => $request->notes,

                ]);

            }



            DB::commit();


            return redirect()

                ->route('device-orders.index')

                ->with('success', 'تم حفظ الطلب بنجاح');


        } catch (\Exception $e) {


            DB::rollBack();


            throw $e;

        }

    }



public function show($type, $id)
{
    $this->authorize('device-orders.show');

    if ($type == 1) {

        $order = EmployeeDeviceOrder::with([
            'deviceType',
            'department',
            'section'
        ])->findOrFail($id);


    } elseif ($type == 2) {


        $order = SchoolDeviceOrder::with([
            'deviceType',
            'facility'
        ])->findOrFail($id);


    } else {

        abort(404);

    }


    return view('device_orders.show', compact(
        'order',
        'type'
    ));
}


public function edit($type, $id)
{
    $this->authorize('device-orders.edit');

    $departments = Department::all();

    $applicants = DB::connection('expenses')
        ->table('applicants')
        ->where('applicant_type_id', 2)
        ->get();

    $facilities = DB::table('facilities')->get();

    $deviceTypes = DeviceType::all();

    if ($type == 1) {

        $order = EmployeeDeviceOrder::findOrFail($id);

        return view('device_orders.edit', compact(
            'order',
            'type',
            'departments',
            'applicants',
            'facilities',
            'deviceTypes'
        ));

    } elseif ($type == 2) {

        $order = SchoolDeviceOrder::findOrFail($id);

        return view('device_orders.edit', compact(
            'order',
            'type',
            'departments',
            'applicants',
            'facilities',
            'deviceTypes'
        ));
    }

    abort(404);
}


public function update(Request $request, $type, $id)
{
    $this->authorize('device-orders.edit');

    DB::beginTransaction();

    try {

        if ($type == 1) {

            $request->validate([
                'employee_name' => 'required|string|max:255',
                'job_number' => 'required|string|max:100',
                'department_id' => 'required|exists:departments,id',
                'section_id' => 'required|exists:sections,id',
                'device_type_id' => 'required|exists:device_types,id',
                'request_type' => 'required|in:new,replace',
                'employee_status' => 'required|in:new,registered',
                'order_date' => 'required|date',
            ]);


            $order = EmployeeDeviceOrder::findOrFail($id);


            $order->update([
                'employee_name' => $request->employee_name,
                'job_number' => $request->job_number,
                'department_id' => $request->department_id,
                'section_id' => $request->section_id,
                'device_type_id' => $request->device_type_id,
                'employee_status' => $request->employee_status,
                'request_type' => $request->request_type,
                'order_date' => $request->order_date,
                'correspondence_no' => $request->correspondence_no,
                'notes' => $request->notes,
            ]);

        } elseif ($type == 2) {


            $request->validate([
                'school_id' => 'required',
                'facility_id' => 'required|exists:facilities,id',
                'device_type_id' => 'required|exists:device_types,id',
                'request_type' => 'required|in:new,replace',
                'order_date' => 'required|date',
            ]);


            $order = SchoolDeviceOrder::findOrFail($id);


            $order->update([
                'school_id' => $request->school_id,
                'facility_id' => $request->facility_id,
                'device_type_id' => $request->device_type_id,
                'request_type' => $request->request_type,
                'order_date' => $request->order_date,
                'correspondence_no' => $request->correspondence_no,
                'notes' => $request->notes,
            ]);

        } else {

            abort(404);

        }


        DB::commit();


        return redirect()
            ->route('device-orders.index')
            ->with('success', 'تم تعديل الطلب بنجاح');


    } catch (\Exception $e) {


        DB::rollBack();

        throw $e;

    }
}


    public function destroy($type, $id)
    {

       $this->authorize('device-orders.delete');

        if ($type == 1) {
            $order = EmployeeDeviceOrder::findOrFail($id);
        } elseif ($type == 2) {
            $order = SchoolDeviceOrder::findOrFail($id);
        } else {
            abort(404);
        }

        $order->delete();

        return redirect()
            ->route('device-orders.index')
            ->with('success', 'تم حذف الطلب بنجاح');
    }



    public function byDepartment($id)
{
    $sections = Section::where('department_id', $id)
        ->orderBy('name')
        ->get(['id', 'name']);

    return response()->json($sections);
}



public function createFromOrder($type, $order)
{
    $departments = Department::orderBy('name')->get();

    $sections = DB::table('sections')
        ->orderBy('name')
        ->get();

    $deviceTypes = DeviceType::orderBy('name')->get();

    $schools = DB::connection('expenses')
        ->table('applicants')
        ->where('applicant_type_id', 2)
        ->orderBy('applicant_name')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | جلب الطلب حسب نوعه
    |--------------------------------------------------------------------------
    */

    if ($type == 1) {

        $orderModel = EmployeeDeviceOrder::with([
                'department',
                'section',
                'deviceType',
            ])
            ->findOrFail($order);

    } else {

        $orderModel = SchoolDeviceOrder::with([
                'deviceType',
                'facility',
            ])
            ->findOrFail($order);

    }


    /*
    |--------------------------------------------------------------------------
    | تجهيز بيانات التعبئة المسبقة
    |--------------------------------------------------------------------------
    */

    if ($type == 1) {

        // طلب موظف
        $prefill = [
            'beneficiary_type' => 'employee',
            'employee_name'    => $orderModel->employee_name,
            'job_number'       => $orderModel->job_number,
            'department_id'    => $orderModel->department_id,
            'section_id'       => $orderModel->section_id,
            'device_type_id'   => $orderModel->device_type_id,
        ];

    } else {

        // طلب مدرسة
        $prefill = [
            'beneficiary_type' => 'school',
            'school_id'        => $orderModel->school_id,
            'device_type_id'   => $orderModel->device_type_id,
        ];

    }


    return view('custody_forms.create', [
        'departments' => $departments,
        'sections'    => $sections,
        'deviceTypes' => $deviceTypes,
        'schools'     => $schools,
        'source_type' => $type == 1 ? 'employee_order' : 'school_order',
        'source_id'   => $orderModel->id,
        'prefill'     => $prefill,
        'type'        => $type,
    ]);
}


}
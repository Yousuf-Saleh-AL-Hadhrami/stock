<?php

namespace App\Http\Controllers;

use App\Models\CustodyForm;
use App\Models\Department;
use App\Models\DeviceReturnForm;
use App\Models\DeviceReturnItem;
use App\Models\DeviceType;
use App\Models\Section;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;



class DeviceReturnFormController extends Controller
{

    use AuthorizesRequests;

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

public function index(Request $request)
{
      $this->authorize('device_return_forms.index');

    $search = trim(
        (string) $request->get('search', '')
    );

    $returnForms = DeviceReturnForm::query()
        ->with([
            'custodyForm',
            'department',
            'section',
            'receivedByUser',
            'items',
        ])
        ->when($search !== '', function ($query) use ($search) {

            $query->where(function ($q) use ($search) {

                $q->where(
                    'employee_name',
                    'like',
                    "%{$search}%"
                )

                ->orWhere(
                    'job_number',
                    'like',
                    "%{$search}%"
                )

                ->orWhere(
                    'civil_number',
                    'like',
                    "%{$search}%"
                )

                ->orWhere(
                    'correspondence_no',
                    'like',
                    "%{$search}%"
                );

            });

        })
        ->latest()
        ->paginate(20)
        ->withQueryString();

    return view(
        'device_return_forms.index',
        compact('returnForms', 'search')
    );
}




    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create()
    {
      $this->authorize('device_return_forms.create');

        $departments = Department::query()
            ->orderBy('name')
            ->get();

        $schools = DB::connection('expenses')
            ->table('applicants')
            ->where('applicant_type_id', 2)
            ->orderBy('applicant_name')
            ->get();

        $deviceTypes = DB::table('device_types')
            ->orderBy('name')
            ->get();

        return view(
            'device_return_forms.create',
            compact(
                'departments',
                'schools',
                'deviceTypes'
            )
        );
    }

public function show(DeviceReturnForm $deviceReturnForm)
{
      $this->authorize('device_return_forms.show');

    $deviceReturnForm->load([
        'custodyForm',
        'department',
        'section',
        'receivedByUser',
        'items.deviceType',
        'items.deviceBrand',
        'items.deviceModel',
    ]);

    /*
    |--------------------------------------------------------------------------
    | اسم المدرسة
    |--------------------------------------------------------------------------
    */

    $schoolName = null;

    if ($deviceReturnForm->school_id) {
        $schoolName = DB::connection('expenses')
            ->table('applicants')
            ->where('applicant_type_id', 2)
            ->where('id', $deviceReturnForm->school_id)
            ->value('applicant_name');
    }

    return view(
        'device_return_forms.show',
        compact(
            'deviceReturnForm',
            'schoolName'
        )
    );
}



public function edit(DeviceReturnForm $deviceReturnForm)
{

      $this->authorize('device_return_forms.edit');

    $deviceReturnForm->load([
        'items.deviceType',
        'items.deviceBrand',
        'items.deviceModel',
    ]);

    /*
    |--------------------------------------------------------------------------
    | المدارس من قاعدة expenses
    |--------------------------------------------------------------------------
    */

    $schools = DB::connection('expenses')
        ->table('applicants')
        ->where('applicant_type_id', 2)
        ->orderBy('applicant_name')
        ->get([
            'id',
            'applicant_name',
        ]);


    /*
    |--------------------------------------------------------------------------
    | الدوائر
    |--------------------------------------------------------------------------
    */

    $departments = Department::orderBy('name')->get();


    /*
    |--------------------------------------------------------------------------
    | الأقسام التابعة للدائرة الحالية
    |--------------------------------------------------------------------------
    |
    | مهم جداً:
    | لا نعتمد على $sections إذا لم تكن الدائرة موجودة.
    |
    */

    $sections = collect();

    if ($deviceReturnForm->department_id) {

        $sections = Section::where(
            'department_id',
            $deviceReturnForm->department_id
        )
        ->orderBy('name')
        ->get();

    }


    /*
    |--------------------------------------------------------------------------
    | أنواع الأجهزة
    |--------------------------------------------------------------------------
    */

    $deviceTypes = DeviceType::orderBy('name')->get();


    return view(
        'device_return_forms.edit',
        compact(
            'deviceReturnForm',
            'schools',
            'departments',
            'sections',
            'deviceTypes'
        )
    );
}




public function update(Request $request, DeviceReturnForm $deviceReturnForm)
{
      $this->authorize('device_return_forms.edit');

    $validated = $request->validate([

        'custody_form_id' => [
            'nullable',
            'exists:custody_forms,id'
        ],

        'employee_name' => [
            'required',
            'string',
            'max:255'
        ],

        'job_number' => [
            'nullable',
            'string',
            'max:100'
        ],

        'civil_number' => [
            'nullable',
            'string',
            'max:100'
        ],

        'job_title' => [
            'nullable',
            'string',
            'max:255'
        ],

        'return_reason' => [
            'required',
            'in:resignation,end_of_service,transfer,study_or_long_leave,other'
        ],

        'return_reason_other' => [
            'nullable',
            'string',
            'max:255'
        ],

        'receiving_entity_type' => [
            'required',
            'in:department,school'
        ],

        /*
        |--------------------------------------------------------------------------
        | المدرسة
        |--------------------------------------------------------------------------
        */

        'school_id' => [
            'nullable',
            'integer'
        ],

        /*
        |--------------------------------------------------------------------------
        | الدائرة والقسم
        |--------------------------------------------------------------------------
        */

        'department_id' => [
            'nullable',
            'exists:departments,id'
        ],

        'section_id' => [
            'nullable',
            'exists:sections,id'
        ],

        /*
        |--------------------------------------------------------------------------
        | إقرار نقل الملفات
        |--------------------------------------------------------------------------
        |
        | في التعديل لا نجعله required.
        | إذا أرسل checkbox قيمة accepted نعتبره true،
        | وإذا لم يرسل نبقي القيمة القديمة.
        |
        */

        'employee_acknowledged_files_transferred' => [
            // 'nullable',
            // 'accepted'
        ],

        /*
        |--------------------------------------------------------------------------
        | التوقيعات
        |--------------------------------------------------------------------------
        |
        | ليست required لأن التوقيع القديم موجود في قاعدة البيانات.
        | إذا أرسل المستخدم توقيعاً جديداً نستبدل القديم.
        |
        */

        'employee_signature' => [
            'nullable',
            'string'
        ],

        'received_by_signature' => [
            'nullable',
            'string'
        ],

        /*
        |--------------------------------------------------------------------------
        | التاريخ
        |--------------------------------------------------------------------------
        |
        | إذا لم ترسل صفحة التعديل التاريخ، نستخدم التاريخ القديم.
        |
        */

        'form_date' => [
            'nullable',
            'date'
        ],

        'correspondence_no' => [
            'nullable',
            'string',
            'max:255'
        ],

        'notes' => [
            'nullable',
            'string'
        ],

        /*
        |--------------------------------------------------------------------------
        | الأجهزة
        |--------------------------------------------------------------------------
        */

        'items' => [
            'required',
            'array',
            'min:1'
        ],

        'items.*.device_type_id' => [
            'required',
            'exists:device_types,id'
        ],

        'items.*.device_type_other_label' => [
            'nullable',
            'string',
            'max:255'
        ],

        'items.*.device_brand_id' => [
            'nullable',
            'exists:device_brands,id'
        ],

        'items.*.device_model_id' => [
            'nullable',
            'exists:device_models,id'
        ],

        'items.*.serial_number' => [
            'nullable',
            'string',
            'max:255'
        ],

        'items.*.asset_code' => [
            'nullable',
            'string',
            'max:255'
        ],

        'items.*.device_location_number' => [
            'nullable',
            'string',
            'max:255'
        ],

        'items.*.notes' => [
            'nullable',
            'string'
        ],
    ]);


    try {

        DB::beginTransaction();


        /*
        |--------------------------------------------------------------------------
        | الجهة المستلمة
        |--------------------------------------------------------------------------
        */

        if ($validated['receiving_entity_type'] === 'school') {

            $schoolId = $validated['school_id'] ?? null;

            $departmentId = null;
            $sectionId = null;

        } else {

            $schoolId = null;

            $departmentId = $validated['department_id'] ?? null;
            $sectionId = $validated['section_id'] ?? null;
        }


        /*
        |--------------------------------------------------------------------------
        | سبب الإرجاع
        |--------------------------------------------------------------------------
        */

        $returnReasonOther = null;

        if ($validated['return_reason'] === 'other') {

            $returnReasonOther =
                $validated['return_reason_other'] ?? null;
        }


        /*
        |--------------------------------------------------------------------------
        | التاريخ
        |--------------------------------------------------------------------------
        |
        | إذا أرسل المستخدم تاريخاً جديداً نستخدمه.
        | وإذا لم يرسله نحتفظ بالتاريخ القديم.
        |
        */

        $formDate =
            $validated['form_date']
            ?? $deviceReturnForm->form_date;


        /*
        |--------------------------------------------------------------------------
        | توقيع الموظف
        |--------------------------------------------------------------------------
        */

        $employeeSignaturePath =
            $deviceReturnForm->employee_signature;

        /*
        | إذا أرسل المستخدم توقيعاً جديداً فقط
        | نقوم بحفظه.
        */

        if (
            !empty($validated['employee_signature'])
            &&
            $validated['employee_signature'] !==
            $this->signatureToBase64(
                $deviceReturnForm->employee_signature
            )
        ) {

            $newEmployeeSignature =
                $this->storeSignature(
                    $validated['employee_signature'],
                    'device-return-signatures'
                );

            if (!$newEmployeeSignature) {

                DB::rollBack();

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'تعذر قراءة توقيع الموظف.'
                    );
            }

            /*
            | حذف التوقيع القديم
            */

            if ($deviceReturnForm->employee_signature) {

                Storage::disk('public')->delete(
                    $deviceReturnForm->employee_signature
                );
            }

            $employeeSignaturePath =
                $newEmployeeSignature;
        }


        /*
        |--------------------------------------------------------------------------
        | توقيع المستلم
        |--------------------------------------------------------------------------
        */

        $receivedBySignaturePath =
            $deviceReturnForm->received_by_signature;

        /*
        | إذا أرسل المستخدم توقيعاً جديداً فقط
        | نقوم بحفظه.
        */

        if (
            !empty($validated['received_by_signature'])
            &&
            $validated['received_by_signature'] !==
            $this->signatureToBase64(
                $deviceReturnForm->received_by_signature
            )
        ) {

            $newReceivedBySignature =
                $this->storeSignature(
                    $validated['received_by_signature'],
                    'device-return-signatures'
                );

            if (!$newReceivedBySignature) {

                DB::rollBack();

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'تعذر قراءة توقيع المستلم.'
                    );
            }

            /*
            | حذف التوقيع القديم
            */

            if ($deviceReturnForm->received_by_signature) {

                Storage::disk('public')->delete(
                    $deviceReturnForm->received_by_signature
                );
            }

            $receivedBySignaturePath =
                $newReceivedBySignature;
        }


        /*
        |--------------------------------------------------------------------------
        | إقرار نقل الملفات
        |--------------------------------------------------------------------------
        |
        | إذا كان checkbox موجوداً في الطلب نضع true.
        | وإذا لم يكن موجوداً نحافظ على القيمة السابقة.
        |
        */

        $acknowledgedFilesTransferred =
            $deviceReturnForm
                ->employee_acknowledged_files_transferred;

        if (
            $request->has(
                'employee_acknowledged_files_transferred'
            )
        ) {

            $acknowledgedFilesTransferred =
                $request->boolean(
                    'employee_acknowledged_files_transferred'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | تحديث الاستمارة
        |--------------------------------------------------------------------------
        */

        $deviceReturnForm->update([

            'custody_form_id' =>
                $validated['custody_form_id']
                ?? $deviceReturnForm->custody_form_id,

            'employee_name' =>
                $validated['employee_name'],

            'job_number' =>
                $validated['job_number'] ?? null,

            'civil_number' =>
                $validated['civil_number'] ?? null,

            'job_title' =>
                $validated['job_title'] ?? null,


            /*
            | سبب الإرجاع
            */

            'return_reason' =>
                $validated['return_reason'],

            'return_reason_other' =>
                $returnReasonOther,


            /*
            | الجهة المستلمة
            */

            'receiving_entity_type' =>
                $validated['receiving_entity_type'],

            'school_id' =>
                $schoolId,

            'department_id' =>
                $departmentId,

            'section_id' =>
                $sectionId,


            /*
            | الإقرار
            */

            'employee_acknowledged_files_transferred' =>
                $acknowledgedFilesTransferred,


            /*
            | التوقيعات
            */

            'employee_signature' =>
                $employeeSignaturePath,

            'received_by_signature' =>
                $receivedBySignaturePath,


            /*
            | التاريخ والبيانات الأخرى
            */

            'form_date' =>
                $formDate,

            'correspondence_no' =>
                $validated['correspondence_no'] ?? null,

            'notes' =>
                $validated['notes'] ?? null,
        ]);


        /*
        |--------------------------------------------------------------------------
        | تحديث الأجهزة
        |--------------------------------------------------------------------------
        |
        | نحذف الأجهزة القديمة ثم ننشئ الأجهزة الموجودة في صفحة التعديل.
        |
        */

        $deviceReturnForm->items()->delete();


        foreach ($validated['items'] as $item) {

            $deviceReturnForm->items()->create([

                'device_type_id' =>
                    $item['device_type_id'],

                'device_type_other_label' =>
                    $item['device_type_other_label']
                    ?? null,

                'device_brand_id' =>
                    $item['device_brand_id']
                    ?? null,

                'device_model_id' =>
                    $item['device_model_id']
                    ?? null,

                'serial_number' =>
                    $item['serial_number']
                    ?? null,

                'asset_code' =>
                    $item['asset_code']
                    ?? null,

                'device_location_number' =>
                    $item['device_location_number']
                    ?? null,

                'notes' =>
                    $item['notes']
                    ?? null,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | إنهاء العملية
        |--------------------------------------------------------------------------
        */

        DB::commit();


        return redirect()
            ->route(
                'device_return_forms.show',
                $deviceReturnForm
            )
            ->with(
                'success',
                'تم تحديث استمارة إرجاع العهدة بنجاح.'
            );


    } catch (\Throwable $e) {

        DB::rollBack();

        report($e);


        return back()
            ->withInput()
            ->with(
                'error',
                'حدث خطأ أثناء تحديث الاستمارة: '
                . $e->getMessage()
            );
    }
}



public function destroy(DeviceReturnForm $deviceReturnForm)
{
      $this->authorize('device_return_forms.delete');
    
    try {

        DB::beginTransaction();

        /*
        |--------------------------------------------------------------------------
        | حذف التواقيع
        |--------------------------------------------------------------------------
        */

        if (
            $deviceReturnForm->employee_signature
        ) {

            Storage::disk('public')->delete(
                $deviceReturnForm->employee_signature
            );
        }

        if (
            $deviceReturnForm->received_by_signature
        ) {

            Storage::disk('public')->delete(
                $deviceReturnForm->received_by_signature
            );
        }


        /*
        |--------------------------------------------------------------------------
        | حذف الأجهزة
        |--------------------------------------------------------------------------
        */

        $deviceReturnForm->items()->delete();


        /*
        |--------------------------------------------------------------------------
        | إعادة حالة العهدة
        |--------------------------------------------------------------------------
        */

        if (
            $deviceReturnForm->custody_form_id
        ) {

            CustodyForm::whereKey(
                $deviceReturnForm->custody_form_id
            )->update([

                'custody_status' => 'active',

                'returned_at' => null,

            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | حذف الاستمارة
        |--------------------------------------------------------------------------
        */

        $deviceReturnForm->delete();

        DB::commit();

        return redirect()
            ->route(
                'device_return_forms.index'
            )
            ->with(
                'success',
                'تم حذف استمارة إرجاع العهدة بنجاح.'
            );

    } catch (\Throwable $e) {

        DB::rollBack();

        report($e);

        return back()
            ->with(
                'error',
                'تعذر حذف الاستمارة: '
                . $e->getMessage()
            );
    }
}





    /*
    |--------------------------------------------------------------------------
    | الأقسام حسب الدائرة
    |--------------------------------------------------------------------------
    */

    public function sectionsByDepartment(Department $department)
    {
        $sections = DB::table('sections')
            ->where('department_id', $department->id)
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        return response()->json($sections);
    }


    /*
    |--------------------------------------------------------------------------
    | البحث عن العهدة النشطة
    |--------------------------------------------------------------------------
    */

    public function searchActiveCustody(Request $request)
    {
        $query = trim(
            (string) $request->get('q', '')
        );

        if ($query === '') {
            return response()->json([]);
        }

        $results = CustodyForm::query()
            ->where(
                'custody_status',
                'active'
            )
            ->where(function ($builder) use ($query) {

                $builder
                    ->where(
                        'employee_name',
                        'like',
                        "%{$query}%"
                    )
                    ->orWhere(
                        'job_number',
                        'like',
                        "%{$query}%"
                    )
                    ->orWhere(
                        'civil_number',
                        'like',
                        "%{$query}%"
                    )
                    ->orWhere(
                        'serial_number',
                        'like',
                        "%{$query}%"
                    )
                    ->orWhere(
                        'asset_code',
                        'like',
                        "%{$query}%"
                    );

            })
            ->orderByDesc('issued_date')
            ->limit(15)
            ->get([
                'id',
                'employee_name',
                'job_number',
                'civil_number',
                'job_title',
                'department_id',
                'section_id',
                'device_type_id',
                'device_brand_id',
                'device_model_id',
                'serial_number',
                'asset_code',
                'device_location_number',
                'beneficiary_type',
            ]);

        return response()->json($results);
    }


    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

  public function store(Request $request)
{
    $validated = $request->validate([

        'custody_form_id' => [
            'nullable',
            'integer',
            'exists:custody_forms,id',
        ],

        'correspondence_no' => [
            'nullable',
            'string',
            'max:100',
        ],

        'form_date' => [
            'required',
            'date',
        ],

        'employee_name' => [
            'required',
            'string',
            'max:255',
        ],

        'job_number' => [
            'nullable',
            'string',
            'max:100',
        ],

        'civil_number' => [
            'nullable',
            'string',
            'max:100',
        ],

        'job_title' => [
            'nullable',
            'string',
            'max:255',
        ],

        'receiving_entity_type' => [
            'required',
            'in:school,department',
        ],

        'school_id' => [
            'required_if:receiving_entity_type,school',
            'nullable',
            'integer',
        ],

        'department_id' => [
            'required_if:receiving_entity_type,department',
            'nullable',
            'exists:departments,id',
        ],

        'section_id' => [
            'nullable',
            'exists:sections,id',
        ],

        'return_reason' => [
            'required',
            'in:resignation,end_of_service,transfer,study_or_long_leave,other',
        ],

        'return_reason_other' => [
            'required_if:return_reason,other',
            'nullable',
            'string',
            'max:500',
        ],

        'employee_acknowledged_files_transferred' => [
            'required',
            'accepted',
        ],

        'employee_signature' => [
            'required',
            'string',
        ],

        'received_by_signature' => [
            'required',
            'string',
        ],

        'approved_by_name' => [
            'nullable',
            'string',
            'max:255',
        ],

        'notes' => [
            'nullable',
            'string',
        ],

        'items' => [
            'required',
            'array',
            'min:1',
        ],

        'items.*.device_type_id' => [
            'required',
            'exists:device_types,id',
        ],

        'items.*.device_type_other_label' => [
            'nullable',
            'string',
            'max:255',
        ],

        'items.*.device_brand_id' => [
            'nullable',
            'exists:device_brands,id',
        ],

        'items.*.device_model_id' => [
            'nullable',
            'exists:device_models,id',
        ],

        'items.*.serial_number' => [
            'nullable',
            'string',
            'max:255',
        ],

        'items.*.asset_code' => [
            'nullable',
            'string',
            'max:255',
        ],

        'items.*.device_location_number' => [
            'nullable',
            'string',
            'max:255',
        ],

        'items.*.notes' => [
            'nullable',
            'string',
        ],

    ], [

        'employee_name.required' =>
            'اسم الموظف مطلوب.',

        'receiving_entity_type.required' =>
            'يرجى تحديد الجهة المستلمة.',

        'school_id.required_if' =>
            'يرجى اختيار المدرسة.',

        'department_id.required_if' =>
            'يرجى اختيار الدائرة.',

        'return_reason.required' =>
            'يرجى اختيار سبب الإرجاع.',

        'return_reason_other.required_if' =>
            'يرجى كتابة سبب الإرجاع.',

        'employee_acknowledged_files_transferred.accepted' =>
            'يجب إقرار الموظف بنقل ملفاته.',

        'employee_signature.required' =>
            'يرجى توقيع الموظف.',

        'received_by_signature.required' =>
            'يرجى توقيع مستلم الجهاز.',

        'items.required' =>
            'يرجى إضافة جهاز واحد على الأقل.',

        'items.*.device_type_id.required' =>
            'يرجى تحديد نوع الجهاز.',

        'items.*.device_type_id.exists' =>
            'نوع الجهاز المختار غير موجود.',

    ]);


    try {

        DB::beginTransaction();

        /*
        |--------------------------------------------------------------------------
        | تنظيف الجهة المستلمة
        |--------------------------------------------------------------------------
        */

        if (
            $validated['receiving_entity_type']
            === 'school'
        ) {

            $validated['department_id'] = null;
            $validated['section_id'] = null;

        } else {

            $validated['school_id'] = null;

        }


        /*
        |--------------------------------------------------------------------------
        | سبب الإرجاع
        |--------------------------------------------------------------------------
        */

        if (
            $validated['return_reason']
            !== 'other'
        ) {

            $validated['return_reason_other'] = null;

        }


        /*
        |--------------------------------------------------------------------------
        | توقيع الموظف
        |--------------------------------------------------------------------------
        */

        $employeeSignaturePath =
            $this->storeSignature(
                $validated['employee_signature'],
                'device-return-signatures'
            );

        if (!$employeeSignaturePath) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    'تعذر قراءة توقيع الموظف.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | توقيع المستلم
        |--------------------------------------------------------------------------
        */

        $receivedBySignaturePath =
            $this->storeSignature(
                $validated['received_by_signature'],
                'device-return-signatures'
            );

        if (!$receivedBySignaturePath) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    'تعذر قراءة توقيع المستلم.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | إنشاء الاستمارة
        |--------------------------------------------------------------------------
        */

        $returnForm =
            DeviceReturnForm::create([

                'custody_form_id' =>
                    $validated['custody_form_id'] ?? null,

                'correspondence_no' =>
                    $validated['correspondence_no'] ?? null,

                'form_date' =>
                    $validated['form_date'],

                'employee_name' =>
                    $validated['employee_name'],

                'job_number' =>
                    $validated['job_number'] ?? null,

                'civil_number' =>
                    $validated['civil_number'] ?? null,

                'job_title' =>
                    $validated['job_title'] ?? null,

                'receiving_entity_type' =>
                    $validated['receiving_entity_type'],

                'school_id' =>
                    $validated['school_id'] ?? null,

                'department_id' =>
                    $validated['department_id'] ?? null,

                'section_id' =>
                    $validated['section_id'] ?? null,

                'return_reason' =>
                    $validated['return_reason'],

                'return_reason_other' =>
                    $validated['return_reason_other'] ?? null,

                'employee_acknowledged_files_transferred' =>
                    true,

                'employee_signature' =>
                    $employeeSignaturePath,

                'employee_signed_at' =>
                    now(),

                'received_by_user_id' =>
                    auth()->id(),

                'received_by_signature' =>
                    $receivedBySignaturePath,

                'received_by_signed_at' =>
                    now(),

                'approved_by_name' =>
                    $validated['approved_by_name'] ?? null,

                'status' =>
                    'completed',

                'notes' =>
                    $validated['notes'] ?? null,

            ]);


        /*
        |--------------------------------------------------------------------------
        | الأجهزة
        |--------------------------------------------------------------------------
        */

        foreach (
            $validated['items']
            as $item
        ) {

            DeviceReturnItem::create([

                'device_return_form_id' =>
                    $returnForm->id,

                'device_type_id' =>
                    $item['device_type_id'],

                'device_type_other_label' =>
                    $item['device_type_other_label'] ?? null,

                'device_brand_id' =>
                    $item['device_brand_id'] ?? null,

                'device_model_id' =>
                    $item['device_model_id'] ?? null,

                'serial_number' =>
                    $item['serial_number'] ?? null,

                'asset_code' =>
                    $item['asset_code'] ?? null,

                'device_location_number' =>
                    $item['device_location_number'] ?? null,

                'notes' =>
                    $item['notes'] ?? null,

            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | تحديث العهدة
        |--------------------------------------------------------------------------
        */

        if (
            !empty($validated['custody_form_id'])
        ) {

            CustodyForm::whereKey(
                $validated['custody_form_id']
            )->update([

                'custody_status' =>
                    'returned',

                'returned_at' =>
                    now(),

            ]);
        }


        DB::commit();


        return redirect()
            ->route(
                'device_return_forms.index'
            )
            ->with(
                'success',
                'تم حفظ استمارة إرجاع العهدة بنجاح.'
            );

    } catch (\Throwable $e) {

        DB::rollBack();

        report($e);

        return back()
            ->withInput()
            ->with(
                'error',
                'حدث خطأ أثناء حفظ الاستمارة: '
                . $e->getMessage()
            );
    }
}


    /*
    |--------------------------------------------------------------------------
    | Signature
    |--------------------------------------------------------------------------
    */

    private function storeSignature(
        string $signature,
        string $directory
    ): ?string {

        if (
            !str_starts_with(
                $signature,
                'data:image'
            )
        ) {

            $signature =
                'data:image/png;base64,'
                . $signature;
        }


        $signature =
            preg_replace(
                '#^data:image/\w+;base64,#i',
                '',
                $signature
            );


        $binary =
            base64_decode(
                $signature,
                true
            );


        if ($binary === false) {
            return null;
        }


        $fileName =
            'signature_'
            . uniqid()
            . '_'
            . time()
            . '.png';


        $path =
            $directory
            . '/'
            . $fileName;


        Storage::disk('public')
            ->put(
                $path,
                $binary
            );


        return $path;
    }

    /**
 * تحويل مسار توقيع محفوظ على القرص إلى base64
 * لعرضه وإعادة استخدامه في لوحة التوقيع بنفس صيغة استجابة جهاز التوقيع.
 */
private function signatureToBase64(?string $path): ?string
{
    if (!$path) {
        return null;
    }

    if (!Storage::disk('public')->exists($path)) {
        return null;
    }

    return base64_encode(
        Storage::disk('public')->get($path)
    );
}


public function pdf(DeviceReturnForm $deviceReturnForm)
{
    /*
    |--------------------------------------------------------------------------
    | تحميل العلاقات
    |--------------------------------------------------------------------------
    */

    $deviceReturnForm->load([
        'custodyForm',
        'department',
        'section',
        'receivedByUser',
        'items.deviceType',
        'items.deviceBrand',
        'items.deviceModel',
    ]);


    /*
    |--------------------------------------------------------------------------
    | اسم المدرسة
    |--------------------------------------------------------------------------
    */

    $schoolName = null;

    if ($deviceReturnForm->school_id) {

        $schoolName = DB::connection('expenses')
            ->table('applicants')
            ->where('applicant_type_id', 2)
            ->where('id', $deviceReturnForm->school_id)
            ->value('applicant_name');

    }


    /*
    |--------------------------------------------------------------------------
    | تجهيز HTML
    |--------------------------------------------------------------------------
    */

    $html = view(
        'device_return_forms.pdf',
        [
            'deviceReturnForm' => $deviceReturnForm,
            'schoolName'       => $schoolName,
        ]
    )->render();


    /*
    |--------------------------------------------------------------------------
    | مجلد mPDF المؤقت
    |--------------------------------------------------------------------------
    */

    $tempDir = storage_path('app/mpdf-temp');

    if (!is_dir($tempDir)) {

        mkdir(
            $tempDir,
            0775,
            true
        );

    }


    /*
    |--------------------------------------------------------------------------
    | إعداد PDF
    |--------------------------------------------------------------------------
    */

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',

        'margin_left'   => 7,
        'margin_right'  => 7,
        'margin_top'    => 7,
        'margin_bottom' => 7,

        'default_font' => 'dejavusans',

        'autoScriptToLang' => true,
        'autoLangToFont'   => true,

        'tempDir' => $tempDir,
    ]);


    /*
    |--------------------------------------------------------------------------
    | RTL
    |--------------------------------------------------------------------------
    */

    $mpdf->SetDirectionality('rtl');

    $mpdf->SetTitle(
        'استمارة إرجاع العهدة'
    );


    /*
    |--------------------------------------------------------------------------
    | إنشاء PDF
    |--------------------------------------------------------------------------
    */

    $mpdf->WriteHTML($html);


    /*
    |--------------------------------------------------------------------------
    | عرض PDF في المتصفح
    |--------------------------------------------------------------------------
    */

    return response(
        $mpdf->Output(
            'device-return-form-' .
            $deviceReturnForm->id .
            '.pdf',
            'S'
        )
    )
        ->header(
            'Content-Type',
            'application/pdf'
        )
        ->header(
            'Content-Disposition',
            'inline; filename="device-return-form-' .
            $deviceReturnForm->id .
            '.pdf"'
        );
}



}

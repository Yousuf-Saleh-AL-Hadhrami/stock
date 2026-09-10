<?php

namespace App\Http\Controllers;

use App\Events\UpdateDeviceOrder;
use App\Models\CustodyForm;
use App\Models\Department;
use App\Models\DeviceOrder;
use App\Models\DeviceType;
use App\Models\Section;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;

class CustodyFormController extends Controller
{
    use AuthorizesRequests;

  public function index()
{
    $this->authorize('custody_forms.index');

    $custodyForms = CustodyForm::with([
        'deviceType',
        'deviceBrand',
        'deviceModel',
        'department',
        'section',
        'deliveredByUser',
    ])
    ->latest()
    ->paginate(20);

    $schools = DB::connection('expenses')
        ->table('applicants')
        ->where('applicant_type_id', 2)
        ->pluck('applicant_name', 'id');

    return view('custody_forms.index', compact(
        'custodyForms',
        'schools'
    ));
}
    public function create()
    {

    $this->authorize('custody_forms.create');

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

        return view('custody_forms.create', [
            'departments' => $departments,
            'sections'    => $sections,
            'deviceTypes' => $deviceTypes,
            'schools'     => $schools,
            'source_type' => 'direct',
            'source_id'   => null,
        ]);
    }

   public function store(Request $request)
{

    $this->authorize('custody_forms.create');

    $validated = $request->validate([
        'source_type' => [
            'required',
            'in:direct,employee_order,school_order',
        ],

        'source_id' => [
            'nullable',
            'integer',
        ],

        'beneficiary_type' => [
            'required',
            'in:employee,school,department',
        ],

        'employee_name' => [
            'required_if:beneficiary_type,employee',
            'nullable',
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

        'school_id' => [
            'required_if:beneficiary_type,school',
            'nullable',
            'integer',
        ],

        'department_id' => [
            'required_if:beneficiary_type,department',
            'nullable',
            'exists:departments,id',
        ],

        'section_id' => [
            'nullable',
            'exists:sections,id',
        ],

        'device_type_id' => [
            'required',
            'exists:device_types,id',
        ],

        'device_brand_id' => [
            'nullable',
            'exists:device_brands,id',
        ],

        'device_model_id' => [
            'nullable',
            'exists:device_models,id',
        ],

        'serial_number' => [
            'nullable',
            'string',
            'max:255',
        ],

        'asset_code' => [
            'nullable',
            'string',
            'max:255',
        ],

        'device_location_number' => [
            'nullable',
            'string',
            'max:255',
        ],

        'device_condition' => [
            'required',
            'in:new,used',
        ],

        'custody_type' => [
            'required',
            'in:permanent,temporary',
        ],

        'issued_date' => [
            'required',
            'date',
        ],

        'temporary_until' => [
            'nullable',
            'date',
            'after_or_equal:issued_date',
            'required_if:custody_type,temporary',
        ],

        'received_by' => [
            'nullable',
            'string',
            'max:255',
        ],

        'recipient_signature' => [
            'required',
            'string',
        ],

        'notes' => [
            'nullable',
            'string',
        ],
    ], [
        'source_type.required' => 'مصدر العهدة مطلوب.',
        'source_type.in' => 'مصدر العهدة غير صحيح.',

        'beneficiary_type.required' => 'يرجى اختيار نوع المستفيد.',
        'beneficiary_type.in' => 'نوع المستفيد غير صحيح.',

        'employee_name.required_if' =>
            'اسم الموظف مطلوب عند اختيار نوع المستفيد موظف.',

        'school_id.required_if' =>
            'يرجى اختيار المدرسة عند اختيار نوع المستفيد مدرسة.',

        'department_id.required_if' =>
            'يرجى اختيار الدائرة عند اختيار نوع المستفيد دائرة / قسم.',

        'department_id.exists' =>
            'الدائرة المختارة غير موجودة.',

        'section_id.exists' =>
            'القسم المختار غير موجود.',

        'device_type_id.required' =>
            'يرجى اختيار نوع الجهاز.',

        'device_type_id.exists' =>
            'نوع الجهاز غير موجود.',

        'device_brand_id.exists' =>
            'الشركة المصنعة غير موجودة.',

        'device_model_id.exists' =>
            'موديل الجهاز غير موجود.',

        'device_condition.required' =>
            'حالة الجهاز مطلوبة.',

        'device_condition.in' =>
            'حالة الجهاز غير صحيحة.',

        'custody_type.required' =>
            'نوع العهدة مطلوب.',

        'custody_type.in' =>
            'نوع العهدة غير صحيح.',

        'issued_date.required' =>
            'تاريخ التسليم مطلوب.',

        'issued_date.date' =>
            'تاريخ التسليم غير صحيح.',

        'temporary_until.required_if' =>
            'تاريخ انتهاء العهدة مطلوب عند اختيار عهدة مؤقتة.',

        'temporary_until.date' =>
            'تاريخ انتهاء العهدة غير صحيح.',

        'temporary_until.after_or_equal' =>
            'تاريخ انتهاء العهدة يجب أن يكون بعد أو نفس تاريخ التسليم.',

        'recipient_signature.required' =>
            'يرجى توقيع المستلم.',
    ]);

    try {

        /*
        |--------------------------------------------------------------------------
        | نوع العهدة
        |--------------------------------------------------------------------------
        */

        if ($validated['custody_type'] === 'permanent') {
            $validated['temporary_until'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | تنظيف بيانات المستفيد
        |--------------------------------------------------------------------------
        */

        if ($validated['beneficiary_type'] === 'employee') {

            $validated['school_id'] = null;

        }


        if ($validated['beneficiary_type'] === 'school') {

            $validated['employee_name'] = null;
            $validated['job_number'] = null;
            $validated['civil_number'] = null;
            $validated['job_title'] = null;

            $validated['department_id'] = null;
            $validated['section_id'] = null;
        }


        if ($validated['beneficiary_type'] === 'department') {

            $validated['employee_name'] = null;
            $validated['job_number'] = null;
            $validated['civil_number'] = null;
            $validated['job_title'] = null;

            $validated['school_id'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | معالجة توقيع ePad-ink
        |--------------------------------------------------------------------------
        */

        $signature = $validated['recipient_signature'];

        // التأكد أن القيمة Data URL
        if (!str_starts_with($signature, 'data:image')) {

            $signature = 'data:image/png;base64,' . $signature;
        }


        // استخراج Base64 فقط
        $signature = preg_replace(
            '#^data:image/\w+;base64,#i',
            '',
            $signature
        );


        // فك Base64
        $signatureBinary = base64_decode(
            $signature,
            true
        );


        if ($signatureBinary === false) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'تعذر قراءة صورة التوقيع.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | حفظ التوقيع
        |--------------------------------------------------------------------------
        */

        $signatureDirectory =
            'custody-signatures';


        $signatureFileName =
            'signature_' .
            uniqid() .
            '_' .
            time() .
            '.png';


        $signaturePath =
            $signatureDirectory .
            '/' .
            $signatureFileName;


        \Storage::disk('public')->put(
            $signaturePath,
            $signatureBinary
        );


        /*
        |--------------------------------------------------------------------------
        | حفظ المسار بدل Base64
        |--------------------------------------------------------------------------
        */

        $validated['recipient_signature'] =
            $signaturePath;


        /*
        |--------------------------------------------------------------------------
        | بيانات النظام
        |--------------------------------------------------------------------------
        */

        $validated['delivered_by'] =
            auth()->id();

        $validated['receiver_signed_at'] =
            now();


        /*
        |--------------------------------------------------------------------------
        | إنشاء الاستمارة
        |--------------------------------------------------------------------------
        */

        $custodyForm = CustodyForm::create(
            $validated
        );

        event(new UpdateDeviceOrder($custodyForm));



        return redirect()
            ->route('custody_forms.index')
            ->with(
                'success',
                'تم حفظ استمارة العهدة والتوقيع بنجاح.'
            );


    } catch (\Throwable $e) {

        return back()
            ->withInput()
            ->with(
                'error',
                $e->getMessage()
            );
    }
}

    public function show($id)
    {

    $this->authorize('custody_forms.show');

        $custody = CustodyForm::with([
            'deviceType',
            'deviceBrand',
            'deviceModel',
            'department',
            'section',
            'deliveredByUser',
        ])->findOrFail($id);

        $schoolName = null;

        if ($custody->school_id) {
            $schoolName = DB::connection('expenses')
                ->table('applicants')
                ->where('applicant_type_id', 2)
                ->where('id', $custody->school_id)
                ->value('applicant_name');
        }

        return view('custody_forms.show', [
            'custody'    => $custody,
            'schoolName' => $schoolName,
        ]);
    }

    public function edit(string $id)
    {
      $this->authorize('custody_forms.edit');

        $custody = CustodyForm::with([
            'deviceType',
            'deviceBrand',
            'deviceModel',
            'department',
            'section',
        ])->findOrFail($id);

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

        return view('custody_forms.edit', [
            'custody'     => $custody,
            'departments' => $departments,
            'sections'    => $sections,
            'deviceTypes' => $deviceTypes,
            'schools'     => $schools,
        ]);
    }

public function update(Request $request, string $id)
{
    $this->authorize('custody_forms.edit');
    

    $custody = CustodyForm::findOrFail($id);

    $validated = $request->validate([
        'source_type' => [
            'required',
            'in:direct,employee_order,school_order',
        ],

        'source_id' => [
            'nullable',
            'integer',
        ],

        'beneficiary_type' => [
            'required',
            'in:employee,school,department',
        ],

        'employee_name' => [
            'required_if:beneficiary_type,employee',
            'nullable',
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

        'school_id' => [
            'required_if:beneficiary_type,school',
            'nullable',
            'integer',
        ],

        'department_id' => [
            'required_if:beneficiary_type,department',
            'nullable',
            'exists:departments,id',
        ],

        'section_id' => [
            'nullable',
            'exists:sections,id',
        ],

        'device_type_id' => [
            'required',
            'exists:device_types,id',
        ],

        'device_brand_id' => [
            'nullable',
            'exists:device_brands,id',
        ],

        'device_model_id' => [
            'nullable',
            'exists:device_models,id',
        ],

        'serial_number' => [
            'nullable',
            'string',
            'max:255',
        ],

        'asset_code' => [
            'nullable',
            'string',
            'max:255',
        ],

        'device_location_number' => [
            'nullable',
            'string',
            'max:255',
        ],

        'device_condition' => [
            'required',
            'in:new,used',
        ],

        'custody_type' => [
            'required',
            'in:permanent,temporary',
        ],

        'issued_date' => [
            'required',
            'date',
        ],

        'temporary_until' => [
            'nullable',
            'date',
            'after_or_equal:issued_date',
            'required_if:custody_type,temporary',
        ],

        'received_by' => [
            'nullable',
            'string',
            'max:255',
        ],

        'recipient_signature' => [
            'nullable',
            'string',
        ],

        'notes' => [
            'nullable',
            'string',
        ],
    ], [
        'source_type.required' =>
            'مصدر العهدة مطلوب.',

        'source_type.in' =>
            'مصدر العهدة غير صحيح.',

        'beneficiary_type.required' =>
            'يرجى اختيار نوع المستفيد.',

        'beneficiary_type.in' =>
            'نوع المستفيد غير صحيح.',

        'employee_name.required_if' =>
            'اسم الموظف مطلوب عند اختيار نوع المستفيد موظف.',

        'school_id.required_if' =>
            'يرجى اختيار المدرسة عند اختيار نوع المستفيد مدرسة.',

        'department_id.required_if' =>
            'يرجى اختيار الدائرة عند اختيار نوع المستفيد دائرة / قسم.',

        'department_id.exists' =>
            'الدائرة المختارة غير موجودة.',

        'section_id.exists' =>
            'القسم المختار غير موجود.',

        'device_type_id.required' =>
            'يرجى اختيار نوع الجهاز.',

        'device_type_id.exists' =>
            'نوع الجهاز غير موجود.',

        'device_brand_id.exists' =>
            'الشركة المصنعة غير موجودة.',

        'device_model_id.exists' =>
            'موديل الجهاز غير موجود.',

        'device_condition.required' =>
            'حالة الجهاز مطلوبة.',

        'device_condition.in' =>
            'حالة الجهاز غير صحيحة.',

        'custody_type.required' =>
            'نوع العهدة مطلوب.',

        'custody_type.in' =>
            'نوع العهدة غير صحيح.',

        'issued_date.required' =>
            'تاريخ التسليم مطلوب.',

        'issued_date.date' =>
            'تاريخ التسليم غير صحيح.',

        'temporary_until.required_if' =>
            'تاريخ انتهاء العهدة مطلوب عند اختيار عهدة مؤقتة.',

        'temporary_until.date' =>
            'تاريخ انتهاء العهدة غير صحيح.',

        'temporary_until.after_or_equal' =>
            'تاريخ انتهاء العهدة يجب أن يكون بعد أو نفس تاريخ التسليم.',
    ]);

    try {

        /*
        |--------------------------------------------------------------------------
        | نوع العهدة
        |--------------------------------------------------------------------------
        */

        if ($validated['custody_type'] === 'permanent') {
            $validated['temporary_until'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | تنظيف بيانات المستفيد
        |--------------------------------------------------------------------------
        */

        if ($validated['beneficiary_type'] === 'employee') {

            $validated['school_id'] = null;

        }


        if ($validated['beneficiary_type'] === 'school') {

            $validated['employee_name'] = null;
            $validated['job_number'] = null;
            $validated['civil_number'] = null;
            $validated['job_title'] = null;

            $validated['department_id'] = null;
            $validated['section_id'] = null;
        }


        if ($validated['beneficiary_type'] === 'department') {

            $validated['employee_name'] = null;
            $validated['job_number'] = null;
            $validated['civil_number'] = null;
            $validated['job_title'] = null;

            $validated['school_id'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | معالجة التوقيع
        |--------------------------------------------------------------------------
        |
        | الحالات:
        |
        | 1. المستخدم لم يغير التوقيع
        |    => القيمة الموجودة ستكون مسار PNG قديم
        |    => لا نفعل شيئاً.
        |
        | 2. المستخدم وقع من جديد
        |    => القيمة ستكون Data URL / Base64
        |    => نحفظ PNG جديد
        |    => نحذف القديم
        |    => نحدث المسار.
        |
        */


        $newSignature =
            $validated['recipient_signature'] ?? null;


        $oldSignature =
            $custody->recipient_signature;


        /*
        |--------------------------------------------------------------------------
        | التحقق هل القيمة توقيع جديد أم مسار توقيع قديم
        |--------------------------------------------------------------------------
        */

        $isNewSignature = false;


        if (
            !empty($newSignature) &&
            (
                str_starts_with(
                    $newSignature,
                    'data:image'
                )
                ||
                preg_match(
                    '/^[A-Za-z0-9+\/=\r\n]+$/',
                    $newSignature
                )
            )
        ) {
            $isNewSignature = true;
        }


        /*
        |--------------------------------------------------------------------------
        | إذا كان هناك توقيع جديد
        |--------------------------------------------------------------------------
        */

        if ($isNewSignature) {

            $signature = $newSignature;


            /*
            |--------------------------------------------------------------------------
            | التأكد أن القيمة Data URL
            |--------------------------------------------------------------------------
            */

            if (!str_starts_with($signature, 'data:image')) {

                $signature =
                    'data:image/png;base64,' .
                    $signature;
            }


            /*
            |--------------------------------------------------------------------------
            | استخراج Base64 فقط
            |--------------------------------------------------------------------------
            */

            $signature = preg_replace(
                '#^data:image/\w+;base64,#i',
                '',
                $signature
            );


            /*
            |--------------------------------------------------------------------------
            | إزالة أي مسافات أو أسطر جديدة
            |--------------------------------------------------------------------------
            */

            $signature =
                preg_replace(
                    '/\s+/',
                    '',
                    $signature
                );


            /*
            |--------------------------------------------------------------------------
            | فك Base64
            |--------------------------------------------------------------------------
            */

            $signatureBinary =
                base64_decode(
                    $signature,
                    true
                );


            if ($signatureBinary === false) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'تعذر قراءة صورة التوقيع الجديد.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | التحقق من أن الملف الناتج فعلاً صورة
            |--------------------------------------------------------------------------
            */

            if (
                @getimagesizefromstring(
                    $signatureBinary
                ) === false
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'ملف التوقيع الجديد غير صالح.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | إنشاء اسم ومسار التوقيع الجديد
            |--------------------------------------------------------------------------
            */

            $signatureDirectory =
                'custody-signatures';


            $signatureFileName =
                'signature_' .
                uniqid() .
                '_' .
                time() .
                '.png';


            $newSignaturePath =
                $signatureDirectory .
                '/' .
                $signatureFileName;


            /*
            |--------------------------------------------------------------------------
            | حفظ التوقيع الجديد
            |--------------------------------------------------------------------------
            */

            \Storage::disk('public')->put(
                $newSignaturePath,
                $signatureBinary
            );


            /*
            |--------------------------------------------------------------------------
            | حذف التوقيع القديم
            |--------------------------------------------------------------------------
            */

            if (
                !empty($oldSignature) &&
                \Storage::disk('public')->exists(
                    $oldSignature
                )
            ) {

                \Storage::disk('public')->delete(
                    $oldSignature
                );
            }


            /*
            |--------------------------------------------------------------------------
            | وضع مسار التوقيع الجديد في قاعدة البيانات
            |--------------------------------------------------------------------------
            */

            $validated['recipient_signature'] =
                $newSignaturePath;


            /*
            |--------------------------------------------------------------------------
            | وقت إعادة التوقيع
            |--------------------------------------------------------------------------
            */

            $validated['receiver_signed_at'] =
                now();

        } else {

            /*
            |--------------------------------------------------------------------------
            | لا يوجد توقيع جديد
            |--------------------------------------------------------------------------
            |
            | نحذف recipient_signature من update
            | حتى لا يتم استبدال المسار القديم.
            |
            */

            unset(
                $validated['recipient_signature']
            );

        }


        /*
        |--------------------------------------------------------------------------
        | تحديث الاستمارة
        |--------------------------------------------------------------------------
        */

        $custody->update(
            $validated
        );


        /*
        |--------------------------------------------------------------------------
        | نجاح
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('custody_forms.index')
            ->with(
                'success',
                'تم تحديث استمارة العهدة بنجاح.'
            );


    } catch (\Throwable $e) {

        return back()
            ->withInput()
            ->with(
                'error',
                $e->getMessage()
            );
    }
}


    public function destroy(string $id)
    {
       $this->authorize('custody_forms.delete');

        $custody = CustodyForm::findOrFail($id);

        $custody->delete();

        return redirect()
            ->route('custody_forms.index')
            ->with('success', 'تم حذف استمارة العهدة بنجاح.');
    }

    public function pdf(CustodyForm $custodyForm)
    {
        $custodyForm->load([
            'deviceType',
            'deviceBrand',
            'deviceModel',
            'department',
            'section',
            'deliveredByUser',
        ]);

        $schoolName = null;

        if ($custodyForm->school_id) {
            $schoolName = DB::connection('expenses')
                ->table('applicants')
                ->where('applicant_type_id', 2)
                ->where('id', $custodyForm->school_id)
                ->value('applicant_name');
        }

        $html = view('custody_forms.pdf', [
            'custodyForm' => $custodyForm,
            'schoolName'  => $schoolName,
        ])->render();

        $tempDir = storage_path('app/mpdf-temp');

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0775, true);
        }

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 7,
            'margin_right' => 7,
            'margin_top' => 7,
            'margin_bottom' => 7,
            'default_font' => 'dejavusans',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'tempDir' => $tempDir,
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->SetTitle('استمارة عهدة جهاز');

        $mpdf->WriteHTML($html);

        return response(
            $mpdf->Output('custody-form-' . $custodyForm->id . '.pdf', 'S')
        )
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="custody-form-' . $custodyForm->id . '.pdf"');
    }


       public function byDepartment($id)
    {
        $sections = Section::where('department_id', $id)->get();

        return response()->json($sections);
    }


}
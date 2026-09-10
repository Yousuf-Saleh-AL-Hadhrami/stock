<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">

    <style>
       @page {
    margin-top: 35mm;
    margin-left: 7mm;
    margin-right: 7mm;
    margin-bottom: 7mm;
}

        body {
            font-family: dejavusans;
            direction: rtl;
            text-align: center;
            font-size: 10px;
            color: #000;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
            text-align: center;
            font-size: 14px;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 4px;
            vertical-align: middle;
        }

        .title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid #000;
            padding: 7px;
            margin-bottom: 7px;
        }

        .header {
            background: #eee;
            font-weight: bold;
            text-align: center;
        }

        .label {
            width: 15%;
            font-weight: bold;
            white-space: nowrap;
        }

        .center {
            text-align: center;
        }

        .small {
            font-size: 9px;
        }

        .checkbox {
            font-size: 12px;
            font-family: dejavusans;
        }

        .dots {
            letter-spacing: 1px;
        }

        .top {
            vertical-align: top;
        }

        .notes {
            height: 110px;
            vertical-align: top;
        }

        .pledge {
            font-size: 9.5px;
            line-height: 1.8;
        }

        .signature {
            width: 130px;
            height: 55px;
        }

        .ltr {
            direction: ltr;
            text-align: right;
        }

        .footer td {
            font-size: 8px;
            text-align: center;
            padding: 3px;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

@php

    $deviceTypeName  = optional($custodyForm->deviceType)->name ?? '';
    $deviceBrandName = optional($custodyForm->deviceBrand)->name ?? '';
    $deviceModelName = optional($custodyForm->deviceModel)->name ?? '';

    $departmentName = optional($custodyForm->department)->name ?? '';
    $sectionName    = optional($custodyForm->section)->name ?? '';

    $deliveredByName =
        optional($custodyForm->deliveredByUser)->name
        ?? $custodyForm->received_by
        ?? '';

    $isEmployee =
        $custodyForm->beneficiary_type === 'employee';

    $isDepartment =
        $custodyForm->beneficiary_type === 'department';


    $deviceTypeLower = mb_strtolower($deviceTypeName);


    $isDesktop =
        str_contains($deviceTypeName,'مكتبي')
        ||
        str_contains($deviceTypeLower,'desktop');


    $isLaptop =
        str_contains($deviceTypeName,'محمول')
        ||
        str_contains($deviceTypeLower,'laptop');


    $isNew =
        $custodyForm->device_condition === 'new';


    $isUsed =
        $custodyForm->device_condition === 'used';


    $isPermanent =
        $custodyForm->custody_type === 'permanent';


    $isTemporary =
        $custodyForm->custody_type === 'temporary';


    $issuedDate =
        $custodyForm->issued_date
        ?
        \Carbon\Carbon::parse($custodyForm->issued_date)
            ->format('Y-m-d')
        :
        '';


    $temporaryUntil =
        $custodyForm->temporary_until
        ?
        \Carbon\Carbon::parse($custodyForm->temporary_until)
            ->format('Y-m-d')
        :
        '';


    /*
       معالجة التوقيع
    */

    $signature = $custodyForm->recipient_signature;

    if ($signature && !str_starts_with($signature,'data:image')) {

        if (file_exists(storage_path('app/public/'.$signature))) {

            $signature =
                'data:image/png;base64,' .
                base64_encode(
                    file_get_contents(
                        storage_path('app/public/'.$signature)
                    )
                );
        }
    }


    $hasSignature =
        !empty($signature)
        &&
        str_starts_with($signature,'data:image');


@endphp

<div class="title">
    استمارة عهدة جهاز ( دائم / مؤقت ) للموظفين وأقسام المديرية
</div>


<table>

<tr>

<td colspan="4" class="header">
    لاستخدام الجهة الطالبة

    <br>

    <span class="checkbox">
        {{ $isEmployee ? '☑':'☐' }}
    </span>
    موظف

    &nbsp;&nbsp;

    <span class="checkbox">
        {{ $isDepartment ? '☑':'☐' }}
    </span>
    قسم
</td>


<td colspan="4" class="header">
    لاستخدام قسم الدعم الفني وإدارة الأجهزة
</td>

</tr>


<tr>

<td class="label">
    اسم الموظف
</td>

<td colspan="3">
    {{ $custodyForm->employee_name }}
</td>


<td class="label">
    نوع الجهاز
</td>

<td colspan="3">

حاسوب

<span class="checkbox">
{{ $isDesktop ? '☑':'☐' }}
</span>

مكتبي

&nbsp;

<span class="checkbox">
{{ $isLaptop ? '☑':'☐' }}
</span>

محمول


<br>

<span class="small">
ملحقات:
..........................................................
</span>

<br>

<span class="small">
قطع غيار:
..........................................................
</span>

</td>

</tr>


<tr>

<td class="label">
المسمى الوظيفي
</td>

<td colspan="3">
{{ $custodyForm->job_title }}
</td>


<td class="label">
حالة الجهاز
</td>

<td colspan="3" class="center">


<span class="checkbox">
{{ $isNew ? '☑':'☐' }}
</span>

جديد


&nbsp;&nbsp;


<span class="checkbox">
{{ $isUsed ? '☑':'☐' }}
</span>

مستعمل


</td>

</tr>


<tr>

<td class="label">
    الدائرة
</td>

<td colspan="3">
    {{ $departmentName }}
</td>


<td class="label">
    طراز الجهاز
</td>

<td colspan="3">
    {{ $deviceBrandName }}
</td>

</tr>


<tr>

<td class="label">
    القسم
</td>

<td colspan="3">
    {{ $sectionName }}
</td>


<td class="label">
    رمز الجهاز في نظام أصول
</td>

<td colspan="3">
    {{ $custodyForm->asset_code }}
</td>

</tr>


<tr>

<td class="label">
    الرقم الوظيفي
</td>

<td colspan="3">
    {{ $custodyForm->job_number }}
</td>


<td class="label">
    موديل الجهاز
</td>

<td colspan="3">
    {{ $deviceModelName }}
</td>

</tr>


<tr>

<td class="label">
    الرقم المدني
</td>

<td colspan="3">
    {{ $custodyForm->civil_number }}
</td>


<td class="label">
    رقم موقع الجهاز
</td>

<td colspan="3">
    {{ $custodyForm->device_location_number }}
</td>

</tr>


<tr>

<td class="label">
    الرقم التسلسلي
</td>

<td colspan="7" class="ltr">
    {{ $custodyForm->serial_number }}
</td>

</tr>


</table>



<table>

<tr>

<td colspan="4" class="header">
    الملاحظات
</td>


<td colspan="4" class="header">
    نوع الجهاز المطلوب
</td>

</tr>



<tr>

<td colspan="4" class="notes">

تم تسليم الجهاز القديم في حال كون الموظف لديه جهاز مسبقاً

<br><br>

الطراز والموديل:
......................................................

<br>

الرقم التسلسلي:
......................................................

<br>

رمز الجهاز في نظام أصول:
......................................

<br><br>


☐ تعيين جديد بالمديرية

<br>

☐ لا يوجد لديه جهاز مسبقاً

<br>

☐ يضاف إلى قائمة الطلبات


@if(!empty($custodyForm->notes))

<br>

<strong>
ملاحظات إضافية:
</strong>

{{ $custodyForm->notes }}

@endif


</td>



<td colspan="4" class="notes">

<span class="checkbox">
{{ $isDesktop ? '☑':'☐' }}
</span>

جهاز حاسوب مكتبي


<br><br>


<span class="checkbox">
{{ $isLaptop ? '☑':'☐' }}
</span>

جهاز حاسوب محمول


<br><br>


☐ ملحقات الحاسوب:

............................................


<br><br>


☐ قطع غيار:

............................................


</td>

</tr>


</table>




<table>


<tr>

<td class="header">
    حالة الطلب
</td>

</tr>


<tr>

<td>


<span class="checkbox">
{{ $isPermanent ? '☑':'☐' }}
</span>

جهاز دائم


&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;


<span class="checkbox">
{{ $isTemporary ? '☑':'☐' }}
</span>

جهاز مؤقت


&nbsp;&nbsp;&nbsp;&nbsp;


الفترة:

@if($isTemporary)

{{ $temporaryUntil }}

@else

....................................................

@endif


</td>

</tr>


</table>





<table>


<tr>

<td class="pledge">


<div>
* أقر أنا المذكور أعلاه بأن البيانات المذكورة صحيحة.
</div>


<div>
* أتعهد بإبلاغ القسم المختص في حال انتقالي إلى جهة أخرى داخل أو خارج المديرية أو استكمال الدراسة أو الاستقالة أو التقاعد لتحديث البيانات أو إرجاع العهدة.
</div>


<div>
* أتعهد بإرجاع الجهاز إلى القسم المختص بعد انتهاء الفترة الزمنية الخاصة بطلب الجهاز المؤقت.
</div>


</td>

</tr>


</table>





<table>


<tr>


<td class="label">
توقيع الموظف
</td>



<td colspan="3" class="center">


@if($hasSignature)

<img
src="{{ $signature }}"
class="signature"
>


@else

....................................

@endif


<br>


<span class="small">
عند استلام الجهاز
</span>


</td>




<td class="label">
قام بتسليم الجهاز
</td>



<td colspan="3">

{{ $deliveredByName }}

</td>


</tr>





<tr>


<td class="label">
تاريخ الاستلام
</td>


<td colspan="3">

{{ $issuedDate }}

</td>



<td class="label">
التوقيع
</td>


<td colspan="3">

....................................................

</td>


</tr>


</table>





<table class="footer">


<tr>

<td>
برنامج الحملة التعريفية
</td>


<td>
التاريخ:
{{ now()->format('Y-m-d') }}
</td>


<td>
الرمز: ن إ ج .......
</td>


<td>
الإصدار: 00
</td>


<td>
الصفحة 1
</td>


</tr>



<tr>

<td>
رقم المراسلة:
</td>


<td colspan="4">
الصفحة 1 / 1
</td>


</tr>


</table>



</body>

</html>
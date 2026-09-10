<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <style>

        body {
            font-family: dejavusans;
            direction: rtl;
            font-size: 12px;
            color: #222;
            line-height: 1.7;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .header-subtitle {
            font-size: 13px;
            color: #555;
        }

        .form-number {
            text-align: left;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .section {
            border: 1px solid #bbb;
            margin-bottom: 12px;
        }

        .section-title {
            background: #eeeeee;
            border-bottom: 1px solid #bbb;
            padding: 7px 10px;
            font-weight: bold;
            font-size: 13px;
        }

        .section-body {
            padding: 10px;
        }

        table.info-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.info-table td {
            padding: 5px 7px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        .label {
            width: 22%;
            font-weight: bold;
            background: #f8f8f8;
        }

        .value {
            width: 28%;
        }

        table.devices {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        table.devices th,
        table.devices td {
            border: 1px solid #999;
            padding: 5px;
            text-align: center;
            vertical-align: middle;
        }

        table.devices th {
            background: #eeeeee;
            font-weight: bold;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 10px;
            border: 1px solid #ddd;
        }

        .signature-title {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .signature-img {
            max-width: 200px;
            max-height: 100px;
        }

        .acknowledgement {
            padding: 8px;
            background: #f8f8f8;
            border: 1px solid #ddd;
            margin-top: 8px;
        }

        .notes {
            min-height: 40px;
        }

        .footer {
            margin-top: 15px;
            text-align: center;
            color: #777;
            font-size: 9px;
        }

    </style>

</head>

<body>

    {{-- العنوان --}}

    <div class="header">

        <div class="header-title">
            استمارة إرجاع العهدة
        </div>

        <div class="header-subtitle">
            إرجاع أجهزة ومعدات تقنية المعلومات
        </div>

    </div>


    <div class="form-number">
        رقم الاستمارة:
        <strong>
            #{{ $deviceReturnForm->id }}
        </strong>
    </div>


    {{-- بيانات الموظف --}}

    <div class="section">

        <div class="section-title">
            بيانات الموظف
        </div>

        <div class="section-body">

            <table class="info-table">

                <tr>

                    <td class="label">
                        اسم الموظف
                    </td>

                    <td class="value">
                        {{ $deviceReturnForm->employee_name ?? '-' }}
                    </td>

                    <td class="label">
                        الرقم الوظيفي
                    </td>

                    <td class="value">
                        {{ $deviceReturnForm->job_number ?? '-' }}
                    </td>

                </tr>

                <tr>

                    <td class="label">
                        الرقم المدني
                    </td>

                    <td class="value">
                        {{ $deviceReturnForm->civil_number ?? '-' }}
                    </td>

                    <td class="label">
                        المسمى الوظيفي
                    </td>

                    <td class="value">
                        {{ $deviceReturnForm->job_title ?? '-' }}
                    </td>

                </tr>

            </table>

        </div>

    </div>


    {{-- بيانات الإرجاع --}}

    <div class="section">

        <div class="section-title">
            بيانات الإرجاع
        </div>

        <div class="section-body">

            <table class="info-table">

                <tr>

                    <td class="label">
                        رقم المراسلة
                    </td>

                    <td class="value">
                        {{ $deviceReturnForm->correspondence_no ?? '-' }}
                    </td>

                    <td class="label">
                        تاريخ الإرجاع
                    </td>

                    <td class="value">
                        {{ $deviceReturnForm->form_date ?? '-' }}
                    </td>

                </tr>

                <tr>

                    <td class="label">
                        سبب الإرجاع
                    </td>

                    <td class="value">

                        @switch($deviceReturnForm->return_reason)

                            @case('resignation')
                                استقالة
                                @break

                            @case('end_of_service')
                                انتهاء خدمة
                                @break

                            @case('transfer')
                                نقل
                                @break

                            @case('study_or_long_leave')
                                إجازة دراسية / إجازة طويلة
                                @break

                            @case('other')
                                {{ $deviceReturnForm->return_reason_other ?? 'أخرى' }}
                                @break

                            @default
                                -
                        @endswitch

                    </td>

                    <td class="label">
                        الجهة المستلمة
                    </td>

                    <td class="value">

                        @if($deviceReturnForm->receiving_entity_type === 'school')

                            مدرسة

                        @else

                            دائرة / قسم

                        @endif

                    </td>

                </tr>

                @if($deviceReturnForm->receiving_entity_type === 'school')

                    <tr>

                        <td class="label">
                            المدرسة
                        </td>

                        <td colspan="3">

                            {{ $schoolName ?? '-' }}

                        </td>

                    </tr>

                @else

                    <tr>

                        <td class="label">
                            الدائرة
                        </td>

                        <td class="value">
                            {{ optional($deviceReturnForm->department)->name ?? '-' }}
                        </td>

                        <td class="label">
                            القسم
                        </td>

                        <td class="value">
                            {{ optional($deviceReturnForm->section)->name ?? '-' }}
                        </td>

                    </tr>

                @endif

            </table>

        </div>

    </div>


    {{-- الأجهزة --}}

    <div class="section">

        <div class="section-title">
            الأجهزة المرتجعة
        </div>

        <div class="section-body">

            <table class="devices">

                <thead>

                    <tr>

                        <th width="4%">
                            #
                        </th>

                        <th>
                            نوع الجهاز
                        </th>

                        <th>
                            الشركة
                        </th>

                        <th>
                            الموديل
                        </th>

                        <th>
                            الرقم التسلسلي
                        </th>

                        <th>
                            رمز الأصل
                        </th>

                        <th>
                            رقم الموقع
                        </th>

                        <th>
                            ملاحظات
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($deviceReturnForm->items as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>

                                {{ optional($item->deviceType)->name ?? '-' }}

                                @if($item->device_type_other_label)

                                    <br>

                                    <small>
                                        {{ $item->device_type_other_label }}
                                    </small>

                                @endif

                            </td>

                            <td>
                                {{ optional($item->deviceBrand)->name ?? '-' }}
                            </td>

                            <td>
                                {{ optional($item->deviceModel)->name ?? '-' }}
                            </td>

                            <td>
                                {{ $item->serial_number ?? '-' }}
                            </td>

                            <td>
                                {{ $item->asset_code ?? '-' }}
                            </td>

                            <td>
                                {{ $item->device_location_number ?? '-' }}
                            </td>

                            <td>
                                {{ $item->notes ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">
                                لا توجد أجهزة

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- الإقرار --}}

    <div class="section">

        <div class="section-title">
            إقرار الموظف
        </div>

        <div class="section-body">

            <div class="acknowledgement">

                أقر أنا الموظف المذكور أعلاه بأنه تم تسليم الأجهزة والعهد
                الموضحة في هذه الاستمارة، كما تم نقل ملفاتي حسب الإجراءات
                المتبعة.

            </div>

        </div>

    </div>


    {{-- التوقيعات --}}

    <div class="section">

        <div class="section-title">
            التوقيعات
        </div>

        <div class="section-body">

            <table class="signature-table">

                <tr>

                    <td>

                        <div class="signature-title">
                            توقيع الموظف
                        </div>

                        @if($deviceReturnForm->employee_signature)

                            <img
                                src="{{ storage_path('app/public/' . $deviceReturnForm->employee_signature) }}"
                                class="signature-img"
                                alt="توقيع الموظف">

                        @else

                            لا يوجد توقيع

                        @endif

                        <br><br>

                        التاريخ:

                        {{ $deviceReturnForm->employee_signed_at ?? '-' }}

                    </td>


                    <td>

                        <div class="signature-title">
                            توقيع مستلم الأجهزة
                        </div>

                        @if($deviceReturnForm->received_by_signature)

                            <img
                                src="{{ storage_path('app/public/' . $deviceReturnForm->received_by_signature) }}"
                                class="signature-img"
                                alt="توقيع المستلم">

                        @else

                            لا يوجد توقيع

                        @endif

                        <br><br>

                        التاريخ:

                        {{ $deviceReturnForm->received_by_signed_at ?? '-' }}

                    </td>

                </tr>

            </table>

        </div>

    </div>


    {{-- المعتمد --}}

    @if($deviceReturnForm->approved_by_name)

        <div class="section">

            <div class="section-title">
                الاعتماد
            </div>

            <div class="section-body">

                <table class="info-table">

                    <tr>

                        <td class="label">
                            المعتمد
                        </td>

                        <td>
                            {{ $deviceReturnForm->approved_by_name }}
                        </td>

                    </tr>

                </table>

            </div>

        </div>

    @endif


    {{-- الملاحظات --}}

    @if($deviceReturnForm->notes)

        <div class="section">

            <div class="section-title">
                الملاحظات
            </div>

            <div class="section-body notes">

                {{ $deviceReturnForm->notes }}

            </div>

        </div>

    @endif


    <div class="footer">

        استمارة إرجاع العهدة رقم #{{ $deviceReturnForm->id }}

    </div>

</body>

</html>

@extends('layouts.main_layout')

@section('content')

<style>
    .show-page {
        direction: rtl;
    }

    .info-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 0 20px rgba(0,0,0,.08);
    }

    .section-title {
        background: #f8f9fa;
        padding: 12px 15px;
        border-right: 4px solid #0d6efd;
        font-weight: 700;
        margin-bottom: 15px;
        border-radius: 8px;
    }

    .info-row {
        margin-bottom: 12px;
    }

    .info-label {
        font-weight: 700;
        color: #6c757d;
        min-width: 140px;
        display: inline-block;
    }

    .signature-box {
        text-align: center;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        padding: 20px;
        background: #fff;
        min-height: 250px;
    }

    .signature-box img {
        max-width: 100%;
        max-height: 220px;
    }
</style>

<div class="container-fluid show-page">

    <div class="card info-card">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="fas fa-file-signature me-2"></i>
                تفاصيل استمارة العهدة رقم #{{ $custody->id }}
            </h5>

            <a href="{{ route('custody_forms.index') }}"
               class="btn btn-light btn-sm">

                <i class="fas fa-arrow-right ms-1"></i>
                رجوع

            </a>

        </div>

        <div class="card-body">

            <div class="row">

                {{-- بيانات المستفيد --}}
                <div class="col-md-6 mb-4">

                    <div class="section-title">
                        بيانات المستفيد
                    </div>

                    <div class="info-row">
                        <span class="info-label">نوع المستفيد:</span>

                        @switch($custody->beneficiary_type)
                            @case('employee')
                                موظف
                                @break

                            @case('school')
                                مدرسة
                                @break

                            @case('department')
                                دائرة / قسم
                                @break

                            @default
                                -
                        @endswitch
                    </div>

                    @if($custody->beneficiary_type == 'employee')

                        <div class="info-row">
                            <span class="info-label">اسم الموظف:</span>
                            {{ $custody->employee_name ?? '-' }}
                        </div>

                        <div class="info-row">
                            <span class="info-label">الرقم الوظيفي:</span>
                            {{ $custody->job_number ?? '-' }}
                        </div>

                        <div class="info-row">
                            <span class="info-label">الرقم المدني:</span>
                            {{ $custody->civil_number ?? '-' }}
                        </div>

                        <div class="info-row">
                            <span class="info-label">المسمى الوظيفي:</span>
                            {{ $custody->job_title ?? '-' }}
                        </div>

                    @elseif($custody->beneficiary_type == 'school')

                        <div class="info-row">
                            <span class="info-label">المدرسة:</span>
                            {{ $schoolName ?? '-' }}
                        </div>

                    @elseif($custody->beneficiary_type == 'department')

                        <div class="info-row">
                            <span class="info-label">الدائرة:</span>
                            {{ optional($custody->department)->name ?? '-' }}
                        </div>

                        <div class="info-row">
                            <span class="info-label">القسم:</span>
                            {{ optional($custody->section)->name ?? '-' }}
                        </div>

                    @endif

                </div>

                {{-- بيانات الجهاز --}}
                <div class="col-md-6 mb-4">

                    <div class="section-title">
                        بيانات الجهاز
                    </div>

                    <div class="info-row">
                        <span class="info-label">نوع الجهاز:</span>
                        {{ optional($custody->deviceType)->name ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">الشركة المصنعة:</span>
                        {{ optional($custody->deviceBrand)->name ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">الموديل:</span>
                        {{ optional($custody->deviceModel)->name ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">الرقم التسلسلي:</span>
                        {{ $custody->serial_number ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">رمز الأصل:</span>
                        {{ $custody->asset_code ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">رقم الموقع:</span>
                        {{ $custody->device_location_number ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">الحالة:</span>

                        @if($custody->device_condition == 'new')
                            <span class="badge bg-success">جديد</span>
                        @else
                            <span class="badge bg-warning text-dark">مستعمل</span>
                        @endif
                    </div>

                </div>

            </div>

            <hr>

            <div class="row">

                {{-- بيانات العهدة --}}
                <div class="col-md-6 mb-4">

                    <div class="section-title">
                        بيانات العهدة
                    </div>

                    <div class="info-row">
                        <span class="info-label">نوع العهدة:</span>

                        @if($custody->custody_type == 'permanent')
                            <span class="badge bg-primary">
                                دائمة
                            </span>
                        @else
                            <span class="badge bg-warning text-dark">
                                مؤقتة
                            </span>
                        @endif
                    </div>

                    <div class="info-row">
                        <span class="info-label">تاريخ التسليم:</span>
                        {{ $custody->issued_date ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">حتى تاريخ:</span>
                        {{ $custody->temporary_until ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">المستلم بواسطة:</span>
                        {{ $custody->received_by ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">تاريخ التوقيع:</span>
                        {{ $custody->receiver_signed_at ?? '-' }}
                    </div>

                    <div class="info-row">
                        <span class="info-label">عرض إستمارة العهدة:</span>

                        <a href="{{ route('custody_forms.pdf', $custody->id) }}"
                           class="btn btn-success btn-sm"
                           title="PDF">

                            <i class="fas fa-file-pdf"></i>
                            PDF

                        </a>
                    </div>

                </div>

                {{-- التوقيع --}}
                <div class="col-md-6 mb-4">

                    <div class="section-title">
                        توقيع المستلم
                    </div>

                    <div class="signature-box">

                        @if(!empty($custody->recipient_signature))

                            <img src="{{ asset('storage/' . $custody->recipient_signature) }}"
                                 class="img-fluid"
                                 style="max-width:100%; max-height:220px; object-fit:contain;"
                                 alt="توقيع المستلم">

                        @else

                            <span class="badge bg-danger p-2">
                                لا يوجد توقيع
                            </span>

                        @endif

                    </div>

                </div>

            </div>

            @if(!empty($custody->notes))

                <hr>

                <div class="section-title">
                    الملاحظات
                </div>

                <div class="alert alert-light">
                    {{ $custody->notes }}
                </div>

            @endif

        </div>

    </div>

</div>

@endsection
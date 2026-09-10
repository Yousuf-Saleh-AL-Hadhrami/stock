@extends('layouts.main_layout')

@section('title', 'عرض استمارة إرجاع العهدة')

@section('content')

<style>
    .return-show {
        direction: rtl;
    }

    .return-show .page-header {
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .return-show .section-card {
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
        background: #fff;
    }

    .return-show .section-header {
        background: #f8fafc;
        padding: 15px 20px;
        font-weight: 700;
        color: #0d6efd;
        border-bottom: 1px solid #e9ecef;
    }

    .return-show .section-body {
        padding: 20px;
    }

    .return-show .info-label {
        color: #6c757d;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .return-show .info-value {
        font-weight: 600;
        color: #212529;
        min-height: 24px;
    }

    .return-show .signature-img {
        max-width: 220px;
        max-height: 120px;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 5px;
        background: #fff;
        object-fit: contain;
    }

    .return-show .table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .return-show .table th {
        white-space: nowrap;
        font-weight: 700;
    }

    .return-show .table td {
        vertical-align: middle;
    }

    .return-show .empty-state {
        padding: 30px;
        color: #6c757d;
        text-align: center;
    }

    .return-show .notes-box {
        background: #f8fafc;
        border-radius: 10px;
        padding: 15px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .return-show .btn {
        border-radius: 8px;
    }
</style>

<div class="container-fluid return-show">

    {{-- رأس الصفحة --}}
    <div class="card shadow-sm border-0 page-header">

        <div class="card-header bg-primary text-white
                    d-flex justify-content-between
                    align-items-center flex-wrap gap-2">

            <h5 class="mb-0">
                <i class="fas fa-file-alt me-2"></i>
                استمارة إرجاع العهدة #{{ $deviceReturnForm->id }}
            </h5>

            <div class="d-flex gap-2">

                <a href="{{ route('device_return_forms.edit', $deviceReturnForm) }}"
                   class="btn btn-warning">

                    <i class="fas fa-edit me-1"></i>
                    تعديل

                </a>

                <a href="{{ route('device_return_forms.index') }}"
                   class="btn btn-light">

                    <i class="fas fa-arrow-right me-1"></i>
                    رجوع

                </a>

            </div>

        </div>

    </div>


    {{-- رسائل النظام --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            <i class="fas fa-check-circle me-1"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>

        </div>

    @endif


    {{-- =========================
         بيانات الموظف
    ========================== --}}
    <div class="section-card">

        <div class="section-header">

            <i class="fas fa-user me-2"></i>
            بيانات الموظف

        </div>

        <div class="section-body">

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="info-label">
                        اسم الموظف
                    </div>

                    <div class="info-value">
                        {{ $deviceReturnForm->employee_name ?? '-' }}
                    </div>

                </div>


                <div class="col-md-4">

                    <div class="info-label">
                        الرقم الوظيفي
                    </div>

                    <div class="info-value">
                        {{ $deviceReturnForm->job_number ?? '-' }}
                    </div>

                </div>


                <div class="col-md-4">

                    <div class="info-label">
                        الرقم المدني
                    </div>

                    <div class="info-value">
                        {{ $deviceReturnForm->civil_number ?? '-' }}
                    </div>

                </div>


                <div class="col-md-4">

                    <div class="info-label">
                        المسمى الوظيفي
                    </div>

                    <div class="info-value">
                        {{ $deviceReturnForm->job_title ?? '-' }}
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================
         بيانات الإرجاع
    ========================== --}}
    <div class="section-card">

        <div class="section-header">

            <i class="fas fa-undo me-2"></i>
            بيانات الإرجاع

        </div>

        <div class="section-body">

            <div class="row g-4">

                {{-- رقم المراسلة --}}
                <div class="col-md-4">

                    <div class="info-label">
                        رقم المراسلة
                    </div>

                    <div class="info-value">
                        {{ $deviceReturnForm->correspondence_no ?? '-' }}
                    </div>

                </div>


                {{-- تاريخ الإرجاع --}}
                <div class="col-md-4">

                    <div class="info-label">
                        تاريخ الإرجاع
                    </div>

                    <div class="info-value">
                        {{ $deviceReturnForm->form_date ?? '-' }}
                    </div>

                </div>


                {{-- سبب الإرجاع --}}
                <div class="col-md-4">

                    <div class="info-label">
                        سبب الإرجاع
                    </div>

                    <div class="info-value">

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

                    </div>

                </div>


                {{-- الجهة المستلمة --}}
                <div class="col-md-4">

                    <div class="info-label">
                        الجهة المستلمة
                    </div>

                    <div class="info-value">

                        @if($deviceReturnForm->receiving_entity_type === 'school')

                            <span class="badge bg-success">
                                <i class="fas fa-school me-1"></i>
                                مدرسة
                            </span>

                        @else

                            <span class="badge bg-primary">
                                <i class="fas fa-building me-1"></i>
                                دائرة / قسم
                            </span>

                        @endif

                    </div>

                </div>


                {{-- المدرسة --}}
                @if($deviceReturnForm->receiving_entity_type === 'school')

                    <div class="col-md-4">

                        <div class="info-label">
                            المدرسة
                        </div>

                        <div class="info-value">

                            {{ $deviceReturnForm->school_id ?? '-' }}

                        </div>

                    </div>

                @else

                    {{-- الدائرة --}}
                    <div class="col-md-4">

                        <div class="info-label">
                            الدائرة
                        </div>

                        <div class="info-value">

                            {{ optional($deviceReturnForm->department)->name ?? '-' }}

                        </div>

                    </div>


                    {{-- القسم --}}
                    <div class="col-md-4">

                        <div class="info-label">
                            القسم
                        </div>

                        <div class="info-value">

                            {{ optional($deviceReturnForm->section)->name ?? '-' }}

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- =========================
         الأجهزة المرتجعة
    ========================== --}}
    <div class="section-card">

        <div class="section-header">

            <i class="fas fa-laptop me-2"></i>
            الأجهزة المرتجعة

        </div>

        <div class="section-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">

                        <tr>

                            <th>#</th>
                            <th>نوع الجهاز</th>
                            <th>الشركة</th>
                            <th>الموديل</th>
                            <th>الرقم التسلسلي</th>
                            <th>رمز الأصل</th>
                            <th>رقم موقع الجهاز</th>
                            <th>ملاحظات</th>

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

                                    <div class="empty-state">

                                        <i class="fas fa-laptop fa-2x mb-2 d-block"></i>

                                        لا توجد أجهزة مرتجعة

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- =========================
         التواقيع
    ========================== --}}
    <div class="section-card">

        <div class="section-header">

            <i class="fas fa-signature me-2"></i>
            التواقيع

        </div>

        <div class="section-body">

            <div class="row text-center g-4">

                {{-- توقيع الموظف --}}
                <div class="col-md-6">

                    <h6 class="fw-bold mb-3">
                        توقيع الموظف
                    </h6>

                    @if($deviceReturnForm->employee_signature)

                        <img
                            src="{{ Storage::url($deviceReturnForm->employee_signature) }}"
                            class="signature-img"
                            alt="توقيع الموظف">

                    @else

                        <span class="badge bg-danger">

                            <i class="fas fa-times-circle me-1"></i>
                            غير موقع

                        </span>

                    @endif

                </div>


                {{-- توقيع المستلم --}}
                <div class="col-md-6">

                    <h6 class="fw-bold mb-3">
                        توقيع المستلم
                    </h6>

                    @if($deviceReturnForm->received_by_signature)

                        <img
                            src="{{ Storage::url($deviceReturnForm->received_by_signature) }}"
                            class="signature-img"
                            alt="توقيع المستلم">

                    @else

                        <span class="badge bg-danger">

                            <i class="fas fa-times-circle me-1"></i>
                            غير موقع

                        </span>

                    @endif

                </div>

            </div>

            <div class="d-flex gap-2">

    <a href="{{ route('device_return_forms.pdf', $deviceReturnForm) }}"
       target="_blank"
       class="btn btn-success btn-sm">

        <i class="fas fa-file-pdf me-1"></i>
        PDF

    </a>

</div>


        </div>

    </div>


    {{-- =========================
         الملاحظات
    ========================== --}}
    @if($deviceReturnForm->notes)

        <div class="section-card">

            <div class="section-header">

                <i class="fas fa-sticky-note me-2"></i>
                الملاحظات

            </div>

            <div class="section-body">

                <div class="notes-box">

                    {{ $deviceReturnForm->notes }}

                </div>

            </div>

        </div>

    @endif

</div>

@endsection

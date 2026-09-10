@extends('layouts.main_layout')

@section('content')

<style>

.return-page {
    direction: rtl;
}

.page-header-card {
    border: 0;
    border-radius: 16px;
    overflow: hidden;
    background: linear-gradient(
        135deg,
        #dc3545,
        #842029
    );
    color: #fff;
}

.page-header-icon {
    width: 55px;
    height: 55px;
    border-radius: 15px;
    background: rgba(255,255,255,.18);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.form-section {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 16px;
    margin-bottom: 20px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,.04);
}

.form-section-header {
    background: #f8fafc;
    padding: 14px 18px;
    border-bottom: 1px solid #e9ecef;
    color: #dc3545;
    font-weight: 700;
}

.form-section-body {
    padding: 20px;
}

.form-label {
    font-weight: 600;
    color: #344054;
}

.form-control,
.form-select {
    min-height: 42px;
    border-radius: 10px;
}

.required-star {
    color: #dc3545;
}

.beneficiary-box {
    border: 1px dashed #ced4da;
    border-radius: 14px;
    padding: 16px;
    margin-top: 15px;
    background: #fcfcfd;
}

.helper-text {
    font-size: 12px;
    color: #6c757d;
    margin-top: 5px;
}

.actions-bar {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 16px;
    padding: 18px;
}

.loading-text {
    display: none;
    font-size: 12px;
    color: #dc3545;
    margin-top: 5px;
}

.custody-search-wrap {
    position: relative;
}

.custody-search-results {
    position: absolute;
    z-index: 999;
    top: 100%;
    right: 0;
    left: 0;
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
    max-height: 260px;
    overflow-y: auto;
    display: none;
}

.custody-search-item {
    padding: 10px 14px;
    cursor: pointer;
    border-bottom: 1px solid #f1f1f1;
    font-size: 14px;
}

.custody-search-item:hover {
    background: #f8fafc;
}

.custody-linked-badge {
    display: none;
    align-items: center;
    gap: 8px;
    background: #d1e7dd;
    color: #0f5132;
    border-radius: 10px;
    padding: 8px 14px;
    font-size: 13px;
    margin-top: 10px;
}

.device-item-card {
    border: 1px solid #e9ecef;
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 15px;
    background: #fcfcfd;
    position: relative;
}

.device-item-remove {
    position: absolute;
    top: 10px;
    left: 10px;
}

.epad-signature-area {
    border: 2px dashed #ced4da;
    border-radius: 14px;
    padding: 20px;
    background: #f8fafc;
}

.signature-preview {
    width: 100%;
    height: 220px;
    border: 1px solid #ced4da;
    border-radius: 10px;
    background: #fff;
    display: block;
}

.signature-status {
    margin-top: 10px;
    font-size: 13px;
}

.signature-status.success {
    color: #198754;
}

.signature-status.error {
    color: #dc3545;
}

.signature-status.info {
    color: #0d6efd;
}

.current-receiver-box {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f8fafc;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 12px 16px;
    margin-bottom: 15px;
    font-size: 14px;
    color: #344054;
}

</style>


<div class="container return-page">

    {{-- HEADER --}}

    <div class="card page-header-card shadow-sm mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="page-header-icon">
                    <i class="fas fa-rotate-left"></i>
                </div>

                <div>

                    <h4 class="mb-1">
                        إضافة استمارة إرجاع عهدة
                    </h4>

                    <div class="small opacity-75">
                        تسجيل إرجاع جهاز أو أجهزة من موظف
                    </div>

                </div>

            </div>


            <a href="{{ route('device_return_forms.index') }}"
               class="btn btn-light">

                <i class="fas fa-arrow-right me-1"></i>

                رجوع للقائمة

            </a>

        </div>

    </div>


    {{-- SUCCESS --}}

    @if(session('success'))

        <div class="alert alert-success shadow-sm">

            <i class="fas fa-check-circle"></i>

            {{ session('success') }}

        </div>

    @endif


    {{-- ERROR --}}

    @if(session('error'))

        <div class="alert alert-danger shadow-sm">

            <i class="fas fa-exclamation-circle"></i>

            {{ session('error') }}

        </div>

    @endif


    {{-- VALIDATION ERRORS --}}

    @if($errors->any())

        <div class="alert alert-danger shadow-sm">

            <strong>
                يوجد أخطاء في البيانات المدخلة:
            </strong>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('device_return_forms.store') }}"
        method="POST"
        autocomplete="off"
        id="return-form">

        @csrf


        <input
            type="hidden"
            name="custody_form_id"
            id="custody_form_id"
            value="{{ old('custody_form_id') }}">


        {{-- ================================================= --}}
        {{-- البحث عن عهدة --}}
        {{-- ================================================= --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-link"></i>

                ربط بعهدة قائمة

            </div>


            <div class="form-section-body">

                <label class="form-label">

                    ابحث باسم الموظف أو الرقم الوظيفي أو الرقم المدني أو الرقم التسلسلي

                </label>


                <div class="custody-search-wrap">

                    <input
                        type="text"
                        id="custody_search_input"
                        class="form-control"
                        placeholder="اكتب للبحث عن العهدة...">


                    <div
                        id="custody_search_results"
                        class="custody-search-results">
                    </div>

                </div>


                <div class="helper-text">

                    عند اختيار عهدة سيتم تعبئة بيانات الموظف والجهاز تلقائياً.

                </div>


                <div
                    id="custody_linked_badge"
                    class="custody-linked-badge">

                    <i class="fas fa-check-circle"></i>

                    <span id="custody_linked_text"></span>

                    <button
                        type="button"
                        id="custody_unlink_btn"
                        class="btn btn-sm btn-outline-danger">

                        إلغاء الربط

                    </button>

                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- بيانات الموظف --}}
        {{-- ================================================= --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-user-circle"></i>

                بيانات الموظف

            </div>


            <div class="form-section-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            اسم الموظف
                            <span class="required-star">*</span>

                        </label>

                        <input
                            type="text"
                            name="employee_name"
                            id="employee_name"
                            value="{{ old('employee_name') }}"
                            class="form-control">

                    </div>


                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            الرقم الوظيفي
                        </label>

                        <input
                            type="text"
                            name="job_number"
                            id="job_number"
                            value="{{ old('job_number') }}"
                            class="form-control">

                    </div>


                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            الرقم المدني
                        </label>

                        <input
                            type="text"
                            name="civil_number"
                            id="civil_number"
                            value="{{ old('civil_number') }}"
                            class="form-control">

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            المسمى الوظيفي
                        </label>

                        <input
                            type="text"
                            name="job_title"
                            id="job_title"
                            value="{{ old('job_title') }}"
                            class="form-control">

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            سبب الإرجاع

                            <span class="required-star">*</span>

                        </label>


                        <select
                            name="return_reason"
                            id="return_reason"
                            class="form-select">

                            <option value="">
                                -- اختر السبب --
                            </option>

                            <option
                                value="resignation"
                                {{ old('return_reason') == 'resignation' ? 'selected' : '' }}>

                                استقالة

                            </option>

                            <option
                                value="end_of_service"
                                {{ old('return_reason') == 'end_of_service' ? 'selected' : '' }}>

                                انتهاء خدمة

                            </option>

                            <option
                                value="transfer"
                                {{ old('return_reason') == 'transfer' ? 'selected' : '' }}>

                                نقل

                            </option>

                            <option
                                value="study_or_long_leave"
                                {{ old('return_reason') == 'study_or_long_leave' ? 'selected' : '' }}>

                                إجازة دراسية / طويلة

                            </option>

                            <option
                                value="other"
                                {{ old('return_reason') == 'other' ? 'selected' : '' }}>

                                أخرى

                            </option>

                        </select>

                    </div>


                    <div
                        class="col-md-4 mb-3"
                        id="return_reason_other_box">

                        <label class="form-label">
                            توضيح السبب
                        </label>

                        <input
                            type="text"
                            name="return_reason_other"
                            value="{{ old('return_reason_other') }}"
                            class="form-control">

                    </div>

                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- الجهة المستلمة --}}
        {{-- ================================================= --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-building"></i>

                الجهة المستلمة

            </div>


            <div class="form-section-body">

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            نوع الجهة

                            <span class="required-star">*</span>

                        </label>


                        <select
                            name="receiving_entity_type"
                            id="receiving_entity_type"
                            class="form-select">

                            <option value="">
                                -- اختر --
                            </option>

                            <option
                                value="department"
                                {{ old('receiving_entity_type') == 'department' ? 'selected' : '' }}>

                                قسم الدعم الفني / تقنية المعلومات

                            </option>

                            <option
                                value="school"
                                {{ old('receiving_entity_type') == 'school' ? 'selected' : '' }}>

                                مدرسة

                            </option>

                        </select>

                    </div>

                </div>


                {{-- المدرسة --}}

                <div
                    id="school_fields"
                    class="beneficiary-box">

                    <h6 class="text-danger mb-3">

                        <i class="fas fa-school"></i>

                        بيانات المدرسة

                    </h6>


                    <div class="col-md-7 mb-3">

                        <label class="form-label">

                            المدرسة

                            <span class="required-star">*</span>

                        </label>


                        <select
                            name="school_id"
                            id="school_id"
                            class="form-select">

                            <option value="">
                                -- اختر المدرسة --
                            </option>

                            @foreach($schools as $school)

                                <option
                                    value="{{ $school->id }}"
                                    {{ old('school_id') == $school->id ? 'selected' : '' }}>

                                    {{ $school->applicant_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>


                {{-- الدائرة والقسم --}}

                <div
                    id="department_fields"
                    class="beneficiary-box">

                    <h6 class="text-danger mb-3">

                        <i class="fas fa-building"></i>

                        بيانات الدائرة / القسم

                    </h6>


                    <div class="row">

                        {{-- الدائرة --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                الدائرة

                                <span class="required-star">*</span>

                            </label>


                            <select
                                name="department_id"
                                id="department_id"
                                class="form-select">

                                <option value="">
                                    -- اختر الدائرة --
                                </option>


                                @foreach($departments as $department)

                                    <option
                                        value="{{ $department->id }}"
                                        {{ old('department_id') == $department->id ? 'selected' : '' }}>

                                        {{ $department->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- القسم --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                القسم

                            </label>


                            <select
                                name="section_id"
                                id="section_id"
                                class="form-select"
                                disabled>

                                <option value="">
                                    -- اختر الدائرة أولاً --
                                </option>

                            </select>


                            <div
                                id="sections_loading"
                                class="loading-text">

                                جاري تحميل الأقسام...

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- الأجهزة --}}
        {{-- ================================================= --}}

        <div class="form-section">

            <div
                class="form-section-header d-flex justify-content-between align-items-center">

                <span>

                    <i class="fas fa-laptop"></i>

                    الأجهزة المُرجعة

                </span>


                <button
                    type="button"
                    id="add-item-btn"
                    class="btn btn-sm btn-outline-danger">

                    <i class="fas fa-plus"></i>

                    إضافة جهاز

                </button>

            </div>


            <div class="form-section-body">

                <div id="items-wrapper"></div>


                <div class="helper-text">

                    اختر نوع الجهاز ثم الشركة المصنعة ثم الموديل.

                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- توقيع الموظف --}}
        {{-- ================================================= --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-signature"></i>

                إقرار وتوقيع الموظف

            </div>


            <div class="form-section-body">

                <div class="form-check mb-3">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="employee_acknowledged_files_transferred"
                        id="employee_acknowledged_files_transferred"
                        value="1"
                        {{ old('employee_acknowledged_files_transferred') ? 'checked' : '' }}>


                    <label
                        class="form-check-label"
                        for="employee_acknowledged_files_transferred">

                        أقر أنا الموظف المذكور أعلاه بأنني قمت بنقل كافة ملفاتي من الجهاز.

                        <span class="required-star">*</span>

                    </label>

                </div>


                <div class="epad-signature-area">

                    <button
                        type="button"
                        id="epad-sign-employee"
                        class="btn btn-danger">

                        <i class="fas fa-pen"></i>

                        توقيع الموظف

                    </button>


                    <button
                        type="button"
                        id="clear-signature-employee"
                        class="btn btn-outline-secondary ms-2">

                        <i class="fas fa-eraser"></i>

                        مسح

                    </button>


                    <div
                        id="signature-status-employee"
                        class="signature-status info">

                        جاهز للتوقيع.

                    </div>


                    <div class="mt-3">

                        <canvas
                            id="signature-pad-employee"
                            class="signature-preview">
                        </canvas>

                    </div>


                    <input
                        type="hidden"
                        name="employee_signature"
                        id="employee_signature"
                        value="{{ old('employee_signature') }}">

                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- المستلم (المستخدم الحالي) --}}
        {{-- ================================================= --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-signature"></i>

                بيانات مستلم الجهاز

            </div>


            <div class="form-section-body">

                {{-- عرض اسم المستخدم الحالي فقط، بدون إدخال يدوي --}}

                <div class="current-receiver-box">

                    <i class="fas fa-user-check text-danger"></i>

                    <span>

                        سيتم تسجيل
                        <strong>{{ auth()->user()->name }}</strong>
                        كمستلم لهذا الجهاز تلقائياً.

                    </span>

                </div>


                <div class="epad-signature-area">

                    <button
                        type="button"
                        id="epad-sign-receiver"
                        class="btn btn-danger">

                        <i class="fas fa-pen"></i>

                        توقيع المستلم

                    </button>


                    <button
                        type="button"
                        id="clear-signature-receiver"
                        class="btn btn-outline-secondary ms-2">

                        <i class="fas fa-eraser"></i>

                        مسح

                    </button>


                    <div
                        id="signature-status-receiver"
                        class="signature-status info">

                        جاهز للتوقيع.

                    </div>


                    <div class="mt-3">

                        <canvas
                            id="signature-pad-receiver"
                            class="signature-preview">
                        </canvas>

                    </div>


                    <input
                        type="hidden"
                        name="received_by_signature"
                        id="received_by_signature"
                        value="{{ old('received_by_signature') }}">

                </div>


                <div class="row mt-3">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            تاريخ الاستمارة

                            <span class="required-star">*</span>

                        </label>

                        <input
                            type="date"
                            name="form_date"
                            value="{{ old('form_date', now()->format('Y-m-d')) }}"
                            class="form-control">

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            رقم المراسلة
                        </label>

                        <input
                            type="text"
                            name="correspondence_no"
                            value="{{ old('correspondence_no') }}"
                            class="form-control">

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        ملاحظات
                    </label>

                    <textarea
                        name="notes"
                        rows="3"
                        class="form-control">{{ old('notes') }}</textarea>

                </div>

            </div>

        </div>


        {{-- ACTIONS --}}

        <div
            class="actions-bar mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div class="text-muted small">

                <i class="fas fa-info-circle"></i>

                سيتم تسجيل المستخدم الحالي كمستلم للجهاز.

            </div>


            <div class="d-flex gap-2">

                <a href="{{ route('device_return_forms.index') }}"
                   class="btn btn-outline-secondary">

                    <i class="fas fa-arrow-right"></i>

                    رجوع

                </a>


                <button
                    type="reset"
                    class="btn btn-outline-warning">

                    <i class="fas fa-rotate-left"></i>

                    تفريغ

                </button>


                <button
                    type="submit"
                    class="btn btn-danger px-5">

                    <i class="fas fa-save"></i>

                    حفظ إرجاع العهدة

                </button>

            </div>

        </div>

    </form>

</div>


{{-- ================================================= --}}
{{-- TEMPLATE للجهاز --}}
{{-- ================================================= --}}

<template id="item-template">

    <div
        class="device-item-card"
        data-item>

        <button
            type="button"
            class="btn btn-sm btn-outline-danger device-item-remove"
            data-remove-item>

            <i class="fas fa-trash"></i>

        </button>


        <div class="row">

            {{-- نوع الجهاز --}}

            <div class="col-md-3 mb-3">

                <label class="form-label">

                    نوع الجهاز

                    <span class="required-star">*</span>

                </label>


                <select
                    name="items[__INDEX__][device_type_id]"
                    class="form-select"
                    data-device-type>

                    <option value="">
                        -- اختر نوع الجهاز --
                    </option>


                    @foreach($deviceTypes as $deviceType)

                        <option value="{{ $deviceType->id }}">

                            {{ $deviceType->name }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- نوع آخر --}}

            <div
                class="col-md-3 mb-3"
                data-other-label-box
                style="display:none;">

                <label class="form-label">
                    تحديد نوع الجهاز
                </label>

                <input
                    type="text"
                    name="items[__INDEX__][device_type_other_label]"
                    class="form-control"
                    placeholder="مثال: كاميرا">

            </div>


            {{-- الشركة --}}

            <div class="col-md-3 mb-3">

                <label class="form-label">

                    الشركة المصنعة

                </label>


                <select
                    name="items[__INDEX__][device_brand_id]"
                    class="form-select"
                    data-brand-select
                    disabled>

                    <option value="">
                        -- اختر نوع الجهاز أولاً --
                    </option>

                </select>

            </div>


            {{-- الموديل --}}

            <div class="col-md-3 mb-3">

                <label class="form-label">

                    موديل الجهاز

                </label>


                <select
                    name="items[__INDEX__][device_model_id]"
                    class="form-select"
                    data-model-select
                    disabled>

                    <option value="">
                        -- اختر الشركة أولاً --
                    </option>

                </select>

            </div>


            {{-- الرقم التسلسلي --}}

            <div class="col-md-3 mb-3">

                <label class="form-label">
                    الرقم التسلسلي
                </label>

                <input
                    type="text"
                    name="items[__INDEX__][serial_number]"
                    class="form-control"
                    data-serial>

            </div>


            {{-- رمز الأصل --}}

            <div class="col-md-3 mb-3">

                <label class="form-label">
                    رمز الجهاز في نظام الأصول
                </label>

                <input
                    type="text"
                    name="items[__INDEX__][asset_code]"
                    class="form-control"
                    data-asset-code>

            </div>


            {{-- رقم الموقع --}}

            <div class="col-md-3 mb-3">

                <label class="form-label">
                    رقم موقع الجهاز
                </label>

                <input
                    type="text"
                    name="items[__INDEX__][device_location_number]"
                    class="form-control"
                    data-location>

            </div>


            {{-- ملاحظات --}}

            <div class="col-md-3 mb-3">

                <label class="form-label">
                    ملاحظات
                </label>

                <input
                    type="text"
                    name="items[__INDEX__][notes]"
                    class="form-control">

            </div>

        </div>

    </div>

</template>

@endsection


@push('scripts')

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


    /*
    |--------------------------------------------------------------------------
    | Active Signature Tracking
    |--------------------------------------------------------------------------
    |
    | متغير مشترك يحدد أي توقيع (موظف / مستلم) هو النشط حالياً.
    | نستخدمه بدل الاعتماد على data-attribute مخصص على عنصر SDK،
    | لأن إضافة ePadLink لا تحافظ عليه دائماً مع كل استجابة، مما كان
    | يمنع التوقيع من الالتصاق عند الضغط على OK.
    |
    |--------------------------------------------------------------------------
    */

    let activeSignatureTargetId = null;


    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    */

    const brandsUrl =
        "{{ url('/device-types') }}";


    const modelsUrl =
        "{{ url('/device-brands') }}";


    const custodySearchUrl =
        "{{ route('device_return_forms.search_active_custody') }}";


    const sectionsUrl =
        "{{ url('/device-return-forms/departments') }}";


    const oldSectionId =
        @json(old('section_id'));


    /*
    |--------------------------------------------------------------------------
    | Receiving Entity
    |--------------------------------------------------------------------------
    */

    const receivingType =
        document.getElementById(
            'receiving_entity_type'
        );


    const schoolFields =
        document.getElementById(
            'school_fields'
        );


    const departmentFields =
        document.getElementById(
            'department_fields'
        );


    function toggleReceivingEntity()
    {

        if (!receivingType) {
            return;
        }


        if (schoolFields) {

            schoolFields.style.display =
                receivingType.value === 'school'
                    ? 'block'
                    : 'none';

        }


        if (departmentFields) {

            departmentFields.style.display =
                receivingType.value === 'department'
                    ? 'block'
                    : 'none';

        }

    }


    if (receivingType) {

        receivingType.addEventListener(
            'change',
            toggleReceivingEntity
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Departments / Sections
    |--------------------------------------------------------------------------
    */

    const departmentSelect =
        document.getElementById(
            'department_id'
        );


    const sectionSelect =
        document.getElementById(
            'section_id'
        );


    const sectionsLoading =
        document.getElementById(
            'sections_loading'
        );


    function resetSections(
        message = '-- اختر الدائرة أولاً --'
    ) {

        if (!sectionSelect) {
            return;
        }


        sectionSelect.innerHTML = `
            <option value="">
                ${message}
            </option>
        `;


        sectionSelect.disabled = true;

    }


    async function loadSections(
        departmentId,
        selectedSectionId = null
    ) {

        if (!sectionSelect) {
            return;
        }


        if (!departmentId) {

            resetSections();

            return;

        }


        sectionSelect.disabled = true;


        sectionSelect.innerHTML = `
            <option value="">
                -- جاري تحميل الأقسام... --
            </option>
        `;


        if (sectionsLoading) {

            sectionsLoading.style.display =
                'block';

        }


        try {

            const url =
                `${sectionsUrl}/${departmentId}/sections`;


            const response =
                await fetch(
                    url,
                    {
                        method: 'GET',

                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        }
                    }
                );


            if (!response.ok) {

                throw new Error(
                    `HTTP ${response.status}`
                );

            }


            const sections =
                await response.json();


            sectionSelect.innerHTML = `
                <option value="">
                    -- اختر القسم --
                </option>
            `;


            if (
                !Array.isArray(sections)
                ||
                sections.length === 0
            ) {

                sectionSelect.innerHTML = `
                    <option value="">
                        -- لا توجد أقسام لهذه الدائرة --
                    </option>
                `;

                sectionSelect.disabled = true;

                return;

            }


            sections.forEach(
                function (section) {

                    const option =
                        document.createElement(
                            'option'
                        );


                    option.value =
                        section.id;


                    option.textContent =
                        section.name;


                    if (
                        selectedSectionId !== null
                        &&
                        String(
                            selectedSectionId
                        )
                        ===
                        String(
                            section.id
                        )
                    ) {

                        option.selected = true;

                    }


                    sectionSelect.appendChild(
                        option
                    );

                }
            );


            sectionSelect.disabled =
                false;


        }
        catch (error) {

            console.error(
                'Sections error:',
                error
            );


            sectionSelect.innerHTML = `
                <option value="">
                    -- تعذر تحميل الأقسام --
                </option>
            `;


            sectionSelect.disabled =
                true;

        }
        finally {

            if (sectionsLoading) {

                sectionsLoading.style.display =
                    'none';

            }

        }

    }


    if (departmentSelect) {

        departmentSelect.addEventListener(
            'change',
            function () {

                loadSections(
                    this.value
                );

            }
        );


        if (departmentSelect.value) {

            loadSections(
                departmentSelect.value,
                oldSectionId
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Return Reason
    |--------------------------------------------------------------------------
    */

    const returnReason =
        document.getElementById(
            'return_reason'
        );


    const returnReasonOtherBox =
        document.getElementById(
            'return_reason_other_box'
        );


    function toggleReturnReasonOther()
    {

        if (!returnReason) {
            return;
        }


        if (returnReasonOtherBox) {

            returnReasonOtherBox.style.display =
                returnReason.value === 'other'
                    ? 'block'
                    : 'none';

        }

    }


    if (returnReason) {

        returnReason.addEventListener(
            'change',
            toggleReturnReasonOther
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Custody Search
    |--------------------------------------------------------------------------
    */

    const custodySearchInput =
        document.getElementById(
            'custody_search_input'
        );


    const custodySearchResults =
        document.getElementById(
            'custody_search_results'
        );


    const custodyFormIdInput =
        document.getElementById(
            'custody_form_id'
        );


    const custodyLinkedBadge =
        document.getElementById(
            'custody_linked_badge'
        );


    const custodyLinkedText =
        document.getElementById(
            'custody_linked_text'
        );


    const custodyUnlinkBtn =
        document.getElementById(
            'custody_unlink_btn'
        );


    let custodySearchTimeout =
        null;


    function renderCustodyResults(
        items
    ) {

        custodySearchResults.innerHTML =
            '';


        if (
            !Array.isArray(items)
            ||
            items.length === 0
        ) {

            custodySearchResults.style.display =
                'none';

            return;

        }


        items.forEach(
            function (record) {

                const row =
                    document.createElement(
                        'div'
                    );


                row.className =
                    'custody-search-item';


                row.innerHTML = `
                    <strong>
                        ${record.employee_name ?? ''}
                    </strong>

                    <br>

                    <small>
                        الرقم الوظيفي:
                        ${record.job_number ?? '—'}
                        |
                        التسلسلي:
                        ${record.serial_number ?? '—'}
                    </small>
                `;


                row.addEventListener(
                    'click',
                    function () {

                        applyCustodyRecord(
                            record
                        );


                        custodySearchResults
                            .style
                            .display = 'none';


                        custodySearchInput.value =
                            '';

                    }
                );


                custodySearchResults.appendChild(
                    row
                );

            }
        );


        custodySearchResults.style.display =
            'block';

    }


    async function searchCustody(
        query
    ) {

        if (!query) {

            custodySearchResults.style.display =
                'none';

            return;

        }


        try {

            const response =
                await fetch(
                    custodySearchUrl
                    +
                    '?q='
                    +
                    encodeURIComponent(query),
                    {
                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        }
                    }
                );


            if (!response.ok) {

                throw new Error(
                    `HTTP ${response.status}`
                );

            }


            const data =
                await response.json();


            renderCustodyResults(
                data
            );


        }
        catch (error) {

            console.error(
                'Custody search error:',
                error
            );

        }

    }


    if (custodySearchInput) {

        custodySearchInput.addEventListener(
            'input',
            function () {

                clearTimeout(
                    custodySearchTimeout
                );


                const value =
                    this.value.trim();


                custodySearchTimeout =
                    setTimeout(
                        function () {

                            searchCustody(
                                value
                            );

                        },
                        300
                    );

            }
        );


        document.addEventListener(
            'click',
            function (event) {

                if (
                    !custodySearchInput
                        .contains(event.target)
                    &&
                    !custodySearchResults
                        .contains(event.target)
                ) {

                    custodySearchResults
                        .style
                        .display = 'none';

                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Device Items
    |--------------------------------------------------------------------------
    */

    const itemsWrapper =
        document.getElementById(
            'items-wrapper'
        );


    const addItemBtn =
        document.getElementById(
            'add-item-btn'
        );


    const itemTemplate =
        document.getElementById(
            'item-template'
        );


    let itemIndex = 0;


    async function loadItemBrands(
        deviceTypeId,
        brandSelect
    ) {

        brandSelect.innerHTML = `
            <option value="">
                -- جاري تحميل الشركات... --
            </option>
        `;


        brandSelect.disabled =
            true;


        if (!deviceTypeId) {

            brandSelect.innerHTML = `
                <option value="">
                    -- اختر نوع الجهاز أولاً --
                </option>
            `;

            return;

        }


        try {

            const response =
                await fetch(
                    `${brandsUrl}/${deviceTypeId}/brands`,
                    {
                        method: 'GET',

                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        }
                    }
                );


            if (!response.ok) {

                throw new Error(
                    `HTTP ${response.status}`
                );

            }


            const brands =
                await response.json();


            brandSelect.innerHTML = `
                <option value="">
                    -- اختر الشركة المصنعة --
                </option>
            `;


            if (
                !Array.isArray(brands)
                ||
                brands.length === 0
            ) {

                brandSelect.innerHTML = `
                    <option value="">
                        -- لا توجد شركات لهذا النوع --
                    </option>
                `;

                brandSelect.disabled =
                    true;

                return;

            }


            brands.forEach(
                function (brand) {

                    const option =
                        document.createElement(
                            'option'
                        );


                    option.value =
                        brand.id;


                    option.textContent =
                        brand.name;


                    brandSelect.appendChild(
                        option
                    );

                }
            );


            brandSelect.disabled =
                false;


        }
        catch (error) {

            console.error(
                'Brands error:',
                error
            );


            brandSelect.innerHTML = `
                <option value="">
                    -- تعذر تحميل الشركات --
                </option>
            `;

        }

    }


    async function loadItemModels(
        brandId,
        modelSelect
    ) {

        modelSelect.innerHTML = `
            <option value="">
                -- جاري تحميل الموديلات... --
            </option>
        `;


        modelSelect.disabled =
            true;


        if (!brandId) {

            modelSelect.innerHTML = `
                <option value="">
                    -- اختر الشركة أولاً --
                </option>
            `;

            return;

        }


        try {

            const response =
                await fetch(
                    `${modelsUrl}/${brandId}/models`,
                    {
                        method: 'GET',

                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        }
                    }
                );


            if (!response.ok) {

                throw new Error(
                    `HTTP ${response.status}`
                );

            }


            const models =
                await response.json();


            modelSelect.innerHTML = `
                <option value="">
                    -- اختر الموديل --
                </option>
            `;


            if (
                !Array.isArray(models)
                ||
                models.length === 0
            ) {

                modelSelect.innerHTML = `
                    <option value="">
                        -- لا توجد موديلات --
                    </option>
                `;

                modelSelect.disabled =
                    true;

                return;

            }


            models.forEach(
                function (model) {

                    const option =
                        document.createElement(
                            'option'
                        );


                    option.value =
                        model.id;


                    option.textContent =
                        model.name;


                    modelSelect.appendChild(
                        option
                    );

                }
            );


            modelSelect.disabled =
                false;


        }
        catch (error) {

            console.error(
                'Models error:',
                error
            );


            modelSelect.innerHTML = `
                <option value="">
                    -- تعذر تحميل الموديلات --
                </option>
            `;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Add Item
    |--------------------------------------------------------------------------
    */

    function addItemRow(
        custodyRecord = null
    ) {

        const fragment =
            itemTemplate.content.cloneNode(
                true
            );


        const card =
            fragment.querySelector(
                '[data-item]'
            );


        const html =
            card.outerHTML.replaceAll(
                '__INDEX__',
                itemIndex
            );


        const wrapper =
            document.createElement(
                'div'
            );


        wrapper.innerHTML =
            html;


        const newCard =
            wrapper.firstElementChild;


        itemsWrapper.appendChild(
            newCard
        );


        const deviceTypeSelect =
            newCard.querySelector(
                '[data-device-type]'
            );


        const otherLabelBox =
            newCard.querySelector(
                '[data-other-label-box]'
            );


        const brandSelect =
            newCard.querySelector(
                '[data-brand-select]'
            );


        const modelSelect =
            newCard.querySelector(
                '[data-model-select]'
            );


        const removeBtn =
            newCard.querySelector(
                '[data-remove-item]'
            );


        const serialInput =
            newCard.querySelector(
                '[data-serial]'
            );


        const assetInput =
            newCard.querySelector(
                '[data-asset-code]'
            );


        const locationInput =
            newCard.querySelector(
                '[data-location]'
            );


        /*
        |--------------------------------------------------------------------------
        | Device Type Change
        |--------------------------------------------------------------------------
        */

        deviceTypeSelect.addEventListener(
            'change',
            function () {

                const typeId =
                    this.value;


                if (otherLabelBox) {

                    otherLabelBox.style.display =
                        'none';

                }


                if (!typeId) {

                    brandSelect.innerHTML = `
                        <option value="">
                            -- اختر نوع الجهاز أولاً --
                        </option>
                    `;

                    brandSelect.disabled =
                        true;


                    modelSelect.innerHTML = `
                        <option value="">
                            -- اختر الشركة أولاً --
                        </option>
                    `;

                    modelSelect.disabled =
                        true;


                    return;

                }


                loadItemBrands(
                    typeId,
                    brandSelect
                );


                modelSelect.innerHTML = `
                    <option value="">
                        -- اختر الشركة أولاً --
                    </option>
                `;

                modelSelect.disabled =
                    true;

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Brand Change
        |--------------------------------------------------------------------------
        */

        brandSelect.addEventListener(
            'change',
            function () {

                loadItemModels(
                    this.value,
                    modelSelect
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Remove
        |--------------------------------------------------------------------------
        */

        removeBtn.addEventListener(
            'click',
            function () {

                if (
                    itemsWrapper.children.length
                    > 1
                ) {

                    newCard.remove();

                }
                else {

                    alert(
                        'يجب أن يبقى جهاز واحد على الأقل.'
                    );

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | تعبئة الجهاز من العهدة
        |--------------------------------------------------------------------------
        */

        if (custodyRecord) {

            serialInput.value =
                custodyRecord.serial_number
                ?? '';

            assetInput.value =
                custodyRecord.asset_code
                ?? '';

            locationInput.value =
                custodyRecord.device_location_number
                ?? '';


            if (
                custodyRecord.device_type_id
            ) {

                deviceTypeSelect.value =
                    custodyRecord.device_type_id;


                loadItemBrands(
                    custodyRecord.device_type_id,
                    brandSelect
                ).then(
                    function () {

                        if (
                            custodyRecord.device_brand_id
                        ) {

                            brandSelect.value =
                                custodyRecord.device_brand_id;


                            loadItemModels(
                                custodyRecord.device_brand_id,
                                modelSelect
                            ).then(
                                function () {

                                    if (
                                        custodyRecord.device_model_id
                                    ) {

                                        modelSelect.value =
                                            custodyRecord.device_model_id;

                                    }

                                }
                            );

                        }

                    }
                );

            }

        }


        itemIndex++;


        return newCard;

    }


    /*
    |--------------------------------------------------------------------------
    | Add Item Button
    |--------------------------------------------------------------------------
    */

    if (addItemBtn) {

        addItemBtn.addEventListener(
            'click',
            function () {

                addItemRow();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Apply Custody Record
    |--------------------------------------------------------------------------
    */

    function applyCustodyRecord(
        record
    ) {

        custodyFormIdInput.value =
            record.id;


        document.getElementById(
            'employee_name'
        ).value =
            record.employee_name
            ?? '';


        document.getElementById(
            'job_number'
        ).value =
            record.job_number
            ?? '';


        document.getElementById(
            'civil_number'
        ).value =
            record.civil_number
            ?? '';


        document.getElementById(
            'job_title'
        ).value =
            record.job_title
            ?? '';


        /*
        |--------------------------------------------------------------------------
        | الدائرة
        |--------------------------------------------------------------------------
        */

        if (
            record.department_id
        ) {

            receivingType.value =
                'department';


            toggleReceivingEntity();


            departmentSelect.value =
                record.department_id;


            loadSections(
                record.department_id,
                record.section_id
            );

        }


        /*
        |--------------------------------------------------------------------------
        | الجهاز
        |--------------------------------------------------------------------------
        */

        itemsWrapper.innerHTML =
            '';


        itemIndex = 0;


        addItemRow(
            record
        );


        /*
        |--------------------------------------------------------------------------
        | Badge
        |--------------------------------------------------------------------------
        */

        custodyLinkedText.textContent =
            'تم الربط بالعهدة رقم #'
            +
            record.id
            +
            ' الخاصة بـ '
            +
            (
                record.employee_name
                ?? ''
            );


        custodyLinkedBadge.style.display =
            'flex';

    }


    /*
    |--------------------------------------------------------------------------
    | Unlink Custody
    |--------------------------------------------------------------------------
    */

    if (custodyUnlinkBtn) {

        custodyUnlinkBtn.addEventListener(
            'click',
            function () {

                custodyFormIdInput.value =
                    '';


                custodyLinkedBadge.style.display =
                    'none';

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | ePad Signature
    |--------------------------------------------------------------------------
    */

    function setupSignaturePad(
        config
    ) {

        const canvas =
            document.getElementById(
                config.canvasId
            );


        const hiddenInput =
            document.getElementById(
                config.hiddenInputId
            );


        const signButton =
            document.getElementById(
                config.signButtonId
            );


        const clearButton =
            document.getElementById(
                config.clearButtonId
            );


        const statusEl =
            document.getElementById(
                config.statusId
            );


        function showStatus(
            message,
            type = 'info'
        ) {

            if (!statusEl) {
                return;
            }


            statusEl.textContent =
                message;


            statusEl.className =
                'signature-status '
                +
                type;

        }


        function prepareCanvas()
        {

            if (!canvas) {
                return;
            }


            const rect =
                canvas.getBoundingClientRect();


            const ratio =
                window.devicePixelRatio
                || 1;


            const width =
                Math.max(
                    300,
                    Math.floor(
                        rect.width
                    )
                );


            const height =
                220;


            canvas.width =
                Math.floor(
                    width * ratio
                );


            canvas.height =
                Math.floor(
                    height * ratio
                );


            canvas.style.width =
                width + 'px';


            canvas.style.height =
                height + 'px';


            const ctx =
                canvas.getContext(
                    '2d'
                );


            ctx.setTransform(
                ratio,
                0,
                0,
                ratio,
                0,
                0
            );


            ctx.fillStyle =
                '#ffffff';


            ctx.fillRect(
                0,
                0,
                width,
                height
            );

        }


        function clearCanvas()
        {

            if (!canvas) {
                return;
            }


            const ratio =
                window.devicePixelRatio
                || 1;


            const width =
                canvas.width / ratio;


            const height =
                canvas.height / ratio;


            const ctx =
                canvas.getContext(
                    '2d'
                );


            ctx.setTransform(
                ratio,
                0,
                0,
                ratio,
                0,
                0
            );


            ctx.fillStyle =
                '#ffffff';


            ctx.clearRect(
                0,
                0,
                width,
                height
            );


            ctx.fillRect(
                0,
                0,
                width,
                height
            );

        }


        function displaySignature(
            base64Image
        ) {

            if (
                !canvas
                ||
                !base64Image
            ) {

                return;

            }


            const image =
                new Image();


            image.onload =
                function () {

                    const ctx =
                        canvas.getContext(
                            '2d'
                        );


                    const ratio =
                        window.devicePixelRatio
                        || 1;


                    const displayWidth =
                        canvas.width
                        / ratio;


                    const displayHeight =
                        canvas.height
                        / ratio;


                    ctx.setTransform(
                        ratio,
                        0,
                        0,
                        ratio,
                        0,
                        0
                    );


                    ctx.fillStyle =
                        '#ffffff';


                    ctx.fillRect(
                        0,
                        0,
                        displayWidth,
                        displayHeight
                    );


                    const scale =
                        Math.min(
                            displayWidth
                                / image.width,
                            displayHeight
                                / image.height
                        );


                    const width =
                        image.width
                        * scale;


                    const height =
                        image.height
                        * scale;


                    const x =
                        (
                            displayWidth
                            - width
                        ) / 2;


                    const y =
                        (
                            displayHeight
                            - height
                        ) / 2;


                    ctx.drawImage(
                        image,
                        x,
                        y,
                        width,
                        height
                    );

                };


            image.src =
                'data:image/png;base64,'
                +
                base64Image;

        }


        function isEpadExtensionInstalled()
        {

            const installed =
                document.documentElement
                    .getAttribute(
                        'SigCaptureWebExtension-installed'
                    );


            return !!installed;

        }


        function startEpadSignature()
        {

            if (!canvas) {

                showStatus(
                    'لم يتم العثور على مساحة التوقيع.',
                    'error'
                );

                return;

            }


            if (
                !isEpadExtensionInstalled()
            ) {

                showStatus(
                    'إضافة ePadLink SigCaptureWeb غير مثبتة أو غير مفعلة.',
                    'error'
                );


                alert(
                    'إضافة ePadLink SigCaptureWeb غير مثبتة أو غير مفعلة.'
                );


                return;

            }


            const rect =
                canvas.getBoundingClientRect();


            const imageWidth =
                Math.max(
                    300,
                    Math.floor(
                        rect.width
                    )
                );


            const imageHeight =
                220;


            /*
            |--------------------------------------------------------------------------
            | تحديد التوقيع النشط حالياً
            |--------------------------------------------------------------------------
            |
            | نستخدم هذا بدل الاعتماد على خاصية DOM مخصصة على عنصر SDK،
            | لأن الإضافة قد لا تحافظ عليها في رحلة الرد.
            |
            |--------------------------------------------------------------------------
            */

            activeSignatureTargetId =
                config.hiddenInputId;


            const message = {

                firstName: '',

                lastName: '',

                eMail: '',

                location: '',

                imageFormat: 2,

                imageX: imageWidth,

                imageY: imageHeight,

                imageTransparency: false,

                imageScaling: false,

                maxUpScalePercent: 0.0,

                rawDataFormat: 'ENC',

                minSigPoints: 25,

                penThickness: 3,

                penColor: '#000000'

            };


            const element =
                document.createElement(
                    'SigCaptureWeb_ExtnDataElem'
                );


            element.setAttribute(
                'SigCaptureWeb_MsgAttribute',
                JSON.stringify(message)
            );


            document.documentElement.appendChild(
                element
            );


            try {

                const evt =
                    document.createEvent(
                        'Events'
                    );


                evt.initEvent(
                    'SigCaptureWeb_SignStartEvent',
                    true,
                    false
                );


                element.dispatchEvent(
                    evt
                );


                showStatus(
                    'جاري فتح جهاز التوقيع...',
                    'info'
                );


            }
            catch (error) {

                console.error(
                    'ePad error:',
                    error
                );


                showStatus(
                    'حدث خطأ أثناء تشغيل جهاز التوقيع.',
                    'error'
                );


                activeSignatureTargetId =
                    null;

            }

        }


        function handleEpadSignatureResponse(
            event
        ) {

            /*
            |--------------------------------------------------------------------------
            | التحقق من التوقيع النشط بدل خاصية DOM
            |--------------------------------------------------------------------------
            */

            if (
                activeSignatureTargetId
                !==
                config.hiddenInputId
            ) {

                return;

            }


            // نصفّر فوراً حتى لا يستقبل أي توقيع لاحق نفس الحدث بالخطأ
            activeSignatureTargetId =
                null;


            try {

                const responseString =
                    event.target.getAttribute(
                        'SigCaptureWeb_msgAttri'
                    );


                if (!responseString) {

                    showStatus(
                        'لم يتم استلام نتيجة التوقيع.',
                        'error'
                    );

                    return;

                }


                const response =
                    JSON.parse(
                        responseString
                    );


                if (
                    response.errorMsg
                    &&
                    response.errorMsg !== ''
                ) {

                    showStatus(
                        response.errorMsg,
                        'error'
                    );

                    return;

                }


                if (
                    response.isSigned !== true
                ) {

                    showStatus(
                        'لم يتم اعتماد التوقيع.',
                        'error'
                    );

                    return;

                }


                const imageData =
                    response.imageData
                    ||
                    response.imgData
                    ||
                    '';


                if (!imageData) {

                    showStatus(
                        'تم اعتماد التوقيع ولكن لم يتم استلام الصورة.',
                        'error'
                    );

                    return;

                }


                hiddenInput.value =
                    imageData;


                displaySignature(
                    imageData
                );


                showStatus(
                    'تم التقاط التوقيع بنجاح.',
                    'success'
                );


                if (
                    event.target
                    &&
                    event.target.tagName
                        ===
                    'SIGCAPTUREWEB_EXTNDATAELEM'
                ) {

                    event.target.remove();

                }

            }
            catch (error) {

                console.error(
                    'Signature response error:',
                    error
                );


                showStatus(
                    'حدث خطأ أثناء معالجة التوقيع.',
                    'error'
                );

            }

        }


        document.addEventListener(
            'SigCaptureWeb_SignResponse',
            handleEpadSignatureResponse,
            false
        );


        if (signButton) {

            signButton.addEventListener(
                'click',
                startEpadSignature
            );

        }


        if (clearButton) {

            clearButton.addEventListener(
                'click',
                function () {

                    if (hiddenInput) {

                        hiddenInput.value =
                            '';

                    }


                    clearCanvas();


                    showStatus(
                        'تم مسح التوقيع.',
                        'info'
                    );

                }
            );

        }


        window.addEventListener(
            'resize',
            function () {

                const existing =
                    hiddenInput
                    ? hiddenInput.value
                    : '';


                prepareCanvas();


                if (existing) {

                    displaySignature(
                        existing
                    );

                }

            }
        );


        prepareCanvas();


        const existingSignature =
            hiddenInput
            ? hiddenInput.value
            : '';


        if (existingSignature) {

            displaySignature(
                existingSignature
            );


            showStatus(
                'يوجد توقيع محفوظ.',
                'success'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Setup Signatures
    |--------------------------------------------------------------------------
    */

    setupSignaturePad({

        canvasId:
            'signature-pad-employee',

        hiddenInputId:
            'employee_signature',

        signButtonId:
            'epad-sign-employee',

        clearButtonId:
            'clear-signature-employee',

        statusId:
            'signature-status-employee'

    });


    setupSignaturePad({

        canvasId:
            'signature-pad-receiver',

        hiddenInputId:
            'received_by_signature',

        signButtonId:
            'epad-sign-receiver',

        clearButtonId:
            'clear-signature-receiver',

        statusId:
            'signature-status-receiver'

    });


    /*
    |--------------------------------------------------------------------------
    | Form Validation
    |--------------------------------------------------------------------------
    */

    const returnForm =
        document.getElementById(
            'return-form'
        );


    if (returnForm) {

        returnForm.addEventListener(
            'submit',
            function (event) {

                const employeeSig =
                    document.getElementById(
                        'employee_signature'
                    ).value;


                const receiverSig =
                    document.getElementById(
                        'received_by_signature'
                    ).value;


                const acknowledged =
                    document.getElementById(
                        'employee_acknowledged_files_transferred'
                    ).checked;


                if (!acknowledged) {

                    event.preventDefault();

                    alert(
                        'يرجى تفعيل إقرار الموظف.'
                    );

                    return;

                }


                if (!employeeSig) {

                    event.preventDefault();

                    alert(
                        'يرجى توقيع الموظف.'
                    );

                    return;

                }


                if (!receiverSig) {

                    event.preventDefault();

                    alert(
                        'يرجى توقيع مستلم الجهاز.'
                    );

                    return;

                }


                if (
                    !itemsWrapper
                    ||
                    itemsWrapper.children.length
                    === 0
                ) {

                    event.preventDefault();

                    alert(
                        'يرجى إضافة جهاز واحد على الأقل.'
                    );

                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Initial State
    |--------------------------------------------------------------------------
    */

    toggleReceivingEntity();

    toggleReturnReasonOther();

    addItemRow();


});

</script>

@endpush
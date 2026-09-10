@extends('layouts.main_layout')

@section('content')

<style>

    .custody-page {
        direction: rtl;
    }

    .page-header-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        background: linear-gradient(135deg, #0d6efd, #084298);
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
        color: #0d6efd;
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

    .loading-text {
        display: none;
        font-size: 12px;
        color: #0d6efd;
        margin-top: 5px;
    }

    .epad-signature-area {
        border: 2px dashed #ced4da;
        border-radius: 14px;
        padding: 20px;
        background: #f8fafc;
    }

    .signature-preview {
        width: 100%;
        height: 250px;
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

    .old-signature-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e8f5e9;
        color: #198754;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .actions-bar {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        padding: 18px;
    }

</style>


<div class="container custody-page">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="card page-header-card shadow-sm mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="page-header-icon">
                    <i class="fas fa-edit"></i>
                </div>

                <div>

                    <h4 class="mb-1">
                        تعديل استمارة عهدة
                    </h4>

                    <div class="small opacity-75">
                        تعديل بيانات عهدة الجهاز المسجلة
                    </div>

                </div>

            </div>


            <a href="{{ route('custody_forms.index') }}"
               class="btn btn-light">

                <i class="fas fa-arrow-right me-1"></i>

                رجوع للقائمة

            </a>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- SUCCESS --}}
    {{-- ========================================================= --}}

    @if(session('success'))

        <div class="alert alert-success shadow-sm">

            <i class="fas fa-check-circle"></i>

            {{ session('success') }}

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- ERROR --}}
    {{-- ========================================================= --}}

    @if(session('error'))

        <div class="alert alert-danger shadow-sm">

            <i class="fas fa-exclamation-circle"></i>

            {{ session('error') }}

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- VALIDATION ERRORS --}}
    {{-- ========================================================= --}}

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


    {{-- ========================================================= --}}
    {{-- FORM --}}
    {{-- ========================================================= --}}

    <form action="{{ route('custody_forms.update', $custody->id) }}"
          method="POST"
          autocomplete="off"
          id="custody-form">

        @csrf

        @method('PUT')


        {{-- ===================================================== --}}
        {{-- SOURCE --}}
        {{-- ===================================================== --}}

        <input type="hidden"
               name="source_type"
               value="{{ old('source_type', $custody->source_type) }}">

        <input type="hidden"
               name="source_id"
               value="{{ old('source_id', $custody->source_id) }}">


        {{-- ===================================================== --}}
        {{-- BENEFICIARY --}}
        {{-- ===================================================== --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-user-circle"></i>

                بيانات المستفيد

            </div>


            <div class="form-section-body">

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            نوع المستفيد

                            <span class="required-star">
                                *
                            </span>

                        </label>


                        <select name="beneficiary_type"
                                id="beneficiary_type"
                                class="form-select">

                            <option value="">
                                -- اختر نوع المستفيد --
                            </option>

                            <option value="employee"
                                {{ old('beneficiary_type', $custody->beneficiary_type) == 'employee' ? 'selected' : '' }}>

                                موظف

                            </option>

                            <option value="school"
                                {{ old('beneficiary_type', $custody->beneficiary_type) == 'school' ? 'selected' : '' }}>

                                مدرسة

                            </option>

                            <option value="department"
                                {{ old('beneficiary_type', $custody->beneficiary_type) == 'department' ? 'selected' : '' }}>

                                دائرة / قسم

                            </option>

                        </select>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- EMPLOYEE --}}
                {{-- ================================================= --}}

                <div id="employee_fields"
                     class="beneficiary-box">

                    <h6 class="text-primary mb-3">

                        <i class="fas fa-user"></i>

                        بيانات الموظف

                    </h6>


                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                اسم الموظف

                                <span class="required-star">
                                    *
                                </span>

                            </label>

                            <input type="text"
                                   name="employee_name"
                                   class="form-control"
                                   value="{{ old('employee_name', $custody->employee_name) }}">

                        </div>


                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                الرقم الوظيفي
                            </label>

                            <input type="text"
                                   name="job_number"
                                   class="form-control"
                                   value="{{ old('job_number', $custody->job_number) }}">

                        </div>


                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                الرقم المدني
                            </label>

                            <input type="text"
                                   name="civil_number"
                                   class="form-control"
                                   value="{{ old('civil_number', $custody->civil_number) }}">

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                المسمى الوظيفي
                            </label>

                            <input type="text"
                                   name="job_title"
                                   class="form-control"
                                   value="{{ old('job_title', $custody->job_title) }}">

                        </div>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- SCHOOL --}}
                {{-- ================================================= --}}

                <div id="school_fields"
                     class="beneficiary-box">

                    <h6 class="text-primary mb-3">

                        <i class="fas fa-school"></i>

                        بيانات المدرسة

                    </h6>


                    <div class="col-md-7 mb-3">

                        <label class="form-label">

                            المدرسة

                            <span class="required-star">
                                *
                            </span>

                        </label>


                        <select name="school_id"
                                class="form-select">

                            <option value="">
                                -- اختر المدرسة --
                            </option>

                            @foreach($schools as $school)

                                <option value="{{ $school->id }}"
                                    {{ old('school_id', $custody->school_id) == $school->id ? 'selected' : '' }}>

                                    {{ $school->applicant_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- DEPARTMENT --}}
                {{-- ================================================= --}}

                <div id="department_fields"
                     class="beneficiary-box">

                    <h6 class="text-primary mb-3">

                        <i class="fas fa-building"></i>

                        بيانات الدائرة / القسم

                    </h6>


                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                الدائرة
                            </label>


                            <select name="department_id"
                                    id="department_id"
                                    class="form-select">

                                <option value="">
                                    -- اختر الدائرة --
                                </option>


                                @foreach($departments as $department)

                                    <option value="{{ $department->id }}"
                                        {{ old('department_id', $custody->department_id) == $department->id ? 'selected' : '' }}>

                                        {{ $department->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                القسم
                            </label>


                            <select name="section_id"
                                    id="section_id"
                                    class="form-select">

                                <option value="">
                                    -- اختر القسم --
                                </option>


                                @foreach($sections as $section)

                                    <option value="{{ $section->id }}"
                                        {{ old('section_id', $custody->section_id) == $section->id ? 'selected' : '' }}>

                                        {{ $section->name ?? $section->section_name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- DEVICE --}}
        {{-- ========================================================= --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-laptop"></i>

                بيانات الجهاز المصروف

            </div>


            <div class="form-section-body">

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            نوع الجهاز

                            <span class="required-star">
                                *
                            </span>

                        </label>


                        <select name="device_type_id"
                                id="device_type_id"
                                class="form-select">

                            <option value="">
                                -- اختر نوع الجهاز --
                            </option>


                            @foreach($deviceTypes as $deviceType)

                                <option value="{{ $deviceType->id }}"
                                    {{ old('device_type_id', $custody->device_type_id) == $deviceType->id ? 'selected' : '' }}>

                                    {{ $deviceType->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            الشركة المصنعة
                        </label>


                        <select name="device_brand_id"
                                id="device_brand_id"
                                class="form-select">

                            <option value="">
                                -- اختر الشركة المصنعة --
                            </option>

                        </select>


                        <div id="brands_loading"
                             class="loading-text">

                            جاري تحميل الشركات...

                        </div>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            موديل الجهاز
                        </label>


                        <select name="device_model_id"
                                id="device_model_id"
                                class="form-select">

                            <option value="">
                                -- اختر الموديل --
                            </option>

                        </select>


                        <div id="models_loading"
                             class="loading-text">

                            جاري تحميل الموديلات...

                        </div>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            الرقم التسلسلي
                        </label>

                        <input type="text"
                               name="serial_number"
                               class="form-control"
                               value="{{ old('serial_number', $custody->serial_number) }}"
                               placeholder="Serial Number">

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            رمز الأصل
                        </label>

                        <input type="text"
                               name="asset_code"
                               class="form-control"
                               value="{{ old('asset_code', $custody->asset_code) }}"
                               placeholder="رمز الجهاز في الأصول">

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            رقم موقع الجهاز
                        </label>

                        <input type="text"
                               name="device_location_number"
                               class="form-control"
                               value="{{ old('device_location_number', $custody->device_location_number) }}"
                               placeholder="رقم الموقع إن وجد">

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            حالة الجهاز

                            <span class="required-star">
                                *
                            </span>

                        </label>


                        <select name="device_condition"
                                class="form-select">

                            <option value="new"
                                {{ old('device_condition', $custody->device_condition) == 'new' ? 'selected' : '' }}>

                                جديد

                            </option>

                            <option value="used"
                                {{ old('device_condition', $custody->device_condition) == 'used' ? 'selected' : '' }}>

                                مستعمل

                            </option>

                        </select>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- CUSTODY --}}
        {{-- ========================================================= --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-file-contract"></i>

                بيانات العهدة والتسليم

            </div>


            <div class="form-section-body">

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            نوع العهدة

                            <span class="required-star">
                                *
                            </span>

                        </label>


                        <select name="custody_type"
                                id="custody_type"
                                class="form-select">

                            <option value="permanent"
                                {{ old('custody_type', $custody->custody_type) == 'permanent' ? 'selected' : '' }}>

                                عهدة دائمة

                            </option>

                            <option value="temporary"
                                {{ old('custody_type', $custody->custody_type) == 'temporary' ? 'selected' : '' }}>

                                عهدة مؤقتة

                            </option>

                        </select>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            تاريخ التسليم

                            <span class="required-star">
                                *
                            </span>

                        </label>


                        <input type="date"
                               name="issued_date"
                               class="form-control"
                               value="{{ old('issued_date', $custody->issued_date?->format('Y-m-d')) }}">

                    </div>


                    <div class="col-md-4 mb-3"
                         id="temporary_until_box">

                        <label class="form-label">

                            تاريخ انتهاء العهدة المؤقتة

                        </label>


                        <input type="date"
                               name="temporary_until"
                               class="form-control"
                               value="{{ old('temporary_until', $custody->temporary_until?->format('Y-m-d')) }}">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            اسم المستلم
                        </label>


                        <input type="text"
                               name="received_by"
                               class="form-control"
                               value="{{ old('received_by', $custody->received_by) }}"
                               placeholder="اسم الموظف أو ممثل المدرسة">

                    </div>


                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            ملاحظات
                        </label>


                        <textarea name="notes"
                                  rows="4"
                                  class="form-control"
                                  placeholder="أي ملاحظات إضافية">{{ old('notes', $custody->notes) }}</textarea>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- SIGNATURE --}}
        {{-- ========================================================= --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-signature"></i>

                توقيع المستلم

            </div>


            <div class="form-section-body">

                <div class="epad-signature-area">

                    <div class="mb-3">

                        <strong>
                            التوقيع الإلكتروني
                        </strong>

                        <div class="text-muted small mt-1">

                            يمكنك الاحتفاظ بالتوقيع الحالي أو إعادة التوقيع باستخدام جهاز ePad-ink.

                        </div>

                    </div>


                    {{-- OLD SIGNATURE --}}

                    @if($custody->recipient_signature)

                        <div id="old-signature-status"
                             class="old-signature-badge">

                            <i class="fas fa-check-circle"></i>

                            يوجد توقيع محفوظ حالياً

                        </div>

                    @endif


                    {{-- BUTTONS --}}

                    <div class="mb-3">

                        <button type="button"
                                id="epad-sign-button"
                                class="btn btn-primary">

                            <i class="fas fa-pen"></i>

                            إعادة التوقيع باستخدام ePad-ink

                        </button>


                        <button type="button"
                                id="clear-signature"
                                class="btn btn-outline-danger ms-2">

                            <i class="fas fa-eraser"></i>

                            مسح التوقيع

                        </button>

                    </div>


                    {{-- STATUS --}}

                    <div id="signature-status"
                         class="signature-status info">

                        @if($custody->recipient_signature)

                            يوجد توقيع محفوظ.

                        @else

                            لا يوجد توقيع محفوظ.

                        @endif

                    </div>


                    {{-- CANVAS --}}

                    <div class="mt-3">

                        <canvas id="signature-pad"
                                class="signature-preview">
                        </canvas>

                    </div>


                    {{-- NEW SIGNATURE ONLY --}}

                    <input type="hidden"
                           name="recipient_signature"
                           id="recipient_signature"
                           value="{{ old('recipient_signature') }}">


                    {{-- RAW SIGNATURE --}}

                    <input type="hidden"
                           name="recipient_signature_raw"
                           id="recipient_signature_raw"
                           value="{{ old('recipient_signature_raw') }}">


                    {{-- REMOVE OLD SIGNATURE --}}

                    <input type="hidden"
                           name="remove_signature"
                           id="remove_signature"
                           value="0">

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- ACTIONS --}}
        {{-- ========================================================= --}}

        <div class="actions-bar mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div class="text-muted small">

                <i class="fas fa-info-circle"></i>

                سيتم تحديث بيانات العهدة الحالية.

            </div>


            <div class="d-flex gap-2">

                <a href="{{ route('custody_forms.index') }}"
                   class="btn btn-outline-secondary">

                    <i class="fas fa-arrow-right"></i>

                    رجوع

                </a>


                <button type="submit"
                        class="btn btn-success px-5">

                    <i class="fas fa-save"></i>

                    تحديث العهدة

                </button>

            </div>

        </div>

    </form>

</div>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {


    /*
    |--------------------------------------------------------------------------
    | GENERAL
    |--------------------------------------------------------------------------
    */

    function showStatus(message, type = 'info')
    {
        const status =
            document.getElementById('signature-status');

        if (!status) {
            return;
        }

        status.textContent = message;

        status.className =
            'signature-status ' + type;
    }


    /*
    |--------------------------------------------------------------------------
    | BENEFICIARY
    |--------------------------------------------------------------------------
    */

    const beneficiaryType =
        document.getElementById('beneficiary_type');

    const employeeFields =
        document.getElementById('employee_fields');

    const schoolFields =
        document.getElementById('school_fields');

    const departmentFields =
        document.getElementById('department_fields');


    function toggleBox(box, show)
    {
        if (!box) {
            return;
        }

        box.style.display =
            show ? 'block' : 'none';
    }


    function toggleBeneficiary()
    {
        if (!beneficiaryType) {
            return;
        }

        const value =
            beneficiaryType.value;


        toggleBox(
            employeeFields,
            value === 'employee'
        );


        toggleBox(
            schoolFields,
            value === 'school'
        );


        toggleBox(
            departmentFields,
            value === 'department'
        );
    }


    if (beneficiaryType) {

        beneficiaryType.addEventListener(
            'change',
            toggleBeneficiary
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CUSTODY TYPE
    |--------------------------------------------------------------------------
    */

    const custodyType =
        document.getElementById('custody_type');

    const temporaryUntilBox =
        document.getElementById('temporary_until_box');


    function toggleTemporary()
    {
        if (!custodyType || !temporaryUntilBox) {
            return;
        }

        temporaryUntilBox.style.display =
            custodyType.value === 'temporary'
                ? 'block'
                : 'none';
    }


    if (custodyType) {

        custodyType.addEventListener(
            'change',
            toggleTemporary
        );

    }


    /*
    |--------------------------------------------------------------------------
    | DEVICE AJAX
    |--------------------------------------------------------------------------
    */

    const deviceType =
        document.getElementById('device_type_id');

    const brandSelect =
        document.getElementById('device_brand_id');

    const modelSelect =
        document.getElementById('device_model_id');

    const brandsLoading =
        document.getElementById('brands_loading');

    const modelsLoading =
        document.getElementById('models_loading');


    const oldBrand =
        @json(old('device_brand_id', $custody->device_brand_id));


    const oldModel =
        @json(old('device_model_id', $custody->device_model_id));


    const brandsUrl =
        "{{ url('/device-types') }}";


    const modelsUrl =
        "{{ url('/device-brands') }}";


    function resetBrands()
    {
        if (!brandSelect) {
            return;
        }

        brandSelect.innerHTML = `
            <option value="">
                -- اختر الشركة المصنعة --
            </option>
        `;
    }


    function resetModels()
    {
        if (!modelSelect) {
            return;
        }

        modelSelect.innerHTML = `
            <option value="">
                -- اختر الموديل --
            </option>
        `;
    }


    function itemName(item)
    {
        return item.name ??
               item.brand_name ??
               item.model_name ??
               ('رقم ' + item.id);
    }


    async function loadBrands(
        typeId,
        selectedBrand = null,
        selectedModel = null
    )
    {

        if (!brandSelect) {
            return;
        }


        resetBrands();

        resetModels();


        if (!typeId) {
            return;
        }


        if (brandsLoading) {

            brandsLoading.style.display =
                'block';

        }


        brandSelect.disabled = true;


        try {

            const response =
                await fetch(
                    `${brandsUrl}/${typeId}/brands`,
                    {
                        headers: {
                            Accept:
                                'application/json'
                        }
                    }
                );


            if (!response.ok) {

                throw new Error(
                    'Failed to load brands'
                );

            }


            const brands =
                await response.json();


            brands.forEach(function (brand) {

                const option =
                    document.createElement('option');


                option.value =
                    brand.id;


                option.textContent =
                    itemName(brand);


                if (
                    selectedBrand &&
                    selectedBrand == brand.id
                ) {

                    option.selected = true;

                }


                brandSelect.appendChild(
                    option
                );

            });


            brandSelect.disabled = false;


            if (selectedBrand) {

                loadModels(
                    selectedBrand,
                    selectedModel
                );

            }

        }
        catch (error) {

            console.error(error);

            resetBrands();

            brandSelect.disabled = false;

        }


        if (brandsLoading) {

            brandsLoading.style.display =
                'none';

        }

    }


    async function loadModels(
        brandId,
        selectedModel = null
    )
    {

        if (!modelSelect) {
            return;
        }


        resetModels();


        if (!brandId) {
            return;
        }


        if (modelsLoading) {

            modelsLoading.style.display =
                'block';

        }


        modelSelect.disabled = true;


        try {

            const response =
                await fetch(
                    `${modelsUrl}/${brandId}/models`,
                    {
                        headers: {
                            Accept:
                                'application/json'
                        }
                    }
                );


            if (!response.ok) {

                throw new Error(
                    'Failed to load models'
                );

            }


            const models =
                await response.json();


            models.forEach(function (model) {

                const option =
                    document.createElement('option');


                option.value =
                    model.id;


                option.textContent =
                    itemName(model);


                if (
                    selectedModel &&
                    selectedModel == model.id
                ) {

                    option.selected = true;

                }


                modelSelect.appendChild(
                    option
                );

            });


            modelSelect.disabled = false;

        }
        catch (error) {

            console.error(error);

            resetModels();

            modelSelect.disabled = false;

        }


        if (modelsLoading) {

            modelsLoading.style.display =
                'none';

        }

    }


    if (deviceType) {

        deviceType.addEventListener(
            'change',
            function () {

                loadBrands(
                    this.value
                );

            }
        );

    }


    if (brandSelect) {

        brandSelect.addEventListener(
            'change',
            function () {

                loadModels(
                    this.value
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | EPAD SIGNATURE
    |--------------------------------------------------------------------------
    */

    const signatureCanvas =
        document.getElementById('signature-pad');

    const signatureInput =
        document.getElementById('recipient_signature');

    const rawSignatureInput =
        document.getElementById('recipient_signature_raw');

    const removeSignatureInput =
        document.getElementById('remove_signature');

    const signButton =
        document.getElementById('epad-sign-button');

    const clearButton =
        document.getElementById('clear-signature');

    const custodyForm =
        document.getElementById('custody-form');

    const oldSignatureStatus =
        document.getElementById('old-signature-status');


    /*
    |--------------------------------------------------------------------------
    | OLD DATABASE SIGNATURE
    |--------------------------------------------------------------------------
    */

    const oldSignature =
        @json($custody->recipient_signature);


    /*
    |--------------------------------------------------------------------------
    | Canvas
    |--------------------------------------------------------------------------
    */

    function prepareCanvas()
    {
        if (!signatureCanvas) {
            return;
        }


        const rect =
            signatureCanvas.getBoundingClientRect();


        const ratio =
            window.devicePixelRatio || 1;


        const width =
            Math.max(
                1,
                Math.floor(rect.width)
            );


        const height = 250;


        signatureCanvas.width =
            Math.floor(width * ratio);


        signatureCanvas.height =
            Math.floor(height * ratio);


        const ctx =
            signatureCanvas.getContext('2d');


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
        if (!signatureCanvas) {
            return;
        }


        const ratio =
            window.devicePixelRatio || 1;


        const width =
            signatureCanvas.width / ratio;


        const height =
            signatureCanvas.height / ratio;


        const ctx =
            signatureCanvas.getContext('2d');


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


    /*
    |--------------------------------------------------------------------------
    | Display Signature
    |--------------------------------------------------------------------------
    */

    function displaySignature(signature)
    {
        if (
            !signatureCanvas ||
            !signature
        ) {
            return;
        }


        const image =
            new Image();


        image.onload = function ()
        {

            const ratio =
                window.devicePixelRatio || 1;


            const displayWidth =
                signatureCanvas.width / ratio;


            const displayHeight =
                signatureCanvas.height / ratio;


            const ctx =
                signatureCanvas.getContext('2d');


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
                    displayWidth / image.width,
                    displayHeight / image.height
                );


            const width =
                image.width * scale;


            const height =
                image.height * scale;


            const x =
                (displayWidth - width) / 2;


            const y =
                (displayHeight - height) / 2;


            ctx.drawImage(
                image,
                x,
                y,
                width,
                height
            );

        };


        image.onerror = function ()
        {

            console.error(
                'Unable to display signature.'
            );

        };


        /*
        |--------------------------------------------------------------------------
        | Existing file path
        |--------------------------------------------------------------------------
        */

        if (
            !signature.startsWith('data:image')
        ) {

            image.src =
                "{{ asset('storage') }}/" +
                signature;

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Base64
        |--------------------------------------------------------------------------
        */

        image.src =
            signature;
    }


    /*
    |--------------------------------------------------------------------------
    | Check ePad Extension
    |--------------------------------------------------------------------------
    */

    function isEpadExtensionInstalled()
    {
        const installed =
            document.documentElement
                .getAttribute(
                    'SigCaptureWebExtension-installed'
                );


        return !!installed;
    }


    /*
    |--------------------------------------------------------------------------
    | Start ePad
    |--------------------------------------------------------------------------
    */

    function startEpadSignature()
    {

        if (!signatureCanvas) {

            showStatus(
                'تعذر العثور على منطقة التوقيع.',
                'error'
            );

            return;
        }


        if (!isEpadExtensionInstalled()) {

            showStatus(
                'إضافة ePadLink SigCaptureWeb غير مثبتة أو غير مفعلة.',
                'error'
            );

            return;
        }


        const imageWidth =
            Math.max(
                300,
                Math.floor(
                    signatureCanvas
                        .getBoundingClientRect()
                        .width
                )
            );


        const imageHeight = 250;


        /*
        |--------------------------------------------------------------------------
        | ePad configuration
        |--------------------------------------------------------------------------
        */

        const message = {

            firstName: '',

            lastName: '',

            eMail: '',

            location: '',

            imageFormat: 2,

            imageX:
                imageWidth,

            imageY:
                imageHeight,

            imageTransparency:
                false,

            imageScaling:
                false,

            maxUpScalePercent:
                0.0,

            rawDataFormat:
                'ENC',

            minSigPoints:
                25,

            penThickness:
                3,

            penColor:
                '#000000'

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
                document.createEvent('Events');


            evt.initEvent(
                'SigCaptureWeb_SignStartEvent',
                true,
                false
            );


            element.dispatchEvent(evt);


            showStatus(
                'جاري فتح جهاز التوقيع... يرجى التوقيع بالقلم.',
                'info'
            );

        }
        catch (error) {

            console.error(
                'ePadLink error:',
                error
            );


            showStatus(
                'حدث خطأ أثناء تشغيل جهاز التوقيع.',
                'error'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | RECEIVE EPAD RESPONSE
    |--------------------------------------------------------------------------
    */

    function handleEpadSignatureResponse(event)
    {

        try {

            const responseString =
                event.target.getAttribute(
                    'SigCaptureWeb_msgAttri'
                );


            if (!responseString) {

                showStatus(
                    'لم تصل استجابة من جهاز التوقيع.',
                    'error'
                );

                return;
            }


            const response =
                JSON.parse(
                    responseString
                );


            console.log(
                'ePadLink response:',
                response
            );


            /*
            |--------------------------------------------------------------------------
            | Device Error
            |--------------------------------------------------------------------------
            */

            if (
                response.errorMsg &&
                response.errorMsg.trim() !== ''
            ) {

                showStatus(
                    response.errorMsg,
                    'error'
                );

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Signature cancelled / not signed
            |--------------------------------------------------------------------------
            */

            if (
                response.isSigned !== true
            ) {

                showStatus(
                    'لم يتم اعتماد التوقيع.',
                    'error'
                );

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Get Image
            |--------------------------------------------------------------------------
            |
            | ePad normally returns:
            |
            | imgData
            |
            | Some environments may return:
            |
            | imageData
            |
            |--------------------------------------------------------------------------
            */

            let imageData =
                response.imgData ||
                response.imageData ||
                '';


            /*
            |--------------------------------------------------------------------------
            | Clean Base64
            |--------------------------------------------------------------------------
            */

            if (imageData) {

                imageData =
                    imageData.replace(
                        /^data:image\/[a-zA-Z0-9.+-]+;base64,/,
                        ''
                    );

            }


            /*
            |--------------------------------------------------------------------------
            | New signature received
            |--------------------------------------------------------------------------
            */

            if (imageData) {

                /*
                |--------------------------------------------------------------------------
                | Store ONLY new Base64
                |--------------------------------------------------------------------------
                */

                if (signatureInput) {

                    signatureInput.value =
                        imageData;

                }


                /*
                |--------------------------------------------------------------------------
                | Raw data
                |--------------------------------------------------------------------------
                */

                if (rawSignatureInput) {

                    rawSignatureInput.value =
                        response.rawSigData || '';

                }


                /*
                |--------------------------------------------------------------------------
                | Tell Laravel:
                |
                | delete old signature
                | and save new one
                |--------------------------------------------------------------------------
                */

                if (removeSignatureInput) {

                    removeSignatureInput.value =
                        '1';

                }


                /*
                |--------------------------------------------------------------------------
                | Show new signature
                |--------------------------------------------------------------------------
                */

                displaySignature(
                    'data:image/png;base64,' +
                    imageData
                );


                /*
                |--------------------------------------------------------------------------
                | Hide old status
                |--------------------------------------------------------------------------
                */

                if (oldSignatureStatus) {

                    oldSignatureStatus.style.display =
                        'none';

                }


                showStatus(
                    'تم التقاط التوقيع الجديد بنجاح. سيتم استبدال التوقيع القديم عند تحديث العهدة.',
                    'success'
                );


                return;
            }


            /*
            |--------------------------------------------------------------------------
            | No image returned
            |--------------------------------------------------------------------------
            |
            | لا نستخدم الرسالة القديمة التي كانت تسبب الالتباس.
            |--------------------------------------------------------------------------
            */

            console.warn(
                'ePad signed successfully but no image data was returned.',
                response
            );


            showStatus(
                'لم تصل صورة التوقيع من جهاز ePad-ink. يرجى إعادة التوقيع.',
                'error'
            );

        }
        catch (error) {

            console.error(
                'Error processing ePad response:',
                error
            );


            showStatus(
                'حدث خطأ أثناء معالجة استجابة جهاز التوقيع.',
                'error'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Register ePad Response Event
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'SigCaptureWeb_SignResponse',
        handleEpadSignatureResponse,
        false
    );


    /*
    |--------------------------------------------------------------------------
    | SIGN BUTTON
    |--------------------------------------------------------------------------
    */

    if (signButton) {

        signButton.addEventListener(
            'click',
            function () {

                startEpadSignature();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CLEAR SIGNATURE
    |--------------------------------------------------------------------------
    */

    if (clearButton) {

        clearButton.addEventListener(
            'click',
            function () {

                /*
                |--------------------------------------------------------------------------
                | Remove new signature
                |--------------------------------------------------------------------------
                */

                if (signatureInput) {

                    signatureInput.value =
                        '';

                }


                if (rawSignatureInput) {

                    rawSignatureInput.value =
                        '';

                }


                /*
                |--------------------------------------------------------------------------
                | Delete old signature
                |--------------------------------------------------------------------------
                */

                if (removeSignatureInput) {

                    removeSignatureInput.value =
                        '1';

                }


                clearCanvas();


                if (oldSignatureStatus) {

                    oldSignatureStatus.style.display =
                        'none';

                }


                showStatus(
                    'تم مسح التوقيع. سيتم حذف التوقيع القديم عند تحديث العهدة.',
                    'info'
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | FORM SUBMIT
    |--------------------------------------------------------------------------
    */

    if (custodyForm) {

        custodyForm.addEventListener(
            'submit',
            function () {

                /*
                |--------------------------------------------------------------------------
                | New signature exists
                |--------------------------------------------------------------------------
                */

                if (
                    signatureInput &&
                    signatureInput.value.trim() !== ''
                ) {

                    if (removeSignatureInput) {

                        removeSignatureInput.value =
                            '1';

                    }

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | No new signature
                |--------------------------------------------------------------------------
                |
                | remove_signature remains 0.
                |
                | Laravel will keep the old signature.
                |--------------------------------------------------------------------------
                */

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | RESIZE
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'resize',
        function () {

            const newSignature =
                signatureInput
                    ? signatureInput.value
                    : '';


            prepareCanvas();


            if (newSignature) {

                displaySignature(
                    'data:image/png;base64,' +
                    newSignature
                );

                return;
            }


            if (oldSignature) {

                displaySignature(
                    oldSignature
                );

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INITIALIZATION
    |--------------------------------------------------------------------------
    */

    toggleBeneficiary();

    toggleTemporary();


    prepareCanvas();


    /*
    |--------------------------------------------------------------------------
    | Display Existing Signature
    |--------------------------------------------------------------------------
    */

    if (
        signatureInput &&
        signatureInput.value
    ) {

        displaySignature(
            'data:image/png;base64,' +
            signatureInput.value
        );

    }
    else if (oldSignature) {

        displaySignature(
            oldSignature
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Load Brands / Models
    |--------------------------------------------------------------------------
    */

    if (
        deviceType &&
        deviceType.value
    ) {

        loadBrands(
            deviceType.value,
            oldBrand,
            oldModel
        );

    }
    else {

        resetBrands();

        resetModels();

    }

});

</script>

@endpush

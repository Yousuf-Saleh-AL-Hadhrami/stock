@extends('layouts.main_layout')

@section('title', 'تعديل طلب جهاز')

@section('content')

<style>

    .order-page {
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

    .applicant-box {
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

    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e7f1ff;
        color: #0d6efd;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 14px;
    }

</style>


<div class="container order-page">

    {{-- HEADER --}}

    <div class="card page-header-card shadow-sm mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="page-header-icon">
                    <i class="fas fa-edit"></i>
                </div>

                <div>

                    <h4 class="mb-1">
                        تعديل طلب جهاز
                    </h4>

                    <div class="small opacity-75">
                        تعديل بيانات طلب الجهاز الخاص
                        بـ{{ $type == 1 ? ' موظف' : ' مدرسة' }}
                    </div>

                </div>

            </div>

            <a href="{{ route('device-orders.index') }}"
               class="btn btn-light">

                <i class="fas fa-arrow-right me-1"></i>

                رجوع للقائمة

            </a>

        </div>

    </div>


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


    {{-- FORM --}}

    <form action="{{ route('device-orders.update', [$type, $order->id]) }}"
          method="POST"
          id="device-order-form">

        @csrf
        @method('PUT')


        {{-- ===================================================== --}}
        {{-- APPLICANT TYPE (READ-ONLY) --}}
        {{-- ===================================================== --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-user-circle"></i>

                نوع مقدم الطلب

            </div>


            <div class="form-section-body">

                <span class="type-badge">

                    <i class="fas {{ $type == 1 ? 'fa-user' : 'fa-school' }}"></i>

                    {{ $type == 1 ? 'موظف' : 'مدرسة' }}

                </span>

                <div class="helper-text">
                    لا يمكن تغيير نوع مقدم الطلب بعد الإنشاء.
                </div>


                {{-- ================= EMPLOYEE ================= --}}

                @if($type == 1)

                    <div id="employee-form"
                         class="applicant-box">

                        <h6 class="text-primary mb-3">

                            <i class="fas fa-user"></i>

                            بيانات الموظف

                        </h6>


                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    اسم الموظف

                                    <span class="required-star">*</span>

                                </label>

                                <input type="text"
                                       name="employee_name"
                                       value="{{ old('employee_name', $order->employee_name) }}"
                                       class="form-control"
                                       placeholder="اسم الموظف">

                                @error('employee_name')
                                    <div class="helper-text text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    الرقم الوظيفي

                                    <span class="required-star">*</span>

                                </label>

                                <input type="text"
                                       name="job_number"
                                       value="{{ old('job_number', $order->job_number) }}"
                                       class="form-control"
                                       placeholder="الرقم الوظيفي">

                                @error('job_number')
                                    <div class="helper-text text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    الدائرة

                                    <span class="required-star">*</span>

                                </label>

                                <select name="department_id"
                                        id="department"
                                        data-selected-section="{{ old('section_id', $order->section_id) }}"
                                        class="form-select">

                                    <option value="">
                                        -- اختر --
                                    </option>

                                    @foreach($departments as $dept)

                                        <option value="{{ $dept->id }}"
                                            {{ old('department_id', $order->department_id) == $dept->id ? 'selected' : '' }}>

                                            {{ $dept->name }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('department_id')
                                    <div class="helper-text text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    القسم

                                    <span class="required-star">*</span>

                                </label>

                                <select name="section_id"
                                        id="section"
                                        class="form-select">

                                    <option value="">
                                        -- اختر القسم --
                                    </option>

                                </select>

                                @error('section_id')
                                    <div class="helper-text text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    حالة الموظف

                                    <span class="required-star">*</span>

                                </label>

                                <select name="employee_status"
                                        class="form-select">

                                    <option value="new"
                                        {{ old('employee_status', $order->employee_status) == 'new' ? 'selected' : '' }}>

                                        جديد

                                    </option>

                                    <option value="registered"
                                        {{ old('employee_status', $order->employee_status) == 'registered' ? 'selected' : '' }}>

                                        مسجل

                                    </option>

                                    <option value="seconded"
                                        {{ old('employee_status', $order->employee_status) == 'seconded' ? 'selected' : '' }}>

                                        معار

                                    </option>

                                </select>

                                @error('employee_status')
                                    <div class="helper-text text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>

                @endif


                {{-- ================= SCHOOL ================= --}}

                @if($type == 2)

                    <div id="school-form"
                         class="applicant-box">

                        <h6 class="text-primary mb-3">

                            <i class="fas fa-school"></i>

                            بيانات المدرسة

                        </h6>


                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    المدرسة

                                    <span class="required-star">*</span>

                                </label>

                                <select name="school_id"
                                        class="form-select">

                                    <option value="">
                                        -- اختر --
                                    </option>

                                    @foreach($applicants as $applicant)

                                        <option value="{{ $applicant->id }}"
                                            {{ old('school_id', $order->school_id) == $applicant->id ? 'selected' : '' }}>

                                            {{ $applicant->applicant_name }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('school_id')
                                    <div class="helper-text text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    المرفق

                                    <span class="required-star">*</span>

                                </label>

                                <select name="facility_id"
                                        class="form-select">

                                    <option value="">
                                        -- اختر --
                                    </option>

                                    @foreach($facilities as $f)

                                        <option value="{{ $f->id }}"
                                            {{ old('facility_id', $order->facility_id) == $f->id ? 'selected' : '' }}>

                                            {{ $f->facility_name }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('facility_id')
                                    <div class="helper-text text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>

                @endif

            </div>

        </div>


        {{-- ===================================================== --}}
        {{-- DEVICE & ORDER DETAILS --}}
        {{-- ===================================================== --}}

        <div class="form-section">

            <div class="form-section-header">

                <i class="fas fa-laptop"></i>

                بيانات الجهاز والطلب

            </div>


            <div class="form-section-body">

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            نوع الجهاز

                            <span class="required-star">*</span>

                        </label>

                        <select name="device_type_id"
                                class="form-select">

                            <option value="">
                                -- اختر --
                            </option>

                            @foreach($deviceTypes as $dtype)

                                <option value="{{ $dtype->id }}"
                                    {{ old('device_type_id', $order->device_type_id) == $dtype->id ? 'selected' : '' }}>

                                    {{ $dtype->name }}

                                </option>

                            @endforeach

                        </select>

                        @error('device_type_id')
                            <div class="helper-text text-danger">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            نوع الطلب

                            <span class="required-star">*</span>

                        </label>

                        <select name="request_type"
                                class="form-select">

                            <option value="new"
                                {{ old('request_type', $order->request_type) == 'new' ? 'selected' : '' }}>

                                جديد

                            </option>

                            <option value="replace"
                                {{ old('request_type', $order->request_type) == 'replace' ? 'selected' : '' }}>

                                استبدال

                            </option>

                        </select>

                        @error('request_type')
                            <div class="helper-text text-danger">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            تاريخ الطلب

                            <span class="required-star">*</span>

                        </label>

                        <input type="date"
                               name="order_date"
                               value="{{ old('order_date', optional($order->order_date)->format('Y-m-d') ?? $order->order_date) }}"
                               class="form-control">

                        @error('order_date')
                            <div class="helper-text text-danger">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            رقم المراسلة
                        </label>

                        <input type="text"
                               name="correspondence_no"
                               value="{{ old('correspondence_no', $order->correspondence_no) }}"
                               class="form-control"
                               placeholder="رقم المراسلة">

                        @error('correspondence_no')
                            <div class="helper-text text-danger">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            ملاحظات
                        </label>

                        <textarea name="notes"
                                  rows="4"
                                  class="form-control"
                                  placeholder="أي ملاحظات إضافية">{{ old('notes', $order->notes) }}</textarea>

                        @error('notes')
                            <div class="helper-text text-danger">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>

        </div>


        {{-- ACTIONS --}}

        <div class="actions-bar mb-4 d-flex justify-content-end align-items-center flex-wrap gap-2">

            <a href="{{ route('device-orders.index') }}"
               class="btn btn-outline-secondary">

                <i class="fas fa-arrow-right"></i>

                رجوع

            </a>

            <button type="submit"
                    class="btn btn-success px-5">

                <i class="fas fa-save"></i>

                حفظ التعديلات

            </button>

        </div>

    </form>

</div>

@endsection


@section('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const department = document.getElementById('department');
    const section = document.getElementById('section');


    function loadSections(deptId, selectedSectionId, callback)
    {
        if (!deptId) {

            section.innerHTML =
                '<option value="">-- اختر القسم --</option>';

            return;
        }

        fetch("{{ url('/device-orders/departments') }}/" + deptId + "/sections")
            .then(res => res.json())
            .then(data => {

                let html =
                    '<option value="">-- اختر القسم --</option>';

                data.forEach(function (sec) {

                    const isSelected =
                        String(sec.id) === String(selectedSectionId)
                            ? 'selected'
                            : '';

                    html += `<option value="${sec.id}" ${isSelected}>${sec.name}</option>`;

                });

                section.innerHTML = html;

                if (typeof callback === 'function') {
                    callback();
                }

            })
            .catch(function (error) {

                console.error('Error loading sections:', error);

            });
    }


    if (department && section) {

        // تحميل الأقسام تلقائياً عند فتح صفحة التعديل بناءً على الدائرة الحالية

        const initialDeptId = department.value;

        const initialSectionId = department.dataset.selectedSection;

        if (initialDeptId) {

            loadSections(initialDeptId, initialSectionId);

        }


        department.addEventListener('change', function () {

            loadSections(this.value, null);

        });

    }

});

</script>

@endsection
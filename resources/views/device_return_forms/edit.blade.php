@extends('layouts.main_layout')

@section('title', 'تعديل استمارة إرجاع العهدة')

@section('content')

<style>

    .return-edit {
        direction: rtl;
    }

    .section-card {
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .section-header {
        background: #f8fafc;
        padding: 15px 20px;
        font-weight: 700;
        color: #0d6efd;
        border-bottom: 1px solid #e9ecef;
    }

    .section-body {
        padding: 20px;
    }

    .form-label {
        font-weight: 600;
        color: #495057;
    }

    .signature-preview {
        max-width: 220px;
        max-height: 120px;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 5px;
        background: #fff;
        display: block;
        margin-bottom: 10px;
    }

</style>

<div class="container-fluid return-edit">

    {{-- Header --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-primary text-white
                    d-flex justify-content-between
                    align-items-center">

            <h5 class="mb-0">
                <i class="fas fa-edit me-2"></i>
                تعديل استمارة إرجاع العهدة #{{ $deviceReturnForm->id }}
            </h5>

            <a href="{{ route('device_return_forms.show', $deviceReturnForm) }}"
               class="btn btn-light">

                <i class="fas fa-arrow-right"></i>
                رجوع

            </a>

        </div>

    </div>


    {{-- Validation Errors --}}

    @if($errors->any())

        <div class="alert alert-danger">

            <strong>
                يرجى تصحيح الأخطاء التالية:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <form action="{{ route('device_return_forms.update', $deviceReturnForm) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')


        {{-- بيانات الموظف --}}

        <div class="section-card">

            <div class="section-header">

                <i class="fas fa-user me-1"></i>
                بيانات الموظف

            </div>

            <div class="section-body">

                <div class="row g-4">

                    <div class="col-md-4">

                        <label class="form-label">
                            اسم الموظف
                        </label>

                        <input type="text"
                               name="employee_name"
                               class="form-control"
                               value="{{ old('employee_name', $deviceReturnForm->employee_name) }}">

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            الرقم الوظيفي
                        </label>

                        <input type="text"
                               name="job_number"
                               class="form-control"
                               value="{{ old('job_number', $deviceReturnForm->job_number) }}">

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            الرقم المدني
                        </label>

                        <input type="text"
                               name="civil_number"
                               class="form-control"
                               value="{{ old('civil_number', $deviceReturnForm->civil_number) }}">

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            المسمى الوظيفي
                        </label>

                        <input type="text"
                               name="job_title"
                               class="form-control"
                               value="{{ old('job_title', $deviceReturnForm->job_title) }}">

                    </div>

                </div>

            </div>

        </div>


        {{-- بيانات الإرجاع --}}

        <div class="section-card">

            <div class="section-header">

                <i class="fas fa-undo me-1"></i>
                بيانات الإرجاع

            </div>

            <div class="section-body">

                <div class="row g-4">

                    <div class="col-md-4">

                        <label class="form-label">
                            رقم المراسلة
                        </label>

                        <input type="text"
                               name="correspondence_no"
                               class="form-control"
                               value="{{ old('correspondence_no', $deviceReturnForm->correspondence_no) }}">

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            تاريخ الإرجاع
                        </label>

                        <input type="date"
                               name="form_date"
                               class="form-control"
                               value="{{ old('form_date', $deviceReturnForm->form_date) }}">

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            سبب الإرجاع
                        </label>

                        <select name="return_reason"
                                id="return_reason"
                                class="form-control">

                            <option value="">
                                اختر السبب
                            </option>

                            <option value="resignation"
                                {{ old('return_reason', $deviceReturnForm->return_reason) == 'resignation' ? 'selected' : '' }}>
                                استقالة
                            </option>

                            <option value="end_of_service"
                                {{ old('return_reason', $deviceReturnForm->return_reason) == 'end_of_service' ? 'selected' : '' }}>
                                انتهاء خدمة
                            </option>

                            <option value="transfer"
                                {{ old('return_reason', $deviceReturnForm->return_reason) == 'transfer' ? 'selected' : '' }}>
                                نقل
                            </option>

                            <option value="study_or_long_leave"
                                {{ old('return_reason', $deviceReturnForm->return_reason) == 'study_or_long_leave' ? 'selected' : '' }}>
                                إجازة دراسية / إجازة طويلة
                            </option>

                            <option value="other"
                                {{ old('return_reason', $deviceReturnForm->return_reason) == 'other' ? 'selected' : '' }}>
                                أخرى
                            </option>

                        </select>

                    </div>


                    <div class="col-md-4"
                         id="return_reason_other_container">

                        <label class="form-label">
                            سبب الإرجاع الآخر
                        </label>

                        <input type="text"
                               name="return_reason_other"
                               class="form-control"
                               value="{{ old('return_reason_other', $deviceReturnForm->return_reason_other) }}">

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            الجهة المستلمة
                        </label>

                        <select name="receiving_entity_type"
                                id="receiving_entity_type"
                                class="form-control">

                            <option value="school"
                                {{ old('receiving_entity_type', $deviceReturnForm->receiving_entity_type) == 'school' ? 'selected' : '' }}>
                                مدرسة
                            </option>

                            <option value="department"
                                {{ old('receiving_entity_type', $deviceReturnForm->receiving_entity_type) == 'department' ? 'selected' : '' }}>
                                دائرة / قسم
                            </option>

                        </select>

                    </div>


                    {{-- المدرسة --}}

                    <div class="col-md-4"
                         id="school_container">

                        <label class="form-label">
                            المدرسة
                        </label>

                        <select name="school_id"
                                class="form-select">

                            <option value="">
                                اختر المدرسة
                            </option>

                            @foreach($schools ?? [] as $school)

                                <option value="{{ $school->id }}"
                                    {{ old('school_id', $deviceReturnForm->school_id) == $school->id ? 'selected' : '' }}>

                                    {{ $school->applicant_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- الدائرة --}}

                    <div class="col-md-4"
                         id="department_container">

                        <label class="form-label">
                            الدائرة
                        </label>

                        <select name="department_id"
                                id="department_id"
                                class="form-control">

                            <option value="">
                                اختر الدائرة
                            </option>

                            @foreach($departments ?? [] as $department)

                                <option value="{{ $department->id }}"
                                    {{ old('department_id', $deviceReturnForm->department_id) == $department->id ? 'selected' : '' }}>

                                    {{ $department->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- القسم --}}

                    <div class="col-md-4"
                         id="section_container">

                        <label class="form-label">
                            القسم
                        </label>

                        <select name="section_id"
                                class="form-control">

                            <option value="">
                                اختر القسم
                            </option>

                            @foreach($sections ?? [] as $section)

                                <option value="{{ $section->id }}"
                                    {{ old('section_id', $deviceReturnForm->section_id) == $section->id ? 'selected' : '' }}>

                                    {{ $section->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </div>

        </div>


        {{-- الأجهزة --}}

        <div class="section-card">

            <div class="section-header
                        d-flex justify-content-between
                        align-items-center">

                <div>

                    <i class="fas fa-laptop me-1"></i>
                    الأجهزة المرتجعة

                </div>

                <button type="button"
                        class="btn btn-success btn-sm"
                        id="addItemBtn">

                    <i class="fas fa-plus"></i>
                    إضافة جهاز

                </button>

            </div>


            <div class="section-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle"
                           id="itemsTable">

                        <thead class="table-light">

                            <tr>

                                <th style="width: 50px;">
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
                                    رقم موقع الجهاز
                                </th>

                                <th>
                                    ملاحظات
                                </th>

                                <th style="width: 70px;">
                                    حذف
                                </th>

                            </tr>

                        </thead>


                        <tbody id="itemsBody">

                            @forelse($deviceReturnForm->items as $index => $item)

                                <tr>

                                    <td class="row-number">
                                        {{ $index + 1 }}
                                    </td>


                                    <td>

                                        <select name="items[{{ $index }}][device_type_id]"
                                                class="form-control">

                                            <option value="">
                                                اختر
                                            </option>

                                            @foreach($deviceTypes ?? [] as $deviceType)

                                                <option value="{{ $deviceType->id }}"
                                                    {{ old("items.$index.device_type_id", $item->device_type_id) == $deviceType->id ? 'selected' : '' }}>

                                                    {{ $deviceType->name }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </td>


                                    <td>

                                        <select name="items[{{ $index }}][device_brand_id]"
                                                class="form-control">

                                            <option value="">
                                                اختر
                                            </option>

                                            @foreach($deviceBrands ?? [] as $brand)

                                                <option value="{{ $brand->id }}"
                                                    {{ old("items.$index.device_brand_id", $item->device_brand_id) == $brand->id ? 'selected' : '' }}>

                                                    {{ $brand->name }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </td>


                                    <td>

                                        <select name="items[{{ $index }}][device_model_id]"
                                                class="form-control">

                                            <option value="">
                                                اختر
                                            </option>

                                            @foreach($deviceModels ?? [] as $model)

                                                <option value="{{ $model->id }}"
                                                    {{ old("items.$index.device_model_id", $item->device_model_id) == $model->id ? 'selected' : '' }}>

                                                    {{ $model->name }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </td>


                                    <td>

                                        <input type="text"
                                               name="items[{{ $index }}][serial_number]"
                                               class="form-control"
                                               value="{{ old("items.$index.serial_number", $item->serial_number) }}">

                                    </td>


                                    <td>

                                        <input type="text"
                                               name="items[{{ $index }}][asset_code]"
                                               class="form-control"
                                               value="{{ old("items.$index.asset_code", $item->asset_code) }}">

                                    </td>


                                    <td>

                                        <input type="text"
                                               name="items[{{ $index }}][device_location_number]"
                                               class="form-control"
                                               value="{{ old("items.$index.device_location_number", $item->device_location_number) }}">

                                    </td>


                                    <td>

                                        <input type="text"
                                               name="items[{{ $index }}][notes]"
                                               class="form-control"
                                               value="{{ old("items.$index.notes", $item->notes) }}">

                                    </td>


                                    <td class="text-center">

                                        <button type="button"
                                                class="btn btn-danger btn-sm remove-item">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="9"
                                        class="text-center text-muted">

                                        لا توجد أجهزة، اضغط على إضافة جهاز.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- التواقيع --}}

        <div class="section-card">

            <div class="section-header">

                <i class="fas fa-signature me-1"></i>
                التواقيع

            </div>


            <div class="section-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            توقيع الموظف
                        </label>

                        @if($deviceReturnForm->employee_signature)

                            <img src="{{ Storage::url($deviceReturnForm->employee_signature) }}"
                                 class="signature-preview"
                                 alt="توقيع الموظف">

                            <small class="text-muted d-block mb-2">
                                اختر ملفاً جديداً إذا كنت تريد استبدال التوقيع الحالي.
                            </small>

                        @endif

                        <input type="file"
                               name="employee_signature"
                               class="form-control"
                               accept="image/*">

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            توقيع المستلم
                        </label>

                        @if($deviceReturnForm->received_by_signature)

                            <img src="{{ Storage::url($deviceReturnForm->received_by_signature) }}"
                                 class="signature-preview"
                                 alt="توقيع المستلم">

                            <small class="text-muted d-block mb-2">
                                اختر ملفاً جديداً إذا كنت تريد استبدال التوقيع الحالي.
                            </small>

                        @endif

                        <input type="file"
                               name="received_by_signature"
                               class="form-control"
                               accept="image/*">

                    </div>

                </div>

            </div>

        </div>


        {{-- الملاحظات --}}

        <div class="section-card">

            <div class="section-header">

                <i class="fas fa-sticky-note me-1"></i>
                الملاحظات

            </div>

            <div class="section-body">

                <textarea name="notes"
                          rows="4"
                          class="form-control"
                          placeholder="اكتب الملاحظات هنا...">{{ old('notes', $deviceReturnForm->notes) }}</textarea>

            </div>

        </div>


        {{-- Buttons --}}

        <div class="d-flex justify-content-between mb-5">

            <a href="{{ route('device_return_forms.show', $deviceReturnForm) }}"
               class="btn btn-secondary">

                <i class="fas fa-times"></i>
                إلغاء

            </a>


            <button type="submit"
                    class="btn btn-primary px-5">

                <i class="fas fa-save"></i>
                حفظ التعديلات

            </button>

        </div>

    </form>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const reasonSelect = document.getElementById('return_reason');
    const reasonOtherContainer =
        document.getElementById('return_reason_other_container');

    const entitySelect =
        document.getElementById('receiving_entity_type');

    const schoolContainer =
        document.getElementById('school_container');

    const departmentContainer =
        document.getElementById('department_container');

    const sectionContainer =
        document.getElementById('section_container');


    function toggleReasonOther() {

        if (reasonSelect.value === 'other') {

            reasonOtherContainer.style.display = '';

        } else {

            reasonOtherContainer.style.display = 'none';

        }

    }


    function toggleReceivingEntity() {

        if (entitySelect.value === 'school') {

            schoolContainer.style.display = '';
            departmentContainer.style.display = 'none';
            sectionContainer.style.display = 'none';

        } else {

            schoolContainer.style.display = 'none';
            departmentContainer.style.display = '';
            sectionContainer.style.display = '';

        }

    }


    reasonSelect.addEventListener('change', toggleReasonOther);

    entitySelect.addEventListener('change', toggleReceivingEntity);


    toggleReasonOther();
    toggleReceivingEntity();


    // إضافة جهاز

    const addItemBtn =
        document.getElementById('addItemBtn');

    const itemsBody =
        document.getElementById('itemsBody');


    let itemIndex = {{ $deviceReturnForm->items->count() }};


    addItemBtn.addEventListener('click', function () {

        // حذف رسالة لا توجد أجهزة

        const emptyRow =
            itemsBody.querySelector('td[colspan="9"]');

        if (emptyRow) {
            emptyRow.closest('tr').remove();
        }


        const row = document.createElement('tr');

        row.innerHTML = `

            <td class="row-number"></td>

            <td>
                <select name="items[${itemIndex}][device_type_id]"
                        class="form-select">

                    <option value="">اختر</option>

                    @foreach($deviceTypes ?? [] as $deviceType)

                        <option value="{{ $deviceType->id }}">
                            {{ $deviceType->name }}
                        </option>

                    @endforeach

                </select>
            </td>


            <td>
                <select name="items[${itemIndex}][device_brand_id]"
                        class="form-select">

                    <option value="">اختر</option>

                    @foreach($deviceBrands ?? [] as $brand)

                        <option value="{{ $brand->id }}">
                            {{ $brand->name }}
                        </option>

                    @endforeach

                </select>
            </td>


            <td>
                <select name="items[${itemIndex}][device_model_id]"
                        class="form-select">

                    <option value="">اختر</option>

                    @foreach($deviceModels ?? [] as $model)

                        <option value="{{ $model->id }}">
                            {{ $model->name }}
                        </option>

                    @endforeach

                </select>
            </td>


            <td>
                <input type="text"
                       name="items[${itemIndex}][serial_number]"
                       class="form-control">
            </td>


            <td>
                <input type="text"
                       name="items[${itemIndex}][asset_code]"
                       class="form-control">
            </td>


            <td>
                <input type="text"
                       name="items[${itemIndex}][device_location_number]"
                       class="form-control">
            </td>


            <td>
                <input type="text"
                       name="items[${itemIndex}][notes]"
                       class="form-control">
            </td>


            <td class="text-center">

                <button type="button"
                        class="btn btn-danger btn-sm remove-item">

                    <i class="fas fa-trash"></i>

                </button>

            </td>

        `;


        itemsBody.appendChild(row);

        itemIndex++;

        updateRowNumbers();

    });


    // حذف جهاز

    document.addEventListener('click', function (event) {

        const button =
            event.target.closest('.remove-item');

        if (!button) {
            return;
        }

        button.closest('tr').remove();

        updateRowNumbers();

    });


    function updateRowNumbers() {

        const rows =
            itemsBody.querySelectorAll('tr');

        rows.forEach(function (row, index) {

            const number =
                row.querySelector('.row-number');

            if (number) {
                number.textContent = index + 1;
            }

        });

    }


    updateRowNumbers();

});

</script>

@endsection

@extends('layouts.main_layout')

@section('title', 'تعديل جهاز')

@section('breadcrumb')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0 text-dark">تعديل جهاز</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('devices.index') }}">الأجهزة</a></li>
                    <li class="breadcrumb-item active">تعديل</li>
                </ol>
            </div>

        </div>
    </div>
</div>
@endsection


@section('content')

<div class="col-md-12">

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('devices.update', $device->id) }}"
      method="POST"
      style="width:80%;margin:auto;background:#fff;padding:20px;">
    @csrf
    @method('PUT')

    <div class="card-body">

        {{-- نوع الجهاز --}}
        <div class="form-group">
            <label>نوع الجهاز</label>

            <select name="device_type_id" id="device_type_id" class="form-control">
                <option value="">-- اختر نوع الجهاز --</option>

                @foreach($deviceTypes as $type)
                    <option value="{{ $type->id }}"
                        {{ $device->model->brand->device_type_id == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                @endforeach

            </select>
        </div>


        {{-- العلامة التجارية --}}
        <div class="form-group">
            <label>العلامة التجارية</label>

           <select name="brand_id" id="brand_id" class="form-control">

    <option value="">-- اختر العلامة التجارية --</option>

    @foreach($brands as $brand)

        <option value="{{ $brand->id }}"
            {{ old('brand_id', $device->model->brand_id) == $brand->id ? 'selected' : '' }}>

            {{ $brand->name }}

        </option>

    @endforeach

</select>
        </div>


        {{-- الموديل --}}
        <div class="form-group">
            <label>الموديل</label>

         <select name="device_model_id"
        id="device_model_id"
        class="form-control">

    <option value="">-- اختر الموديل --</option>

    @foreach($models as $model)

        <option value="{{ $model->id }}"
            {{ old('device_model_id', $device->device_model_id) == $model->id ? 'selected' : '' }}>

            {{ $model->name }}

        </option>

    @endforeach

</select>

@error('device_model_id')
    <span class="text-danger">{{ $message }}</span>
@enderror

         
        </div>


        {{-- السيريال --}}
        <div class="form-group">
            <label>الرقم التسلسلي</label>
            <input type="text" name="serial_number"
                   class="form-control"
                   value="{{ old('serial_number', $device->serial_number) }}">
        </div>


        {{-- الحالة --}}
        <div class="form-group">
            <label>الحالة</label>

            <select name="status" class="form-control">
                <option value="active" {{ $device->status == 'active' ? 'selected' : '' }}>نشط</option>
                <option value="damaged" {{ $device->status == 'damaged' ? 'selected' : '' }}>تالف</option>
                <option value="in_repair" {{ $device->status == 'in_repair' ? 'selected' : '' }}>صيانة</option>
                <option value="lost" {{ $device->status == 'lost' ? 'selected' : '' }}>مفقود</option>
            </select>
        </div>


        {{-- ملاحظات --}}
        <div class="form-group">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control">{{ old('notes', $device->notes) }}</textarea>
        </div>


        <div class="text-center">
            <button class="btn btn-primary">تحديث</button>
        </div>

    </div>
</form>

</div>

@endsection


@push('scripts')
<script>

$(function () {

    let currentBrand = "{{ old('brand_id', $device->model->brand_id) }}";
    let currentModel = "{{ old('device_model_id', $device->device_model_id) }}";

    // ============================
    // تغيير نوع الجهاز
    // ============================
    $('#device_type_id').on('change', function () {

        let deviceTypeId = $(this).val();

        $('#brand_id').html('<option value="">-- اختر العلامة التجارية --</option>');
        $('#device_model_id').html('<option value="">-- اختر الموديل --</option>');

        if (!deviceTypeId) return;

        $.ajax({

            url: "{{ url('device-types') }}/" + deviceTypeId + "/brands",
            type: "GET",

            success: function (brands) {

                $.each(brands, function (_, brand) {

                    $('#brand_id').append(
                        `<option value="${brand.id}">
                            ${brand.name}
                        </option>`
                    );

                });

                // عند تغيير نوع الجهاز لا يوجد اختيار سابق
                currentBrand = "";
                currentModel = "";

            },

            error: function (xhr) {
                console.log(xhr.responseText);
            }

        });

    });


    // ============================
    // تغيير العلامة التجارية
    // ============================
    $('#brand_id').on('change', function () {

        let brandId = $(this).val();

        $('#device_model_id').html('<option value="">-- اختر الموديل --</option>');

        if (!brandId) return;

        $.ajax({

            url: "{{ url('device-brands') }}/" + brandId + "/models",
            type: "GET",

            success: function (models) {

                $.each(models, function (_, model) {

                    $('#device_model_id').append(
                        `<option value="${model.id}">
                            ${model.name}
                        </option>`
                    );

                });

            },

            error: function (xhr) {
                console.log(xhr.responseText);
            }

        });

    });

});

</script>
@endpush
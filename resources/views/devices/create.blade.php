@extends('layouts.main_layout')

@section('title', 'إضافة جهاز')

@section('breadcrumb')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0 text-dark">إضافة جهاز</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">إضافة جهاز</li>
                </ol>
            </div>

        </div>
    </div>
</div>
@endsection


@section('content')

<div class="col-md-12">

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('devices.store') }}"
          method="POST"
          style="width:80%; margin:0 auto; background:#fff; padding:20px">

        @csrf

        <div class="card-body">

            {{-- نوع الجهاز --}}
            <div class="form-group">
                <label>نوع الجهاز</label>

                <select name="device_type_id"
                        id="device_type_id"
                        class="form-control">

                    <option value="">-- اختر نوع الجهاز --</option>

                    @foreach($deviceTypes as $type)
                        <option value="{{ $type->id }}">
                            {{ $type->name }}
                        </option>
                    @endforeach

                </select>
            </div>


            {{-- العلامة التجارية --}}
            <div class="form-group">
                <label>العلامة التجارية</label>

                <select name="brand_id"
                        id="brand_id"
                        class="form-control">

                    <option value="">-- اختر العلامة التجارية --</option>

                </select>
            </div>


            {{-- الموديل --}}
            <div class="form-group">
                <label>الموديل</label>

                <select name="device_model_id"
                        id="device_model_id"
                        class="form-control">

                    <option value="">-- اختر الموديل --</option>

                </select>

                @error('device_model_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            {{-- السيريال --}}
            <div class="form-group">
                <label>الرقم التسلسلي</label>

                <input type="text"
                       name="serial_number"
                       class="form-control"
                       value="{{ old('serial_number') }}">
            </div>


            {{-- الحالة --}}
            <div class="form-group">
                <label>الحالة</label>

                <select name="status" class="form-control">

                    <option value="active">نشط</option>
                    <option value="damaged">تالف</option>
                    <option value="in_repair">قيد الصيانة</option>
                    <option value="lost">مفقود</option>

                </select>
            </div>


            {{-- ملاحظات --}}
            <div class="form-group">
                <label>ملاحظات</label>

                <textarea name="notes"
                          class="form-control">{{ old('notes') }}</textarea>
            </div>


            {{-- زر --}}
            <div class="form-group text-center">
                <button class="btn btn-primary">
                    إضافة جهاز
                </button>
            </div>

        </div>

    </form>

</div>

@endsection


@push('scripts')
<script>

$(function () {

    // =====================
    // نوع الجهاز → brands
    // =====================
    $('#device_type_id').on('change', function () {

        let deviceTypeId = $(this).val();

        $('#brand_id').html('<option value="">-- اختر العلامة التجارية --</option>');
        $('#device_model_id').html('<option value="">-- اختر الموديل --</option>');

        if (!deviceTypeId) return;

        let url = "{{ url('device-types') }}/" + deviceTypeId + "/brands";

        $.ajax({
            url: url,
            type: 'GET',
            success: function (brands) {

                $.each(brands, function (_, brand) {

                    $('#brand_id').append(
                        `<option value="${brand.id}">
                            ${brand.name}
                        </option>`
                    );

                });

            },
            error: function (xhr) {
                console.log('Error loading brands:', xhr.responseText);
            }
        });

    });


    // =====================
    // brand → models
    // =====================
    $('#brand_id').on('change', function () {

        let brandId = $(this).val();

        $('#device_model_id').html('<option value="">-- اختر الموديل --</option>');

        if (!brandId) return;

        let url = "{{ url('device-brands') }}/" + brandId + "/models";

        $.ajax({
            url: url,
            type: 'GET',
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
                console.log('Error loading models:', xhr.responseText);
            }
        });

    });

});

</script>
@endpush
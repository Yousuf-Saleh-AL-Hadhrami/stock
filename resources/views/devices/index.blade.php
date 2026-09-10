@extends('layouts.main_layout')

@section('title', 'الأجهزة')


@section('breadcrumb')

    <div class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">

                    <h1 class="m-0 text-dark">
                        الأجهزة
                    </h1>

                </div>

                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item">

                            <a href="{{ route('dashboard') }}">
                                الرئيسية
                            </a>

                        </li>

                        <li class="breadcrumb-item active">
                            الأجهزة
                        </li>

                    </ol>

                </div>

            </div>

        </div>

    </div>

@endsection


@section('content')

<div class="col-12">


    {{-- ========================================================= --}}
    {{-- ALERTS --}}
    {{-- ========================================================= --}}

    @if(Session::has('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="fas fa-check-circle"></i>

            {{ Session::get('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif


    @if(Session::has('info'))

        <div class="alert alert-info alert-dismissible fade show">

            <i class="fas fa-info-circle"></i>

            {{ Session::get('info') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif


    @if(Session::has('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="fas fa-exclamation-circle"></i>

            {{ Session::get('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif



    {{-- ========================================================= --}}
    {{-- MAIN CARD --}}
    {{-- ========================================================= --}}

    <div class="card shadow-sm">


        {{-- ===================================================== --}}
        {{-- HEADER --}}
        {{-- ===================================================== --}}

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-laptop"></i>

                بيانات الأجهزة

            </h3>


            <div class="card-tools">

                @can('devices.create')
                <a href="{{ route('devices.create') }}"
                   class="btn btn-info btn-sm">

                    <i class="fas fa-plus"></i>

                    إضافة جهاز

                </a>
                @endcan

            </div>

        </div>



        {{-- ===================================================== --}}
        {{-- BODY --}}
        {{-- ===================================================== --}}

        <div class="card-body">


            {{-- ================================================= --}}
            {{-- SEARCH --}}
            {{-- ================================================= --}}

            <form method="GET"
                  action="{{ route('devices.index') }}"
                  id="device-search-form">


                <div class="row mb-3">


                    {{-- TYPE --}}

                    <div class="col-md-3 mb-3">

                        <label class="font-weight-bold">

                            نوع الجهاز

                        </label>

                        <select name="device_type_id"
                                id="search_device_type_id"
                                class="form-control">

                            <option value="">

                                -- كل أنواع الأجهزة --

                            </option>

                            @foreach($deviceTypes as $deviceType)

                                <option value="{{ $deviceType->id }}"
                                    {{ request('device_type_id') == $deviceType->id ? 'selected' : '' }}>

                                    {{ $deviceType->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>



                    {{-- BRAND --}}

                    <div class="col-md-3 mb-3">

                        <label class="font-weight-bold">

                            العلامة التجارية

                        </label>

                        <select name="device_brand_id"
                                id="search_device_brand_id"
                                class="form-control"
                                disabled>

                            <option value="">

                                -- اختر نوع الجهاز أولاً --

                            </option>

                        </select>

                        <small id="brands-loading"
                               class="text-primary"
                               style="display:none;">

                            <i class="fas fa-spinner fa-spin"></i>

                            جاري تحميل العلامات التجارية...

                        </small>

                    </div>



                    {{-- MODEL --}}

                    <div class="col-md-3 mb-3">

                        <label class="font-weight-bold">

                            الموديل

                        </label>

                        <select name="device_model_id"
                                id="search_device_model_id"
                                class="form-control"
                                disabled>

                            <option value="">

                                -- اختر العلامة التجارية أولاً --

                            </option>

                        </select>

                        <small id="models-loading"
                               class="text-primary"
                               style="display:none;">

                            <i class="fas fa-spinner fa-spin"></i>

                            جاري تحميل الموديلات...

                        </small>

                    </div>



                    {{-- SERIAL --}}

                    <div class="col-md-3 mb-3">

                        <label class="font-weight-bold">

                            الرقم التسلسلي

                        </label>

                        <input type="text"
                               name="serial"
                               value="{{ request('serial') }}"
                               class="form-control"
                               placeholder="ابحث بالرقم التسلسلي">

                    </div>

                </div>



                {{-- SEARCH BUTTONS --}}

                <div class="row mb-3">

                    <div class="col-12">

                        <button type="submit"
                                class="btn btn-primary btn-sm">

                            <i class="fas fa-search"></i>

                            بحث

                        </button>


                        <a href="{{ route('devices.index') }}"
                           class="btn btn-secondary btn-sm">

                            <i class="fas fa-redo"></i>

                            إعادة ضبط

                        </a>

                    </div>

                </div>

            </form>



            {{-- ================================================= --}}
            {{-- DEVICES --}}
            {{-- ================================================= --}}

            @if($devices->isNotEmpty())


                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover text-center align-middle">


                        <thead class="thead-dark">

                            <tr>

                                <th>#</th>

                                <th>نوع الجهاز</th>

                                <th>العلامة التجارية</th>

                                <th>الموديل</th>

                                <th>Serial</th>

                                <th>الحالة</th>

                                <th>الموقع الحالي</th>

                                <th>آخر حركة</th>

                                <th>تاريخ آخر حركة</th>

                                <th>التحكم</th>

                            </tr>

                        </thead>


                        <tbody>


                        @php

                            $statuses = [

                                'active' => 'نشط',

                                'damaged' => 'تالف',

                                'in_repair' => 'قيد الصيانة',

                                'lost' => 'مفقود',

                            ];


                            $movementTypes = [

                                'store_in' => 'إدخال إلى المخزن',

                                'store_out' => 'إخراج من المخزن',

                                'transfer' => 'نقل إلى مخزن آخر',

                                'install' => 'تركيب على جهاز موظف',

                                'remove' => 'فك من جهاز موظف',

                            ];

                        @endphp



                        @foreach($devices as $device)


                            @php

                                $movement = $device->latestMovement;


                                /*
                                |--------------------------------------------------------------------------
                                | Current Location
                                |--------------------------------------------------------------------------
                                */

                                $currentLocation = 'غير محدد';

                                $locationClass = 'badge-secondary';

                                $hostSerial = null;


                                if ($movement) {

                                    if ($movement->to_warehouse_id) {

                                        $currentLocation =
                                            $movement->toWarehouse->name
                                            ?? 'مخزن غير معروف';

                                        $locationClass =
                                            'badge-success';

                                    }
                                    elseif ($movement->host_serial_number) {

                                        $currentLocation =
                                            'جهاز: ' .
                                            $movement->host_serial_number;

                                        $locationClass =
                                            'badge-primary';

                                        $hostSerial =
                                            $movement->host_serial_number;

                                    }
                                    elseif (
                                        $movement->movement_type === 'store_out'
                                    ) {

                                        $currentLocation =
                                            'خارج المخزن';

                                        $locationClass =
                                            'badge-warning';

                                    }

                                }

                            @endphp



                            <tr>


                                {{-- NUMBER --}}

                                <td>

                                    {{
                                        ($devices->currentPage() - 1)
                                        * $devices->perPage()
                                        + $loop->iteration
                                    }}

                                </td>



                                {{-- TYPE --}}

                                <td>

                                    {{
                                        optional(
                                            $device->model?->brand?->deviceType
                                        )->name ?? '-'
                                    }}

                                </td>



                                {{-- BRAND --}}

                                <td>

                                    {{
                                        optional(
                                            $device->model?->brand
                                        )->name ?? '-'
                                    }}

                                </td>



                                {{-- MODEL --}}

                                <td>

                                    {{
                                        optional($device->model)->name
                                        ?? '-'
                                    }}

                                </td>



                                {{-- SERIAL --}}

                                <td>

                                    <span class="font-weight-bold">

                                        {{ $device->serial_number ?? '-' }}

                                    </span>

                                </td>



                                {{-- STATUS --}}

                                <td>

                                    <span class="badge

                                        @if($device->status == 'active')
                                            badge-success

                                        @elseif($device->status == 'damaged')
                                            badge-danger

                                        @elseif($device->status == 'in_repair')
                                            badge-warning

                                        @else
                                            badge-secondary
                                        @endif
                                    ">

                                        {{
                                            $statuses[$device->status]
                                            ?? $device->status
                                        }}

                                    </span>

                                </td>



                                {{-- CURRENT LOCATION --}}

                                <td>

                                    <span class="badge {{ $locationClass }}">

                                        @if($movement && $movement->to_warehouse_id)

                                            <i class="fas fa-warehouse"></i>

                                        @elseif($movement && $movement->host_serial_number)

                                            <i class="fas fa-desktop"></i>

                                        @else

                                            <i class="fas fa-question"></i>

                                        @endif


                                        {{ $currentLocation }}

                                    </span>

                                </td>



                                {{-- LAST MOVEMENT --}}

                                <td>

                                    @if($movement)

                                        <span class="badge badge-info">

                                            {{
                                                $movementTypes[
                                                    $movement->movement_type
                                                ]
                                                ?? $movement->movement_type
                                            }}

                                        </span>

                                    @else

                                        <span class="text-muted">

                                            لا توجد حركة

                                        </span>

                                    @endif

                                </td>



                                {{-- LAST MOVEMENT DATE --}}

                                <td>

                                    @if($movement)

                                        <span title="{{ $movement->moved_at }}">

                                            {{
                                                $movement->moved_at
                                                    ->locale('ar')
                                                    ->diffForHumans()
                                            }}

                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>



                                {{-- ACTIONS --}}

                                <td>

                                    {{-- MOVE --}}

                                    @can('devices.move')

                                    <button type="button"
                                            class="btn btn-warning btn-sm move-device-btn"
                                            data-toggle="modal"
                                            data-target="#moveDeviceModal"

                                            data-device-id="{{ $device->id }}"

                                            data-device-name="{{ optional($device->model)->name }}"

                                            data-device-serial="{{ $device->serial_number }}"

                                            title="نقل جهاز">

                                        <i class="fas fa-exchange-alt"></i>

                                    </button>

                                    @endcan


                                    @can('devices.timeline')

                                    {{-- TIMELINE --}}

                                    <a href="{{ route('devices.timeline', $device->id) }}"
                                       class="btn btn-info btn-sm"
                                       title="سجل حركات الجهاز">

                                        <i class="fas fa-history"></i>

                                    </a>

                                @endcan



                                    {{-- EDIT --}}

                                    @can('devices.edit')

                                    <a href="{{ route('devices.edit', $device->id) }}"
                                       class="btn btn-primary btn-sm"
                                       title="تعديل">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                   @endcan

                                    {{-- DELETE --}}

                                    @can('devices.delete')


                                    <form action="{{ route('devices.destroy', $device->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                title="حذف"
                                                onclick="return confirm('هل أنت متأكد من حذف الجهاز؟')">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                    @endcan

                                </td>

                            </tr>


                        @endforeach


                        </tbody>

                    </table>

                </div>



                {{-- PAGINATION --}}

                <div class="d-flex justify-content-center mt-3">

                    {{ $devices->links() }}

                </div>


            @else

                <div class="alert alert-warning text-center">

                    <i class="fas fa-info-circle"></i>

                    لا توجد أجهزة مطابقة للبحث

                </div>

            @endif

        </div>

    </div>

</div>



{{-- ========================================================= --}}
{{-- MOVE DEVICE MODAL --}}
{{-- ========================================================= --}}

<div class="modal fade"
     id="moveDeviceModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">

    <div class="modal-dialog modal-lg"
         role="document">

        <div class="modal-content">


            {{-- HEADER --}}

            <div class="modal-header bg-warning">

                <h5 class="modal-title">

                    <i class="fas fa-exchange-alt"></i>

                    تسجيل حركة الجهاز

                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>



            {{-- FORM --}}

            <form method="POST"
                  action="{{ route('devices.move') }}"
                  id="moveDeviceForm">

                @csrf


                <div class="modal-body">


                    <input type="hidden"
                           name="device_id"
                           id="move_device_id">



                    {{-- DEVICE INFO --}}

                    <div class="alert alert-light border">

                        <div class="row">

                            <div class="col-md-6">

                                <strong>
                                    الجهاز:
                                </strong>

                                <span id="move_device_name">
                                    -
                                </span>

                            </div>


                            <div class="col-md-6">

                                <strong>
                                    Serial:
                                </strong>

                                <span id="move_device_serial">
                                    -
                                </span>

                            </div>

                        </div>

                    </div>



                    {{-- MOVEMENT TYPE --}}

                    <div class="form-group">

                        <label>

                            نوع العملية

                            <span class="text-danger">*</span>

                        </label>

                        <select name="movement_type"
                                id="movement_type"
                                class="form-control"
                                required>

                            <option value="">

                                -- اختر العملية --

                            </option>

                            <option value="store_in">

                                إدخال إلى المخزن

                            </option>

                            <option value="store_out">

                                إخراج من المخزن

                            </option>

                            <option value="transfer">

                                نقل إلى مخزن آخر

                            </option>

                            <option value="install">

                                تركيب على جهاز موظف

                            </option>

                            <option value="remove">

                                فك من جهاز موظف

                            </option>

                        </select>

                    </div>



                    {{-- WAREHOUSE --}}

                    <div class="form-group"
                         id="warehouse_group"
                         style="display:none;">

                        <label>

                            المخزن

                            <span class="text-danger">*</span>

                        </label>

                        <select name="warehouse_id"
                                id="warehouse_id"
                                class="form-control">

                            <option value="">

                                -- اختر المخزن --

                            </option>

                            @foreach($warehouses as $warehouse)

                                <option value="{{ $warehouse->id }}">

                                    {{ $warehouse->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>



                    {{-- HOST --}}

                    <div class="form-group"
                         id="host_serial_group"
                         style="display:none;">

                        <label>

                            Serial الجهاز المضيف

                            <span class="text-danger">*</span>

                        </label>

                        <input type="text"
                               name="host_serial_number"
                               id="host_serial_number"
                               class="form-control"
                               placeholder="مثال: PC-123456">

                        <small class="form-text text-muted">

                            أدخل Serial الكمبيوتر الذي تم تركيب الجهاز عليه.

                        </small>

                    </div>



                    {{-- NOTES --}}

                    <div class="form-group">

                        <label>

                            ملاحظات

                        </label>

                        <textarea name="notes"
                                  class="form-control"
                                  rows="3"
                                  placeholder="ملاحظات الحركة"></textarea>

                    </div>

                </div>



                {{-- FOOTER --}}

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">

                        إلغاء

                    </button>

                    <button type="submit"
                            class="btn btn-warning">

                        <i class="fas fa-save"></i>

                        حفظ الحركة

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection



@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {


    /*
    |--------------------------------------------------------------------------
    | SEARCH FILTERS
    |--------------------------------------------------------------------------
    */

    const typeSelect =
        document.getElementById('search_device_type_id');

    const brandSelect =
        document.getElementById('search_device_brand_id');

    const modelSelect =
        document.getElementById('search_device_model_id');

    const brandsLoading =
        document.getElementById('brands-loading');

    const modelsLoading =
        document.getElementById('models-loading');


    const selectedBrand =
        @json(request('device_brand_id'));

    const selectedModel =
        @json(request('device_model_id'));


    function resetBrands()
    {
        brandSelect.innerHTML = `
            <option value="">
                -- اختر العلامة التجارية --
            </option>
        `;

        brandSelect.disabled = true;
    }


    function resetModels()
    {
        modelSelect.innerHTML = `
            <option value="">
                -- اختر الموديل --
            </option>
        `;

        modelSelect.disabled = true;
    }


    async function loadBrands(
        deviceTypeId,
        selectedBrandId = null
    )
    {

        resetBrands();
        resetModels();

        if (!deviceTypeId) {
            return;
        }

        brandsLoading.style.display = 'block';

        try {

            const response =
                await fetch(
                    `/device-types/${deviceTypeId}/brands`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );


            if (!response.ok) {
                throw new Error('Failed to load brands');
            }


            const brands =
                await response.json();


            brands.forEach(function (brand) {

                const option =
                    document.createElement('option');

                option.value =
                    brand.id;

                option.textContent =
                    brand.name;


                if (
                    selectedBrandId &&
                    String(selectedBrandId) ===
                    String(brand.id)
                ) {

                    option.selected = true;

                }

                brandSelect.appendChild(option);

            });


            brandSelect.disabled = false;


            if (selectedBrandId) {

                await loadModels(
                    selectedBrandId,
                    selectedModel
                );

            }

        }
        catch (error) {

            console.error(error);

            resetBrands();

        }
        finally {

            brandsLoading.style.display = 'none';

        }

    }


    async function loadModels(
        brandId,
        selectedModelId = null
    )
    {

        resetModels();

        if (!brandId) {
            return;
        }

        modelsLoading.style.display = 'block';

        try {

            const response =
                await fetch(
                    `/device-brands/${brandId}/models`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );


            if (!response.ok) {
                throw new Error('Failed to load models');
            }


            const models =
                await response.json();


            models.forEach(function (model) {

                const option =
                    document.createElement('option');

                option.value =
                    model.id;

                option.textContent =
                    model.name;


                if (
                    selectedModelId &&
                    String(selectedModelId) ===
                    String(model.id)
                ) {

                    option.selected = true;

                }

                modelSelect.appendChild(option);

            });


            modelSelect.disabled = false;

        }
        catch (error) {

            console.error(error);

            resetModels();

        }
        finally {

            modelsLoading.style.display = 'none';

        }

    }


    if (typeSelect) {

        typeSelect.addEventListener(
            'change',
            function () {

                loadBrands(this.value);

            }
        );

    }


    if (brandSelect) {

        brandSelect.addEventListener(
            'change',
            function () {

                loadModels(this.value);

            }
        );

    }


    if (
        typeSelect &&
        typeSelect.value
    ) {

        loadBrands(
            typeSelect.value,
            selectedBrand
        );

    }
    else {

        resetBrands();
        resetModels();

    }



    /*
    |--------------------------------------------------------------------------
    | MOVE DEVICE MODAL
    |--------------------------------------------------------------------------
    */

    const moveDeviceButtons =
        document.querySelectorAll('.move-device-btn');

    const moveDeviceId =
        document.getElementById('move_device_id');

    const moveDeviceName =
        document.getElementById('move_device_name');

    const moveDeviceSerial =
        document.getElementById('move_device_serial');

    const movementType =
        document.getElementById('movement_type');

    const warehouseGroup =
        document.getElementById('warehouse_group');

    const warehouseSelect =
        document.getElementById('warehouse_id');

    const hostSerialGroup =
        document.getElementById('host_serial_group');

    const hostSerialInput =
        document.getElementById('host_serial_number');


    /*
    |--------------------------------------------------------------------------
    | OPEN MOVE MODAL
    |--------------------------------------------------------------------------
    */

    moveDeviceButtons.forEach(function (button) {

        button.addEventListener(
            'click',
            function () {

                moveDeviceId.value =
                    this.dataset.deviceId;

                moveDeviceName.textContent =
                    this.dataset.deviceName || '-';

                moveDeviceSerial.textContent =
                    this.dataset.deviceSerial || '-';


                movementType.value = '';

                warehouseSelect.value = '';

                hostSerialInput.value = '';


                warehouseGroup.style.display =
                    'none';

                hostSerialGroup.style.display =
                    'none';


                warehouseSelect.required =
                    false;

                hostSerialInput.required =
                    false;

            }
        );

    });


    /*
    |--------------------------------------------------------------------------
    | MOVEMENT TYPE
    |--------------------------------------------------------------------------
    */

    movementType.addEventListener(
        'change',
        function () {

            const type =
                this.value;


            warehouseGroup.style.display =
                'none';

            hostSerialGroup.style.display =
                'none';


            warehouseSelect.required =
                false;

            hostSerialInput.required =
                false;


            if (
                type === 'store_in' ||
                type === 'store_out' ||
                type === 'transfer'
            ) {

                warehouseGroup.style.display =
                    'block';

                warehouseSelect.required =
                    true;

            }


            if (
                type === 'install' ||
                type === 'remove'
            ) {

                hostSerialGroup.style.display =
                    'block';

                hostSerialInput.required =
                    true;

            }

        }
    );

});

</script>

@endpush

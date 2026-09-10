@extends('layouts.main_layout')

@section('title', 'سجل حركة الجهاز')

@section('breadcrumb')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        <i class="fas fa-history"></i>
                        سجل حركة الجهاز
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">الرئيسية</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('devices.index') }}">الأجهزة</a>
                        </li>

                        <li class="breadcrumb-item active">
                            سجل الحركة
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('content')

<div class="container-fluid">

    {{-- ========================================================= --}}
    {{-- BACK --}}
    {{-- ========================================================= --}}

    <div class="mb-3">

        <a href="{{ route('devices.index') }}"
           class="btn btn-secondary btn-sm">

            <i class="fas fa-arrow-right"></i>

            العودة إلى الأجهزة

        </a>

    </div>


    {{-- ========================================================= --}}
    {{-- DEVICE INFORMATION --}}
    {{-- ========================================================= --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary">

            <h3 class="card-title text-white">

                <i class="fas fa-laptop"></i>

                معلومات الجهاز

            </h3>

        </div>


        <div class="card-body">

            <div class="row">

                <div class="col-md-3 mb-3">

                    <label class="font-weight-bold">
                        نوع الجهاز
                    </label>

                    <div class="form-control bg-light">

                        {{ optional($device->model?->brand?->deviceType)->name ?? '-' }}

                    </div>

                </div>


                <div class="col-md-3 mb-3">

                    <label class="font-weight-bold">
                        العلامة التجارية
                    </label>

                    <div class="form-control bg-light">

                        {{ optional($device->model?->brand)->name ?? '-' }}

                    </div>

                </div>


                <div class="col-md-3 mb-3">

                    <label class="font-weight-bold">
                        الموديل
                    </label>

                    <div class="form-control bg-light">

                        {{ optional($device->model)->name ?? '-' }}

                    </div>

                </div>


                <div class="col-md-3 mb-3">

                    <label class="font-weight-bold">
                        الرقم التسلسلي
                    </label>

                    <div class="form-control bg-light">

                        {{ $device->serial_number ?? '-' }}

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- CURRENT LOCATION --}}
    {{-- ========================================================= --}}

    @php

        $lastMovement = $device->movements
            ->sortByDesc('moved_at')
            ->first();

        $currentWarehouse = $lastMovement?->toWarehouse;

        $currentHost = $lastMovement?->host_serial_number;

    @endphp


    <div class="card shadow-sm mb-4">

        <div class="card-header bg-info">

            <h3 class="card-title text-white">

                <i class="fas fa-map-marker-alt"></i>

                الموقع الحالي للجهاز

            </h3>

        </div>


        <div class="card-body">

            @if($lastMovement)

                <div class="row">

                    {{-- CURRENT LOCATION --}}

                    <div class="col-md-4 mb-3">

                        <div class="info-box shadow-sm">

                            <span class="info-box-icon bg-primary">

                                @if($currentHost)

                                    <i class="fas fa-desktop"></i>

                                @elseif($currentWarehouse)

                                    <i class="fas fa-warehouse"></i>

                                @else

                                    <i class="fas fa-question"></i>

                                @endif

                            </span>


                            <div class="info-box-content">

                                <span class="info-box-text">
                                    الموقع الحالي
                                </span>


                                @if($currentHost)

                                    <span class="info-box-number">
                                        جهاز موظف
                                    </span>

                                    <small>
                                        Serial:
                                        {{ $currentHost }}
                                    </small>

                                @elseif($currentWarehouse)

                                    <span class="info-box-number">

                                        {{ $currentWarehouse->name }}

                                    </span>

                                    <small>
                                        المخزن الحالي
                                    </small>

                                @else

                                    <span class="info-box-number">
                                        غير محدد
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- LAST MOVEMENT --}}

                    <div class="col-md-4 mb-3">

                        <div class="info-box shadow-sm">

                            <span class="info-box-icon bg-warning">

                                <i class="fas fa-exchange-alt"></i>

                            </span>


                            <div class="info-box-content">

                                <span class="info-box-text">
                                    آخر حركة
                                </span>

                                <span class="info-box-number">

                                    @switch($lastMovement->movement_type)

                                        @case('store_in')
                                            إدخال إلى المخزن
                                            @break

                                        @case('store_out')
                                            إخراج من المخزن
                                            @break

                                        @case('transfer')
                                            نقل بين المخازن
                                            @break

                                        @case('install')
                                            تركيب على جهاز
                                            @break

                                        @case('remove')
                                            فك من جهاز
                                            @break

                                        @default
                                            غير معروف

                                    @endswitch

                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- LAST MOVEMENT DATE --}}

                    <div class="col-md-4 mb-3">

                        <div class="info-box shadow-sm">

                            <span class="info-box-icon bg-success">

                                <i class="far fa-clock"></i>

                            </span>


                            <div class="info-box-content">

                                <span class="info-box-text">
                                    تاريخ آخر حركة
                                </span>

                                <span class="info-box-number">

                                    {{ $lastMovement->moved_at?->locale('ar')->diffForHumans() ?? '-' }}

                                </span>

                                <small>

                                    {{ $lastMovement->moved_at?->format('Y-m-d H:i') ?? '-' }}

                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            @else

                <div class="alert alert-warning text-center mb-0">

                    <i class="fas fa-info-circle"></i>

                    لا توجد أي حركة مسجلة لهذا الجهاز حتى الآن.

                </div>

            @endif

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- MOVEMENT TIMELINE --}}
    {{-- ========================================================= --}}

    <div class="card shadow-sm">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-stream"></i>

                سجل حركات الجهاز

            </h3>


            <div class="card-tools">

                <span class="badge badge-primary">

                    {{ $device->movements->count() }}

                    حركة

                </span>

            </div>

        </div>


        <div class="card-body">

            @if($device->movements->count())

                <div class="timeline">


                    {{-- ================================================= --}}
                    {{-- DEVICE CREATED --}}
                    {{-- ================================================= --}}

                    <div>

                        <i class="fas fa-plus bg-success"></i>

                        <div class="timeline-item">

                            <span class="time">

                                <i class="far fa-clock"></i>

                                {{ $device->created_at?->locale('ar')->diffForHumans() }}

                            </span>


                            <h3 class="timeline-header">

                                تسجيل الجهاز

                            </h3>


                            <div class="timeline-body">

                                تم تسجيل الجهاز في النظام.

                                <br>

                                <strong>
                                    Serial:
                                </strong>

                                {{ $device->serial_number ?? '-' }}

                            </div>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- MOVEMENTS --}}
                    {{-- ================================================= --}}

                    @foreach($device->movements as $movement)

                        @php

                            $labels = [
                                'store_in'  => 'إدخال إلى المخزن',
                                'store_out' => 'إخراج من المخزن',
                                'transfer'  => 'نقل بين المخازن',
                                'install'   => 'تركيب على جهاز',
                                'remove'    => 'فك من جهاز',
                            ];

                            $icons = [
                                'store_in'  => 'fa-arrow-down',
                                'store_out' => 'fa-arrow-up',
                                'transfer'  => 'fa-exchange-alt',
                                'install'   => 'fa-desktop',
                                'remove'    => 'fa-unlink',
                            ];

                            $colors = [
                                'store_in'  => 'success',
                                'store_out' => 'danger',
                                'transfer'  => 'warning',
                                'install'   => 'primary',
                                'remove'    => 'secondary',
                            ];

                            $label = $labels[$movement->movement_type]
                                ?? $movement->movement_type;

                            $icon = $icons[$movement->movement_type]
                                ?? 'fa-exchange-alt';

                            $color = $colors[$movement->movement_type]
                                ?? 'info';

                        @endphp


                        <div>

                            <i class="fas {{ $icon }} bg-{{ $color }}"></i>


                            <div class="timeline-item">


                                {{-- DATE --}}

                                <span class="time">

                                    <i class="far fa-clock"></i>

                                    {{ $movement->moved_at?->locale('ar')->diffForHumans() ?? '-' }}

                                </span>


                                {{-- TITLE --}}

                                <h3 class="timeline-header">

                                    <span class="badge badge-{{ $color }}">

                                        {{ $label }}

                                    </span>

                                </h3>


                                {{-- BODY --}}

                                <div class="timeline-body">

                                    <div class="row">


                                        {{-- FROM WAREHOUSE --}}

                                        <div class="col-md-6 mb-3">

                                            <strong>

                                                <i class="fas fa-sign-out-alt text-danger"></i>

                                                من:

                                            </strong>


                                            @if($movement->fromWarehouse)

                                                <span class="badge badge-light border">

                                                    <i class="fas fa-warehouse"></i>

                                                    {{ $movement->fromWarehouse->name }}

                                                </span>

                                            @elseif(
                                                $movement->movement_type === 'remove'
                                                && $movement->host_serial_number
                                            )

                                                <span class="badge badge-light border">

                                                    <i class="fas fa-desktop"></i>

                                                    جهاز:

                                                    {{ $movement->host_serial_number }}

                                                </span>

                                            @else

                                                <span class="text-muted">
                                                    -
                                                </span>

                                            @endif

                                        </div>


                                        {{-- TO WAREHOUSE --}}

                                        <div class="col-md-6 mb-3">

                                            <strong>

                                                <i class="fas fa-sign-in-alt text-success"></i>

                                                إلى:

                                            </strong>


                                            @if($movement->toWarehouse)

                                                <span class="badge badge-light border">

                                                    <i class="fas fa-warehouse"></i>

                                                    {{ $movement->toWarehouse->name }}

                                                </span>

                                            @elseif(
                                                $movement->movement_type === 'install'
                                                && $movement->host_serial_number
                                            )

                                                <span class="badge badge-light border">

                                                    <i class="fas fa-desktop"></i>

                                                    جهاز:

                                                    {{ $movement->host_serial_number }}

                                                </span>

                                            @else

                                                <span class="text-muted">
                                                    -
                                                </span>

                                            @endif

                                        </div>


                                        {{-- HOST SERIAL --}}

                                        @if($movement->host_serial_number)

                                            <div class="col-md-6 mb-3">

                                                <strong>

                                                    <i class="fas fa-desktop text-primary"></i>

                                                    الجهاز المضيف:

                                                </strong>

                                                <span class="badge badge-primary">

                                                    {{ $movement->host_serial_number }}

                                                </span>

                                            </div>

                                        @endif


                                        {{-- DATE --}}

                                        <div class="col-md-6 mb-3">

                                            <strong>

                                                <i class="far fa-calendar-alt"></i>

                                                التاريخ:

                                            </strong>

                                            {{ $movement->moved_at?->format('Y-m-d H:i') ?? '-' }}

                                        </div>


                                        {{-- NOTES --}}

                                        @if($movement->notes)

                                            <div class="col-12">

                                                <div class="alert alert-light border mb-0">

                                                    <strong>

                                                        <i class="fas fa-sticky-note"></i>

                                                        ملاحظات:

                                                    </strong>

                                                    <br>

                                                    {{ $movement->notes }}

                                                </div>

                                            </div>

                                        @endif


                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach


                    {{-- END --}}

                    <div>

                        <i class="fas fa-flag-checkered bg-secondary"></i>

                    </div>


                </div>

            @else

                <div class="text-center py-5">

                    <i class="fas fa-history fa-3x text-muted mb-3"></i>

                    <h5>
                        لا توجد حركات
                    </h5>

                    <p class="text-muted">

                        لم يتم تسجيل أي حركة لهذا الجهاز حتى الآن.

                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

.timeline {
    position: relative;
    margin: 0;
    padding: 0;
}

.timeline::before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    left: 31px;
    width: 4px;
    background: #dee2e6;
}

.timeline > div {
    position: relative;
    margin-bottom: 25px;
}

.timeline > div > i {
    position: absolute;
    left: 15px;
    top: 0;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    color: #fff;
    text-align: center;
    line-height: 35px;
    z-index: 2;
}

.timeline-item {
    margin-left: 65px;
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    box-shadow: 0 1px 3px rgba(0,0,0,.05);
}

.timeline-item .time {
    float: right;
    color: #6c757d;
    padding: 10px 15px;
    font-size: 13px;
}

.timeline-header {
    margin: 0;
    padding: 12px 15px;
    border-bottom: 1px solid #dee2e6;
    font-size: 16px;
    font-weight: 600;
}

.timeline-body {
    padding: 15px;
}

.info-box {
    min-height: 90px;
}

@media (max-width: 767px) {

    .timeline::before {
        left: 20px;
    }

    .timeline > div > i {
        left: 3px;
    }

    .timeline-item {
        margin-left: 50px;
    }

}

</style>

@endpush

@extends('layouts.main_layout')

@section('title')
    الصفحة الرئيسية
@endsection

@section('breadcrumb')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">الرئيسية</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                        <li class="breadcrumb-item active">عرض</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <style>
        .dashboard-card {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
            transition: .25s ease-in-out;
        }

        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
        }

        .stat-box {
            border-radius: 18px;
            color: #fff;
            padding: 22px;
            min-height: 132px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .10);
        }

        .stat-box .stat-icon {
            position: absolute;
            left: 18px;
            top: 18px;
            font-size: 54px;
            opacity: .22;
        }

        .stat-title {
            font-size: 15px;
            margin-bottom: 8px;
            opacity: .95;
        }

        .stat-number {
            font-size: 34px;
            font-weight: 800;
            line-height: 1;
        }

        .stat-desc {
            font-size: 13px;
            margin-top: 10px;
            opacity: .9;
        }

        .bg-gradient-primary-custom {
            background: linear-gradient(135deg, #2563eb, #1e40af);
        }

        .bg-gradient-success-custom {
            background: linear-gradient(135deg, #16a34a, #166534);
        }

        .bg-gradient-warning-custom {
            background: linear-gradient(135deg, #f59e0b, #b45309);
        }

        .bg-gradient-danger-custom {
            background: linear-gradient(135deg, #dc2626, #991b1b);
        }

        .bg-gradient-info-custom {
            background: linear-gradient(135deg, #0891b2, #155e75);
        }

        .bg-gradient-purple-custom {
            background: linear-gradient(135deg, #7c3aed, #4c1d95);
        }

        .dashboard-section-title {
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 15px;
        }

        .table thead th {
            font-size: 13px;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .badge-status {
            padding: 7px 12px;
            border-radius: 30px;
            font-weight: 600;
        }

        .quick-link-card {
            display: block;
            text-decoration: none !important;
            color: inherit;
        }

        .quick-link-card:hover {
            color: inherit;
        }

        .mini-stat {
            border-radius: 16px;
            background: #fff;
            padding: 18px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .06);
            border-right: 5px solid #2563eb;
        }

        .mini-stat h6 {
            margin: 0;
            color: #6b7280;
            font-size: 13px;
        }

        .mini-stat h3 {
            margin: 8px 0 0;
            font-weight: 800;
            color: #111827;
        }

        .progress {
            height: 9px;
            border-radius: 20px;
        }
    </style>

    @php
        $receivedPercentage = $totalOrders > 0 ? round(($receivedOrders / $totalOrders) * 100, 1) : 0;
        $notReceivedPercentage = $totalOrders > 0 ? round(($notReceivedOrders / $totalOrders) * 100, 1) : 0;

        function arabicRequestType($type)
        {
            return $type === 'new' ? 'طلب جديد' : 'استبدال';
        }

        function arabicReceivedStatus($status)
        {
            return $status === 'received' ? 'مستلم' : 'غير مستلم';
        }

        function arabicDeviceStatus($status)
        {
            return match ($status) {
                'active' => 'نشط',
                'damaged' => 'تالف',
                'in_repair' => 'قيد الصيانة',
                'lost' => 'مفقود',
                default => $status,
            };
        }

        function statusBadgeClass($status)
        {
            return match ($status) {
                'received', 'active' => 'badge-success',
                'not received' => 'badge-warning',
                'damaged', 'lost' => 'badge-danger',
                'in_repair' => 'badge-info',
                default => 'badge-secondary',
            };
        }
    @endphp

    <div class="container-fluid">

        {{-- ترحيب --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="card dashboard-card">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1 font-weight-bold">
                                مرحباً بك في لوحة إدارة مخزون الأجهزة، <span class="text-success">
                                    {{ auth()->user()->fname . ' '. auth()->user()->tname   }}! </span>
                            </h4>
                            <p class="mb-0 text-muted">
                                ملخص سريع لحالة الأجهزة والطلبات والمخازن داخل النظام.
                            </p>
                        </div>

                        <div class="text-muted mt-3 mt-md-0">
                            <i class="far fa-calendar-alt"></i>
                            {{ now()->format('Y-m-d') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- كروت الإحصائيات الرئيسية --}}
        <div class="row">

            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="stat-box bg-gradient-primary-custom">
                    <i class="fas fa-laptop stat-icon"></i>
                    <div class="stat-title">إجمالي الأجهزة</div>
                    <div class="stat-number">{{ number_format($totalDevices) }}</div>
                    <div class="stat-desc">الأجهزة المسجلة في النظام</div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="stat-box bg-gradient-success-custom">
                    <i class="fas fa-clipboard-list stat-icon"></i>
                    <div class="stat-title">إجمالي الطلبات</div>
                    <div class="stat-number">{{ number_format($totalOrders) }}</div>
                    <div class="stat-desc">
                        موظفين: {{ number_format($employeeOrdersTotal) }}
                        |
                        مدارس: {{ number_format($schoolOrdersTotal) }}
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="stat-box bg-gradient-warning-custom">
                    <i class="fas fa-clock stat-icon"></i>
                    <div class="stat-title">طلبات غير مستلمة</div>
                    <div class="stat-number">{{ number_format($notReceivedOrders) }}</div>
                    <div class="stat-desc">{{ $notReceivedPercentage }}% من إجمالي الطلبات</div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="stat-box bg-gradient-info-custom">
                    <i class="fas fa-warehouse stat-icon"></i>
                    <div class="stat-title">المخازن النشطة</div>
                    <div class="stat-number">{{ number_format($activeWarehouses) }}</div>
                    <div class="stat-desc">من أصل {{ number_format($totalWarehouses) }} مخزن</div>
                </div>
            </div>

        </div>

        {{-- إحصائيات فرعية --}}
        <div class="row mb-3">

            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="mini-stat">
                    <h6>أنواع الأجهزة</h6>
                    <h3>{{ number_format($totalDeviceTypes) }}</h3>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="mini-stat" style="border-right-color:#16a34a;">
                    <h6>الطرازات</h6>
                    <h3>{{ number_format($totalBrands) }}</h3>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="mini-stat" style="border-right-color:#7c3aed;">
                    <h6>الموديلات</h6>
                    <h3>{{ number_format($totalModels) }}</h3>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="mini-stat" style="border-right-color:#f59e0b;">
                    <h6>المدارس</h6>
                    <h3>{{ number_format($totalSchools) }}</h3>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="mini-stat" style="border-right-color:#0891b2;">
                    <h6>الدوائر</h6>
                    <h3>{{ number_format($totalDepartments) }}</h3>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="mini-stat" style="border-right-color:#dc2626;">
                    <h6>المستخدمون النشطون</h6>
                    <h3>{{ number_format($activeUsers) }}</h3>
                </div>
            </div>

        </div>

        <div class="row">

            {{-- حالة الطلبات --}}
            <div class="col-lg-4 col-md-12 mb-3">
                <div class="card dashboard-card h-100">
                    <div class="card-header bg-white">
                        <h5 class="dashboard-section-title mb-0">
                            <i class="fas fa-chart-pie text-primary"></i>
                            حالة الطلبات
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span>مستلمة</span>
                                <strong>{{ $receivedPercentage }}%</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: {{ $receivedPercentage }}%"></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span>غير مستلمة</span>
                                <strong>{{ $notReceivedPercentage }}%</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: {{ $notReceivedPercentage }}%"></div>
                            </div>
                        </div>

                        <div class="row text-center mt-4">
                            <div class="col-6">
                                <h3 class="font-weight-bold text-success">{{ number_format($receivedOrders) }}</h3>
                                <span class="text-muted">طلبات مستلمة</span>
                            </div>
                            <div class="col-6">
                                <h3 class="font-weight-bold text-warning">{{ number_format($notReceivedOrders) }}</h3>
                                <span class="text-muted">غير مستلمة</span>
                            </div>
                        </div>

                        <hr>

                        <div class="row text-center">
                            <div class="col-6">
                                <h4 class="font-weight-bold text-primary">{{ number_format($newOrders) }}</h4>
                                <span class="text-muted">طلبات جديدة</span>
                            </div>
                            <div class="col-6">
                                <h4 class="font-weight-bold text-danger">{{ number_format($replaceOrders) }}</h4>
                                <span class="text-muted">طلبات استبدال</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- حالة الأجهزة --}}
            <div class="col-lg-4 col-md-12 mb-3">
                <div class="card dashboard-card h-100">
                    <div class="card-header bg-white">
                        <h5 class="dashboard-section-title mb-0">
                            <i class="fas fa-tools text-success"></i>
                            حالة الأجهزة
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span>
                                <i class="fas fa-check-circle text-success"></i>
                                نشطة
                            </span>
                            <span class="badge badge-success badge-status">
                                {{ number_format($devicesByStatus['active']) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span>
                                <i class="fas fa-exclamation-triangle text-danger"></i>
                                تالفة
                            </span>
                            <span class="badge badge-danger badge-status">
                                {{ number_format($devicesByStatus['damaged']) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span>
                                <i class="fas fa-wrench text-info"></i>
                                قيد الصيانة
                            </span>
                            <span class="badge badge-info badge-status">
                                {{ number_format($devicesByStatus['in_repair']) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span>
                                <i class="fas fa-question-circle text-secondary"></i>
                                مفقودة
                            </span>
                            <span class="badge badge-secondary badge-status">
                                {{ number_format($devicesByStatus['lost']) }}
                            </span>
                        </div>

                        <hr>

                        <canvas id="devicesStatusChart" height="190"></canvas>

                    </div>
                </div>
            </div>

            {{-- أكثر أنواع الأجهزة طلباً --}}
            <div class="col-lg-4 col-md-12 mb-3">
                <div class="card dashboard-card h-100">
                    <div class="card-header bg-white">
                        <h5 class="dashboard-section-title mb-0">
                            <i class="fas fa-star text-warning"></i>
                            أكثر أنواع الأجهزة طلباً
                        </h5>
                    </div>

                    <div class="card-body">
                        @forelse($ordersByDeviceType as $item)
                            @php
                                $maxTotal = $ordersByDeviceType->max('total') ?: 1;
                                $percentage = round(($item->total / $maxTotal) * 100);
                            @endphp

                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>{{ $item->name }}</span>
                                    <strong>{{ number_format($item->total) }}</strong>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-primary" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-info-circle fa-2x mb-2"></i>
                                <p class="mb-0">لا توجد طلبات حالياً.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>

        {{-- الرسم الشهري --}}
        <div class="row">
            <div class="col-12 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header bg-white">
                        <h5 class="dashboard-section-title mb-0">
                            <i class="fas fa-chart-line text-primary"></i>
                            حركة الطلبات خلال آخر 12 شهر
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="monthlyOrdersChart" height="90"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            {{-- آخر الطلبات --}}
            <div class="col-lg-8 col-md-12 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="dashboard-section-title mb-0">
                            <i class="fas fa-history text-info"></i>
                            آخر الطلبات
                        </h5>

                        @if (Route::has('device-orders.index'))
                            <a href="{{ route('device-orders.index') }}" class="btn btn-sm btn-primary">
                                عرض الكل
                            </a>
                        @endif
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>الجهة / مقدم الطلب</th>
                                    <th>نوع الجهاز</th>
                                    <th>نوع الطلب</th>
                                    <th>الحالة</th>
                                    <th>تاريخ الطلب</th>
                                    <th>المصدر</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestOrders as $order)
                                    <tr>
                                        <td>{{ $order->id }}</td>

                                        <td>
                                            <strong>{{ $order->requester_name }}</strong>

                                            @if ($order->department_name)
                                                <br>
                                                <small class="text-muted">
                                                    {{ $order->department_name }} - {{ $order->section_name }}
                                                </small>
                                            @else
                                                <br>
                                                <small class="text-muted">
                                                    {{ $order->section_name }}
                                                </small>
                                            @endif
                                        </td>

                                        <td>{{ $order->device_type_name }}</td>

                                        <td>
                                            @if ($order->request_type === 'new')
                                                <span class="badge badge-primary badge-status">طلب جديد</span>
                                            @else
                                                <span class="badge badge-danger badge-status">استبدال</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span
                                                class="badge {{ statusBadgeClass($order->received_status) }} badge-status">
                                                {{ arabicReceivedStatus($order->received_status) }}
                                            </span>
                                        </td>

                                        <td>{{ $order->order_date }}</td>

                                        <td>
                                            @if ($order->order_source === 'employee')
                                                <span class="badge badge-info badge-status">موظف</span>
                                            @else
                                                <span class="badge badge-success badge-status">مدرسة</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            لا توجد طلبات حالياً.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            {{-- آخر الأجهزة --}}
            <div class="col-lg-4 col-md-12 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="dashboard-section-title mb-0">
                            <i class="fas fa-laptop-code text-success"></i>
                            آخر الأجهزة المضافة
                        </h5>

                        @if (Route::has('devices.index'))
                            <a href="{{ route('devices.index') }}" class="btn btn-sm btn-success">
                                عرض الكل
                            </a>
                        @endif
                    </div>

                    <div class="card-body">
                        @forelse($latestDevices as $device)
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $device->device_type_name }}</strong>
                                    <span class="badge {{ statusBadgeClass($device->status) }} badge-status">
                                        {{ arabicDeviceStatus($device->status) }}
                                    </span>
                                </div>

                                <div class="text-muted mt-1">
                                    {{ $device->brand_name }} - {{ $device->model_name }}
                                </div>

                                <small class="text-muted">
                                    الرقم التسلسلي:
                                    {{ $device->serial_number ?: 'غير مسجل' }}
                                </small>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-box-open fa-2x mb-2"></i>
                                <p class="mb-0">لا توجد أجهزة مضافة حالياً.</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>

        </div>

    </div>

    {{-- Chart.js --}}
    <!-- https://cdn.jsdelivr.net/npm/chart.jsscript> -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /*
            |--------------------------------------------------------------------------
            | رسم حالة الأجهزة
            |--------------------------------------------------------------------------
            */
            const devicesStatusCanvas = document.getElementById('devicesStatusChart');

            if (devicesStatusCanvas) {
                new Chart(devicesStatusCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['نشط', 'تالف', 'قيد الصيانة', 'مفقود'],
                        datasets: [{
                            data: [
                                {{ $devicesByStatus['active'] }},
                                {{ $devicesByStatus['damaged'] }},
                                {{ $devicesByStatus['in_repair'] }},
                                {{ $devicesByStatus['lost'] }}
                            ],
                            backgroundColor: [
                                '#16a34a',
                                '#dc2626',
                                '#0891b2',
                                '#6b7280'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: {
                                        family: 'Tahoma'
                                    }
                                }
                            }
                        }
                    }
                });
            }

            /*
            |--------------------------------------------------------------------------
            | رسم الطلبات الشهرية
            |--------------------------------------------------------------------------
            */
            const monthlyOrdersCanvas = document.getElementById('monthlyOrdersChart');

            if (monthlyOrdersCanvas) {
                new Chart(monthlyOrdersCanvas, {
                    type: 'line',
                    data: {
                        labels: @json($monthlyOrders->pluck('month_name')),
                        datasets: [{
                            label: 'عدد الطلبات',
                            data: @json($monthlyOrders->pluck('total')),
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, .12)',
                            fill: true,
                            tension: .35,
                            pointBackgroundColor: '#2563eb',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    font: {
                                        family: 'Tahoma'
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

        });
    </script>
@endsection

@extends('layouts.main_layout')

@section('title', 'طلبات الأجهزة')


@section('breadcrumb')

    <div class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        طلبات الأجهزة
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
                            طلبات الأجهزة
                        </li>

                    </ol>

                </div>

            </div>

        </div>

    </div>

@endsection





@section('content')


    <div class="col-12">


        {{-- Alerts --}}

        @if (Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show">

                {{ Session::get('success') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>

            </div>
        @endif



        @if (Session::has('info'))
            <div class="alert alert-info alert-dismissible fade show">

                {{ Session::get('info') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>

            </div>
        @endif





        <div class="card shadow-sm">


            <div class="card-header">


                <h3 class="card-title">

                    <i class="fas fa-laptop"></i>
                    طلبات الأجهزة

                </h3>



                <div class="card-tools">

                    @can('device-orders.create')
                        <a href="{{ route('device-orders.create') }}" class="btn btn-info btn-sm">

                            <i class="fas fa-plus"></i>
                            إضافة طلب

                        </a>
                    @endcan

                </div>


            </div>






            <div class="card-body">



                {{-- Filters --}}

                <div class="card card-secondary">


                    <div class="card-header">

                        <h3 class="card-title">
                            البحث والتصفية
                        </h3>

                    </div>



                    <div class="card-body">


                        <form method="GET">


                            <div class="row">



                                <div class="col-md-3">


                                    <label>
                                        نوع الطلب
                                    </label>


                                    <select name="type" class="form-control">


                                        <option value="">
                                            الكل
                                        </option>


                                        <option value="1" {{ request('type') == '1' ? 'selected' : '' }}>

                                            موظف

                                        </option>


                                        <option value="2" {{ request('type') == '2' ? 'selected' : '' }}>

                                            مدرسة

                                        </option>


                                    </select>


                                </div>






                                <div class="col-md-3">


                                    <label>
                                        نوع العملية
                                    </label>


                                    <select name="request_type" class="form-control">


                                        <option value="">
                                            الكل
                                        </option>


                                        <option value="new" {{ request('request_type') == 'new' ? 'selected' : '' }}>

                                            جديد

                                        </option>


                                        <option value="replace"
                                            {{ request('request_type') == 'replace' ? 'selected' : '' }}>

                                            إحلال

                                        </option>


                                    </select>


                                </div>







                                <div class="col-md-4">


                                    <label>
                                        بحث
                                    </label>


                                    <input type="text" name="search" value="{{ request('search') }}"
                                        class="form-control" placeholder="الاسم / الرقم الوظيفي / رقم المراسلة">


                                </div>







                                <div class="col-md-2 d-flex align-items-end">


                                    <button class="btn btn-success btn-block">

                                        <i class="fas fa-search"></i>

                                        بحث

                                    </button>


                                </div>



                            </div>


                        </form>


                    </div>


                </div>






                {{-- Table --}}


                @if ($orders->count())



                    <div class="table-responsive mt-4">


                        <table class="table table-bordered table-striped table-hover text-center">



                            <thead class="thead-dark">


                                <tr>

                                    <th>#</th>

                                    <th>
                                        النوع
                                    </th>

                                    <th>
                                        الاسم
                                    </th>

                                    <th>
                                        الرقم الوظيفي
                                    </th>

                                    <th>
                                        نوع الطلب
                                    </th>

                                    <th>
                                        رقم المراسلة
                                    </th>

                                    <th>
                                        التاريخ
                                    </th>

                                    <th>
                                        التسليم
                                    </th>

                                    <th>
                                        العمليات
                                    </th>

                                </tr>


                            </thead>





                            <tbody>



                                @foreach ($orders as $order)
                                    <tr>



                                        <td>

                                            {{ ($orders->currentPage() - 1) * $orders->perPage() + $loop->iteration }}

                                        </td>





                                        <td>


                                            @if ($order->type == 1)
                                                <span class="badge badge-primary p-2">

                                                    موظف

                                                </span>
                                            @else
                                                <span class="badge badge-success p-2">

                                                    مدرسة

                                                </span>
                                            @endif


                                        </td>







                                        <td>

                                            {{ $order->name }}

                                        </td>






                                        <td>

                                            {{ $order->job_number ?: '-------' }}

                                        </td>







                                        <td>


                                            @if ($order->request_type == 'new')
                                                <span class="badge badge-info">

                                                    جديد

                                                </span>
                                            @else
                                                <span class="badge badge-warning">

                                                    إحلال

                                                </span>
                                            @endif


                                        </td>







                                        <td>

                                            {{ $order->correspondence_no ?? '-' }}

                                        </td>






                                        <td>

                                            {{ $order->order_date }}

                                        </td>



                                        <td>
                                            @if ($order->received_status == 'received')
                                                <span class="badge badge-success p-2">
                                                    تم الاستلام
                                                </span>
                                            @else
                                                <span class="badge badge-danger p-2">
                                                    لم يستلم
                                                </span>
                                            @endif
                                        </td>



                                        <td>



                                            <div class="btn-group">

                                                @can('device-orders.show')
                                                    <a href="{{ route('device-orders.show', [$order->type, $order->id]) }}"
                                                        class="btn btn-info btn-sm" title="عرض">

                                                        <i class="fas fa-eye"></i>

                                                    </a>
                                                @endcan


                                                @can('device-orders.create_from_order')
                                                    <a href="{{ route('device-orders.create_from_order', ['type' => $order->type, 'order' => $order->id]) }}"
                                                        class="btn btn-success btn-sm" title="صرف الجهاز">
                                                        <i class="fas fa-box-open"></i>
                                                    </a>
                                                @endcan


                                                @can('device-orders.edit')
                                                    <a href="{{ route('device-orders.edit', [$order->type, $order->id]) }}"
                                                        class="btn btn-warning btn-sm" title="تعديل">

                                                        <i class="fas fa-edit"></i>

                                                    </a>
                                                @endcan


                                                @can('device-orders.delete')
                                               
                                                <form
                                                    action="{{ route('device-orders.destroy', [$order->type, $order->id]) }}"
                                                    method="POST" onsubmit="return confirm('هل أنت متأكد من حذف الطلب؟')">


                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="btn btn-danger btn-sm">

                                                        <i class="fas fa-trash"></i>

                                                    </button>


                                                </form>

                                                @endcan



                                            </div>




                                        </td>




                                    </tr>
                                @endforeach




                            </tbody>



                        </table>



                    </div>





                    <div class="d-flex justify-content-center mt-3">

                        {{ $orders->links() }}

                    </div>
                @else
                    <div class="alert alert-warning text-center">

                        لا توجد طلبات حالياً

                    </div>




                @endif





            </div>



        </div>



    </div>


@endsection

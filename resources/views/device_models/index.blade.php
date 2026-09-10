@extends('layouts.main_layout')

@section('title', 'موديلات الأجهزة')



@section('breadcrumb')

    <div class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">


                <div class="col-sm-6">

                    <h1 class="m-0 text-dark">
                        موديلات الأجهزة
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

                            موديلات الأجهزة

                        </li>


                    </ol>


                </div>



            </div>


        </div>


    </div>


@endsection






@section('content')



    <div class="col-12">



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


                    <i class="fas fa-microchip"></i>

                    بيانات موديلات الأجهزة


                </h3>




                <div class="card-tools">

                        @can('devices.models.create')


                    <a href="{{ route('device_models.create') }}" class="btn btn-info btn-sm">

                            <i class="fas fa-plus"></i>

                            إضافة جديد


                        </a>
                    @endcan


                </div>



            </div>








            <div class="card-body">





                {{-- Search --}}


                <form method="GET">


                    <div class="row mb-3">


                        <div class="col-md-4 ml-auto">


                            <div class="input-group">


                                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                    placeholder="بحث عن موديل">


                                <div class="input-group-append">


                                    <button class="btn btn-primary">


                                        <i class="fas fa-search"></i>


                                    </button>


                                </div>



                            </div>



                        </div>



                    </div>



                </form>









                @if ($models->isNotEmpty())




                    <div class="table-responsive">



                        <table class="table table-bordered table-striped table-hover text-center">



                            <thead class="thead-dark">


                                <tr>


                                    <th>#</th>


                                    <th>
                                        نوع الجهاز
                                    </th>


                                    <th>
                                        الطراز
                                    </th>


                                    <th>
                                        الموديل
                                    </th>


                                    <th>
                                        الوصف
                                    </th>


                                    <th>
                                        تاريخ الإضافة
                                    </th>


                                    <th>
                                        آخر تحديث
                                    </th>


                                    <th>
                                        التحكم
                                    </th>


                                </tr>



                            </thead>







                            <tbody>




                                @foreach ($models as $info)
                                    <tr>



                                        <td>

                                            {{ ($models->currentPage() - 1) * $models->perPage() + $loop->iteration }}

                                        </td>






                                        <td>

                                            {{ optional($info->brand?->deviceType)->name ?? '-' }}

                                        </td>






                                        <td>

                                            {{ optional($info->brand)->name ?? '-' }}

                                        </td>






                                        <td>

                                            {{ $info->name }}

                                        </td>







                                        <td>

                                            {{ $info->description ?? '-' }}

                                        </td>







                                        <td>


                                            {{ $info->created_at ? $info->created_at->locale('ar')->diffForHumans() : '-' }}


                                        </td>







                                        <td>


                                            {{ $info->updated_at ? $info->updated_at->locale('ar')->diffForHumans() : '-' }}


                                        </td>









                                        <td>
                                            @can('devices.models.edit')

                                            {{-- Edit --}}
                                            <a href="{{ route('device_models.edit', $info->id) }}"
                                                class="btn btn-primary btn-sm" title="تعديل">

                                                <i class="fas fa-edit"></i>

                                            </a>

                                            @endcan


                                            @can('devices.models.delete')

                                            {{-- Delete --}}
                                            <form action="{{ route('device_models.destroy', $info->id) }}" method="POST"
                                                class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm" title="حذف"
                                                    onclick="return confirm('هل أنت متأكد من حذف الموديل؟')">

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







                    <div class="d-flex justify-content-center mt-3">


                        {{ $models->links() }}


                    </div>
                @else
                    <div class="alert alert-warning text-center">


                        لا توجد موديلات أجهزة مضافة حالياً


                    </div>




                @endif






            </div>




        </div>




    </div>




@endsection

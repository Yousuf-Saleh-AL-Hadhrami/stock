@extends('layouts.main_layout')

@section('title', 'المخازن')


@section('breadcrumb')

    <div class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">


                <div class="col-sm-6">

                    <h1 class="m-0 text-dark">
                        المخازن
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
                            المخازن
                        </li>

                    </ol>

                </div>


            </div>

        </div>

    </div>

@endsection





@section('content')


    <div class="col-12">



        @if(Session::has('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ Session::get('success') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>

            </div>

        @endif




        @if(Session::has('info'))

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

                    <i class="fas fa-warehouse"></i>
                    بيانات المخازن

                </h3>




                <div class="card-tools">

                @can('warehouses-create')

                    <a href="{{ route('warehouses.create') }}" class="btn btn-info btn-sm">

                        <i class="fas fa-plus"></i>

                        إضافة جديد

                    </a>
@endcan

                </div>



            </div>

            <div class="card-body">

                @if($warehouses->isNotEmpty())

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover text-center">

                            <thead class="thead-dark">
                                <tr>
                                    <th>
                                        #
                                    </th>
                                    <th>
                                        اسم المستودع
                                    </th>
                                    <th>
                                        الوصف
                                    </th>
                                   


                                    <th>
                                        التحكم
                                    </th>
                                </tr>
                            </thead>
                            <tbody>




                                @foreach($warehouses as $info)



                                                <tr>



                                                    <td>

                                                        {{ ($warehouses->currentPage() - 1) * $warehouses->perPage() + $loop->iteration }}

                                                    </td>





                                                    <td>

                                                        <span class="badge badge-info p-2">

                                                            {{ $info->name }}

                                                        </span>


                                                    </td>






                                                    <td>

                                                        {{ $info->description ?? '-' }}

                                                    </td>




{{--  

                                                    <td>

                                                        {{ \Carbon\Carbon::parse($info->created_at)
                                    ->locale('ar')
                                    ->diffForHumans() }}

                                                    </td>







                                                    <td>

                                                        {{ \Carbon\Carbon::parse($info->updated_at)
                                    ->locale('ar')
                                    ->diffForHumans() }}

                                                    </td>

--}}





                                                    <td>

                                                @can('warehouses-edit')



                                                        <a href="{{ route('warehouses.edit', $info->id) }}" class="btn btn-primary btn-sm" title="تعديل المخزن">

                                                            <i class="fas fa-edit"></i>

                            
                                                        </a>
@endcan


@can('warehouses-delete')

                                                        <form action="{{ route('warehouses.destroy', $info->id) }}" method="POST" title="حذف المخزن"
                                                            class="d-inline">


                                                            @csrf

                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                onclick="return confirm('هل أنت متأكد من حذف هذا المستودع؟')">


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

                        {{ $warehouses->links() }}

                    </div>







                @else



                    <div class="alert alert-warning text-center">

                        لا توجد بيانات للمخازن

                    </div>



                @endif






            </div>




        </div>



    </div>


@endsection
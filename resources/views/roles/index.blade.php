@extends('layouts.main_layout')

@section('title', 'الأدوار')

@section('breadcrumb')
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">الأدوار</h1>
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

  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">بيانات الأدوار</h3>
        <a href="{{ route('roles.create') }}" class="btn btn-info btn-sm pull left">إضافة جديد</a>
       @if(Session::has('success'))
    <div class="alert alert-success" role="alert">
        {{ Session::get('success') }}
    </div>
@endif

@if(Session::has('info'))
    <div class="alert alert-info" role="alert">
        {{ Session::get('info') }}
    </div>
@endif

        <div class="card-tools">
          <div class="input-group input-group-sm" style="width: 150px;">
            <input type="text" name="table_search" class="form-control float-right" placeholder="بحث">

            <div class="input-group-append">
              <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
            </div>
          </div>
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body table-responsive p-0" style="height: 300px;">
        @if($roles->isNotEmpty())

          <table class="table table-bordered table-hovered text-center">
            <thead>
              <tr>
                <th>#</th>
                <th>إسم الدور</th>
                <th>الموظفين</th>
                <th>تاريخ الإضافة</th>
                <th>التحكم</th>
              </tr>
            </thead>
            <tbody>
              @foreach($roles as $info)

                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $info->name }}</td>

                  {{-- عدد المستخدمين المرتبطين بالصلاحية هذه حاليا --}}
                  <td>{{ $info->users_count }}</td>

                  <td>{{ $info->created_at->locale('ar')->diffForHumans() }}</td> 
                  <td>{{ $info->updated_at->locale('ar')->diffForHumans() }}</td>

                  <td>
                    <a href="{{ route('roles.show', $info->id) }}" class="btn btn-primary btn-sm">
                      إضافة/حذف مستخدم للدور
                    </a>
                    <a href="{{ route('roles.edit', $info->id) }}" class="btn btn-success btn-sm">تعديل</a>
                    <form action="{{ route('roles.destroy', $info->id) }}" method="POST" style="display:inline-block;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('هل أنت متأكد من حذف هذا الدور؟');">
                        حذف
                      </button>
                    </form>
                  </td>


                </tr>
              @endforeach


            </tbody>
          </table>
          <div class="d-flex justify-content-center mt-3">
            {{ $roles->links() }}
          </div>

        @else
          <div class="alert alert-danger">لا توجد بيانات أدوار</div>
        @endif


      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>


@endsection
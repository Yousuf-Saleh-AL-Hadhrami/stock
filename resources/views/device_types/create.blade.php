@extends('layouts.main_layout')

@section('title', 'إضافة نوع جهاز')

@section('breadcrumb')
     <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">أنواع الأجهزة</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
              <li class="breadcrumb-item active">إضافة نوع جهاز</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
@endsection

@section('content')

<div class="col-md-12">

    @if(Session::has('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
    @endif

    <form action="{{ route('device_types.store') }}" method="POST" style="width:80%; margin:0 auto; background-color:white;" enctype="multipart/form-data">
        @csrf
        <div class="card-body">

            <div class="form-group">
                <label>النوع</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" autofocus>
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

             <div class="form-group">
                <label>ملاحظات</label>
                <textarea name="description" id="" class="form-control">{{ old('description') }}</textarea>
                @error('description')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group text-center">
                <button type="submit" class="btn btn-primary">إضافة</button>
            </div>

        </div>
    </form>
</div>
@endsection

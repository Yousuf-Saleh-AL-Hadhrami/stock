@extends('main_layout')

@section('title')
 الصفحة الرئيسية
@endsection

@section('breadcrumb')
     <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">الرئيسية</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
              <li class="breadcrumb-item active">عرض</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
@endsection

@section('content')

<div style="background-image: url('{{ asset('admin/img.jpg') }}'); background-size: cover; height:600px; width:80%; margin: 0 auto;"></div>

@endsection

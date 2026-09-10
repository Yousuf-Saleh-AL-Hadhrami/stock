@extends('layouts.main_layout')

@section('title', 'تعديل موديل جهاز')

@section('breadcrumb')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0 text-dark">موديلات الأجهزة</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('device_models.index') }}">
                            الموديلات
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        تعديل
                    </li>

                </ol>
            </div>

        </div>
    </div>
</div>
@endsection


@section('content')

<div class="col-md-12">

@if(Session::has('error'))
<div class="alert alert-danger">
    {{ Session::get('error') }}
</div>
@endif


<form action="{{ route('device_models.update',$model->id) }}"
      method="POST"
      style="width:80%; margin:0 auto; background:white;">

@csrf
@method('PUT')


<div class="card-body">


{{-- نوع الجهاز --}}
<div class="form-group">

<label>نوع الجهاز</label>

<select name="device_type_id"
        id="device_type_id"
        class="form-control">


<option value="">
    -- اختر نوع الجهاز --
</option>


@foreach($deviceTypes as $type)

<option value="{{ $type->id }}"

{{ old('device_type_id',
$model->brand->device_type_id ?? '') == $type->id ? 'selected':'' }}>

{{ $type->name }}

</option>

@endforeach


</select>


@error('device_type_id')
<span class="text-danger">
{{ $message }}
</span>
@enderror


</div>



{{-- العلامة التجارية --}}
<div class="form-group">

<label>الطراز</label>


<select name="brand_id"
        id="brand_id"
        class="form-control">


<option value="">
-- اختر الطراز --
</option>


@foreach($brands as $brand)


<option value="{{ $brand->id }}"

{{ old('brand_id',$model->brand_id) == $brand->id ? 'selected':'' }}>

{{ $brand->name }}

</option>


@endforeach


</select>


@error('brand_id')
<span class="text-danger">
{{ $message }}
</span>
@enderror


</div>



{{-- اسم الموديل --}}
<div class="form-group">

<label>اسم الموديل</label>


<input type="text"
       name="name"
       class="form-control"
       value="{{ old('name',$model->name) }}"
       placeholder="مثال: iPhone 15 Pro">


@error('name')
<span class="text-danger">
{{ $message }}
</span>
@enderror


</div>




{{-- الوصف --}}
<div class="form-group">

<label>الوصف</label>


<textarea name="description"
          class="form-control"
          placeholder="اختياري">{{ old('description',$model->description) }}</textarea>


@error('description')
<span class="text-danger">
{{ $message }}
</span>
@enderror


</div>




<div class="form-group text-center">

<button type="submit"
        class="btn btn-primary">

تحديث

</button>

</div>


</div>


</form>


</div>


@endsection




@push('scripts')

<script>

$(function(){


$('#device_type_id').on('change',function(){


let deviceTypeId = $(this).val();


let brandSelect = $('#brand_id');


brandSelect.empty()
.append('<option value="">-- اختر الطراز --</option>');


if(!deviceTypeId)
    return;



$.ajax({

url:"{{ url('device-types') }}/"+deviceTypeId+"/brands",

type:"GET",


success:function(data){


data.forEach(function(item){


brandSelect.append(`

<option value="${item.id}">
${item.name}
</option>

`);


});


},


error:function(xhr){

console.log(xhr.responseText);

}


});


});



});


</script>

@endpush
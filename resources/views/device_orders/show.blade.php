@extends('layouts.main_layout')

@section('title','تفاصيل طلب الجهاز')


@section('content')


<div class="col-12">

<div class="card">


<div class="card-header bg-info text-white">

<h3 class="card-title">
تفاصيل طلب الجهاز

@if($type == 1)
    <span class="badge badge-primary">
        موظف
    </span>
@else
    <span class="badge badge-success">
        مدرسة
    </span>
@endif

</h3>

</div>



<div class="card-body">


<div class="row">


<div class="col-md-6">

<div class="card border-primary">

<div class="card-header">
بيانات مقدم الطلب
</div>


<div class="card-body">


@if($type == 1)


<p>
<strong>اسم الموظف:</strong>
{{ $order->employee_name }}
</p>


<p>
<strong>الرقم الوظيفي:</strong>
{{ $order->job_number }}
</p>


<p>
<strong>الدائرة:</strong>
{{ $order->department->name ?? '-' }}
</p>


<p>
<strong>القسم:</strong>
{{ $order->section->name ?? '-' }}
</p>


<p>
<strong>حالة الموظف:</strong>

@if($order->employee_status == 'new')
جديد
@else
مسجل
@endif

</p>



@else



<p>
<strong>اسم المدرسة:</strong>

{{ DB::connection('expenses')
->table('applicants')
->where('id',$order->school_id)
->value('applicant_name') }}

</p>



<p>
<strong>المرفق:</strong>

{{ $order->facility->facility_name ?? '-' }}

</p>



@endif


</div>

</div>

</div>




<div class="col-md-6">


<div class="card border-success">

<div class="card-header">
بيانات الطلب
</div>


<div class="card-body">


<p>
<strong>نوع الجهاز:</strong>

{{ $order->deviceType->name ?? '-' }}

</p>



<p>
<strong>نوع الطلب:</strong>

@if($order->request_type == 'new')

جديد

@else

استبدال

@endif

</p>



<p>
<strong>تاريخ الطلب:</strong>

{{ $order->order_date }}

</p>



<p>
<strong>رقم المراسلة:</strong>

{{ $order->correspondence_no ?? '-' }}

</p>



<p>
    <strong>حالة الاستلام:</strong>

    @if(isset($order->received_status) && $order->received_status)
        <span class="badge bg-success">
            تم الاستلام
        </span>
    @else
        <span class="badge bg-danger">
            لم يستلم
        </span>
    @endif
</p>



<p>
<strong>تاريخ الاستلام:</strong>

{{ $order->date_received ?? '-' }}

</p>



</div>

</div>


</div>




<div class="col-12">


<div class="card border-warning">


<div class="card-header">

الملاحظات

</div>


<div class="card-body">

{{ $order->notes ?? 'لا توجد ملاحظات' }}

</div>


</div>


</div>


</div>




<a href="{{ route('device-orders.index') }}"
class="btn btn-secondary">

رجوع

</a>


<a href="{{ route('device-orders.edit',[$type,$order->id]) }}"
class="btn btn-warning">

تعديل

</a>



</div>


</div>

</div>


@endsection
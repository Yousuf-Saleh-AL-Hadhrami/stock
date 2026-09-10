@extends('layouts.main_layout')

@section('title', 'استمارات إرجاع العهدة')

@section('content')

<style>

    .return-index {
        direction: rtl;
    }

    .page-card {
        border-radius: 16px;
        overflow: hidden;
    }

    .table th,
    .table td {
        vertical-align: middle;
        text-align: center;
        white-space: nowrap;
    }

    .action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .signature-img {
        max-height: 70px;
        max-width: 120px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fff;
        padding: 3px;
    }

</style>


<div class="container-fluid return-index">

    <div class="card shadow-sm border-0 page-card">

        {{-- Header --}}
        <div class="card-header bg-primary text-white
                    d-flex justify-content-between
                    align-items-center flex-wrap gap-2">

            <h5 class="mb-0">

                <i class="fas fa-undo me-2"></i>

                استمارات إرجاع العهدة

            </h5>


           

        </div>


        <div class="card-body">


            {{-- Success --}}
            @if(session('success'))

                <div class="alert alert-success shadow-sm">

                    <i class="fas fa-check-circle me-1"></i>

                    {{ session('success') }}

                </div>

            @endif


            {{-- Error --}}
            @if(session('error'))

                <div class="alert alert-danger shadow-sm">

                    <i class="fas fa-exclamation-circle me-1"></i>

                    {{ session('error') }}

                </div>

            @endif


            {{-- Search --}}
            <form action="{{ route('device_return_forms.index') }}"
                  method="GET"
                  class="mb-4">

                <div class="row g-2">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="بحث باسم الموظف أو الرقم المدني أو الرقم الوظيفي أو رقم المراسلة">

                    </div>


                    <div class="col-md-2">

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            <i class="fas fa-search"></i>

                            بحث

                        </button>

                    </div>

                </div>

            </form>

            @can('device_return_forms.create')
            
             <a href="{{ route('device_return_forms.create') }}"
               class="btn btn-success btn-sm">

                <i class="fas fa-plus me-1"></i>

                 إرجاع عهدة

            </a>
 @endcan

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>رقم المراسلة</th>

                            <th>الموظف</th>

                            <th>الرقم الوظيفي</th>

                            <th>الرقم المدني</th>

                            <th>جهة الاستلام</th>

                            <th>سبب الإرجاع</th>

                            <th>تاريخ الإرجاع</th>

                            <th>توقيع الموظف</th>

                            <th>الحالة</th>

                            <th>الإجراءات</th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($returnForms as $form)

                        <tr>


                            {{-- ID --}}
                            <td>

                                {{ $form->id }}

                            </td>


                            {{-- Correspondence --}}
                            <td>

                                {{ $form->correspondence_no ?? '-' }}

                            </td>


                            {{-- Employee --}}
                            <td>

                                {{ $form->employee_name ?? '-' }}

                            </td>


                            {{-- Job Number --}}
                            <td>

                                {{ $form->job_number ?? '-' }}

                            </td>


                            {{-- Civil Number --}}
                            <td>

                                {{ $form->civil_number ?? '-' }}

                            </td>


                            {{-- Receiving Entity --}}
                            <td>

                                @if($form->receiving_entity_type === 'school')

                                    <span class="badge bg-success">

                                        مدرسة

                                    </span>

                                @elseif($form->receiving_entity_type === 'department')

                                    <span class="badge bg-primary">

                                        دائرة / قسم

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        -

                                    </span>

                                @endif

                            </td>


                            {{-- Return Reason --}}
                            <td>

                                @switch($form->return_reason)

                                    @case('resignation')

                                        استقالة

                                    @break

                                    @case('end_of_service')

                                        انتهاء خدمة

                                    @break

                                    @case('transfer')

                                        نقل

                                    @break

                                    @case('study_or_long_leave')

                                        إجازة دراسية / إجازة طويلة

                                    @break

                                    @case('other')

                                        أخرى

                                    @break

                                    @default

                                        -

                                @endswitch

                            </td>


                            {{-- Date --}}
                            <td>

                                @if($form->form_date)

                                    {{ \Carbon\Carbon::parse($form->form_date)->format('Y-m-d') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- Employee Signature --}}
                            <td>

                                @if($form->employee_signature)

                                    <img
                                        src="{{ $form->employee_signature }}"
                                        class="signature-img"
                                        alt="توقيع الموظف">

                                @else

                                    <span class="badge bg-danger">

                                        غير موقع

                                    </span>

                                @endif

                            </td>


                            {{-- Status --}}
                            <td>

                                @if($form->status === 'completed')

                                    <span class="badge bg-success">

                                        مكتملة

                                    </span>

                                @elseif($form->status === 'draft')

                                    <span class="badge bg-warning text-dark">

                                        مسودة

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        {{ $form->status ?? '-' }}

                                    </span>

                                @endif

                            </td>

                         

                        
                            
                            <td>

                                <div class="d-flex justify-content-center gap-1">

                                    @can('device_return_forms.create')

                                    {{-- Show --}}
                                    <a href="{{ route('device_return_forms.show', $form->id) }}"
                                       class="btn btn-info btn-sm action-btn"
                                       title="عرض">

                                        <i class="fas fa-eye"></i>

                                    </a>
                                   @endcan


                                    @can('device_return_forms.edit')


                                    {{-- Edit --}}
                                    <a href="{{ route('device_return_forms.edit', $form->id) }}"
                                       class="btn btn-warning btn-sm action-btn"
                                       title="تعديل">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                    @endcan


                                    @can('device_return_forms.delete')
                                    
                                    {{-- Delete --}}
                                    <form
                                        action="{{ route('device_return_forms.destroy', $form->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('هل تريد حذف استمارة إرجاع العهدة؟')">

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm action-btn"
                                            title="حذف">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                    @endcan

                                </div>

                            </td>


                        </tr>

                       


                    @empty

                        <tr>

                            <td colspan="11"
                                class="text-center py-5">

                                <i class="fas fa-folder-open fa-2x text-muted mb-2"></i>

                                <div>

                                    لا توجد استمارات إرجاع عهدة مسجلة

                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            <div class="mt-3">

                {{ $returnForms->withQueryString()->links() }}

            </div>


        </div>

    </div>

</div>

@endsection

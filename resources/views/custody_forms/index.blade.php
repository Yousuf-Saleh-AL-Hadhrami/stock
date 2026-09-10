@extends('layouts.main_layout')

@section('content')

<style>

    .custody-index {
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
        max-height: 90px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fff;
        padding: 3px;
    }

</style>

<div class="container-fluid custody-index">

    <div class="card shadow-sm border-0 page-card">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap gap-2">

            <h5 class="mb-0">
                <i class="fas fa-laptop me-2"></i>
                استمارات العهدة
            </h5>

            
        </div>

        <div class="card-body">

            {{-- Success Message --}}
            @if(session('success'))

                <div class="alert alert-success shadow-sm">

                    <i class="fas fa-check-circle me-1"></i>

                    {{ session('success') }}

                </div>

            @endif

            {{-- Error Message --}}
            @if(session('error'))

                <div class="alert alert-danger shadow-sm">

                    <i class="fas fa-exclamation-circle me-1"></i>

                    {{ session('error') }}

                </div>

            @endif
            

            {{-- Search --}}
            <form action="{{ route('custody_forms.index') }}"
                  method="GET"
                  class="mb-4">

                <div class="row g-2">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="بحث باسم الموظف أو الرقم المدني أو الرقم التسلسلي أو رمز الأصل">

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

              @can('custody_forms.create')


            <a href="{{ route('custody_forms.create') }}"
               class="btn btn-success btn-sm">

                <i class="fas fa-plus me-1"></i>
                إضافة عهدة

            </a>

            @endcan

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>مصدر العهدة</th>

                            <th>نوع المستفيد</th>

                            <th>المستفيد</th>

                            <th>نوع الجهاز</th>

                            <th>الرقم التسلسلي</th>

                            <th>رمز الأصل</th>

                            <th>تاريخ التسليم</th>


                            <th>الإجراءات</th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($custodyForms as $custody)

                                            <tr>

                            <td>
                                {{ $custody->id }}
                            </td>


                            {{-- Source Type --}}
                            <td>

                                @switch($custody->source_type)

                                    @case('direct')

                                        <span class="badge bg-primary">
                                            عهدة مباشرة
                                        </span>

                                    @break


                                    @case('employee_order')

                                        <span class="badge bg-info">
                                            طلب موظف
                                        </span>

                                    @break


                                    @case('school_order')

                                        <span class="badge bg-warning text-dark">
                                            طلب مدرسة
                                        </span>

                                    @break


                                    @default

                                        -

                                @endswitch

                            </td>



                            {{-- Beneficiary Type --}}
                            <td>

                                @switch($custody->beneficiary_type)

                                    @case('employee')

                                        <span class="badge bg-primary">
                                            موظف
                                        </span>

                                    @break


                                    @case('school')

                                        <span class="badge bg-success">
                                            مدرسة
                                        </span>

                                    @break


                                    @case('department')

                                        <span class="badge bg-secondary">
                                            دائرة / قسم
                                        </span>

                                    @break


                                    @default

                                        -

                                @endswitch

                            </td>



                            {{-- Beneficiary Name --}}
                            <td>

                                @if($custody->beneficiary_type === 'employee')

                                    {{ $custody->employee_name ?? '-' }}


                                @elseif($custody->beneficiary_type === 'school')

                                    {{ $schools[$custody->school_id] ?? '-' }}


                                @elseif($custody->beneficiary_type === 'department')

                                    {{ optional($custody->department)->name ?? '-' }}


                                @else

                                    -

                                @endif

                            </td>



                            {{-- Device Type --}}
                            <td>

                                {{ optional($custody->deviceType)->name ?? '-' }}

                            </td>



                            {{-- Serial Number --}}
                            <td>

                                {{ $custody->serial_number ?? '-' }}

                            </td>



                            {{-- Asset Code --}}
                            <td>

                                {{ $custody->asset_code ?? '-' }}

                            </td>



                            {{-- Issue Date --}}
                            <td>

                                @if($custody->issued_date)

                                    {{ \Carbon\Carbon::parse($custody->issued_date)->format('Y-m-d') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- Actions --}}
                            <td>

                                <div class="d-flex justify-content-center gap-1">


                                    @can('custody_forms.show')
                                    <a href="{{ route('custody_forms.show', $custody->id) }}"
                                       class="btn btn-info btn-sm action-btn"
                                       title="عرض">

                                        <i class="fas fa-eye"></i>

                                    </a>
                                    @endcan


                                    @can('custody_forms.edit')

                                    <a href="{{ route('custody_forms.edit', $custody->id) }}"
                                       class="btn btn-warning btn-sm action-btn"
                                       title="تعديل">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                  @endcan

                                                          
                                    @can('custody_forms.delete')
                                  {{-- Delete --}}
                                    <form action="{{ route('custody_forms.destroy', $custody->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('هل تريد حذف هذه العهدة؟')">

                                        @csrf

                                        @method('DELETE')


                                        <button type="submit"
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

                            <td colspan="10"
                                class="text-center py-5">


                                <i class="fas fa-folder-open fa-2x text-muted mb-2"></i>


                                <div>

                                    لا توجد استمارات عهدة مسجلة

                                </div>


                            </td>

                        </tr>


                    @endforelse


                    </tbody>


                </table>


            </div>



            {{-- Pagination --}}

            <div class="mt-3">

                {{ $custodyForms->withQueryString()->links() }}

            </div>


        </div>


    </div>


</div>


@endsection


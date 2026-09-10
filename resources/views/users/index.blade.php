@extends('layouts.main_layout')

@section('title', 'المستخدمين')

@section('breadcrumb') <div class="content-header"> <div class="container-fluid"> <div class="row mb-2">


            <div class="col-sm-6">
                <h1 class="m-0 text-dark">
                    المستخدمين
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
                        المستخدمين
                    </li>

                </ol>
            </div>

        </div>
    </div>
</div>


@endsection

@section('content')


<div class="col-12">

    {{-- رسائل النجاح --}}
    @if (Session::has('success'))
        <div class="alert alert-success alert-dismissible fade show">

            {{ Session::get('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>

        </div>
    @endif

    {{-- رسائل المعلومات --}}
    @if (Session::has('info'))
        <div class="alert alert-info alert-dismissible fade show">

            {{ Session::get('info') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>

        </div>
    @endif

    {{-- رسالة الخطأ --}}
    @if (Session::has('error'))
        <div class="alert alert-danger alert-dismissible fade show">

            {{ Session::get('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>

        </div>
    @endif

    <div class="card shadow-sm">

        {{-- رأس الجدول --}}
        <div class="card-header">

            <h3 class="card-title">
                <i class="fas fa-users"></i>
                بيانات المستخدمين
            </h3>

            <div class="card-tools">

                @can('users.create')
                    <a href="{{ route('users.create') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-user-plus"></i>
                        إضافة جديد
                    </a>
                @endcan

            </div>

        </div>

        <div class="card-body">

            {{-- البحث --}}
            <form method="GET" action="{{ route('users.index') }}">

                <div class="row mb-3">

                    <div class="col-md-4 ml-auto">

                        <div class="input-group">

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="بحث عن مستخدم"
                            >

                            <div class="input-group-append">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

            @if ($users->isNotEmpty())

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover text-center">

                        <thead class="thead-dark">

                            <tr>

                                <th>#</th>

                                <th>
                                    اسم الموظف
                                </th>

                                <th>
                                    اسم المستخدم
                                </th>

                                <th>
                                    الصورة
                                </th>

                                <th>
                                    الهاتف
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

                            @foreach ($users as $info)

                                <tr>

                                    {{-- الرقم --}}
                                    <td>
                                        {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                                    </td>

                                    {{-- اسم الموظف --}}
                                    <td>
                                        {{ $info->fname }}
                                        {{ $info->sname }}
                                        {{ $info->lname }}
                                        {{ $info->tname }}
                                    </td>

                                    {{-- اسم المستخدم --}}
                                    <td>
                                        {{ $info->username }}
                                    </td>

                                    {{-- الصورة --}}
                                    <td>

                                        @if ($info->photo)

                                            <img
                                                src="{{ asset('storage/' . $info->photo) }}"
                                                width="60"
                                                height="60"
                                                class="rounded-circle border"
                                                alt="صورة المستخدم"
                                            >

                                        @else

                                            <span class="text-muted">
                                                لا توجد صورة
                                            </span>

                                        @endif

                                    </td>

                                    {{-- الهاتف --}}
                                    <td>
                                        {{ $info->phone ?? '-' }}
                                    </td>

                                    {{-- تاريخ الإضافة --}}
                                    <td>
                                        {{ \Carbon\Carbon::parse($info->created_at)
                                            ->locale('ar')
                                            ->diffForHumans() }}
                                    </td>

                                    {{-- آخر تحديث --}}
                                    <td>
                                        {{ \Carbon\Carbon::parse($info->updated_at)
                                            ->locale('ar')
                                            ->diffForHumans() }}
                                    </td>

                                    {{-- التحكم --}}
                                    <td>

                                        @can('users.edit')

                                            <a
                                                href="{{ route('users.edit', $info->id) }}"
                                                class="btn btn-primary btn-sm"
                                                title="تعديل المستخدم"
                                            >
                                                <i class="fas fa-edit"></i>
                                            </a>

                                        @endcan

                                        @can('users.delete')

                                            <form
                                                action="{{ route('users.destroy', $info->id) }}"
                                                method="POST"
                                                class="d-inline"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="حذف المستخدم"
                                                    onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')"
                                                >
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

                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-3">

                    {{ $users->links() }}

                </div>

            @else

                <div class="alert alert-warning text-center">
                    لا توجد بيانات مستخدمين
                </div>

            @endif

        </div>

    </div>

</div>


@endsection

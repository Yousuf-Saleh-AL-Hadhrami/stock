@extends('layouts.main_layout')

@section('title', 'تفاصيل الدور')

@section('breadcrumb')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">تفاصيل الدور: {{ $role->name }}</h1>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="col-md-12">

    {{-- الدور --}}
    <div class="card mb-3">
        <div class="card-header">
            <h3>الدور</h3>
        </div>
        <div class="card-body">
            <h4>{{ $role->name }}</h4>
        </div>
    </div>

    {{-- المستخدمين --}}
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <h3>المستخدمين داخل الدور</h3>

            <a href="{{ route('roles.assign_role') }}" class="btn btn-primary btn-sm">
                إضافة مستخدمين
            </a>
        </div>

        <div class="card-body">
            @if($role->users->count())
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المستخدم</th>
                            <th>البريد</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($role->users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>

                                <td>
                                    <form action="{{ route('roles.remove_user', [$role->id, $user->id]) }}"
                                          method="POST"
                                          style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('إزالة المستخدم من هذا الدور؟')">
                                            إزالة
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            @else
                <div class="alert alert-warning">
                    لا يوجد مستخدمين داخل هذا الدور
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
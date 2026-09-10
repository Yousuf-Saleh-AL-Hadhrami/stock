
@extends('layouts.main_layout')

@section('title', 'تعديل دور')

@section('breadcrumb')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">تعديل الدور</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">
                                الرئيسية
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            تعديل دور
                        </li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
@endsection


@section('content')
    <div class="col-md-12">

        {{-- رسالة الخطأ العامة --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif


        {{-- أخطاء التحقق --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form
            action="{{ route('roles.update', $role->id) }}"
            method="POST"
            style="width: 80%; margin: 0 auto; background-color: white;"
        >

            @csrf
            @method('PUT')


            <div class="card shadow-sm">

                <div class="card-body">

                    {{-- اسم الدور --}}
                    <div class="form-group mb-3">

                        <label for="name">
                            اسم الدور
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $role->name) }}"
                            autofocus
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- الصلاحيات --}}
                    <div class="form-group mb-3">

                        <label class="d-block mb-2">
                            الصلاحيات
                        </label>


                        @foreach (config('permissions', []) as $group => $value)

                            {{-- صلاحية مفردة --}}
                            @if (!is_array($value))

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $group }}"
                                        id="permission_{{ $group }}"
                                        {{ in_array(
                                            $group,
                                            old('permissions', $role->permissions ?? [])
                                        ) ? 'checked' : '' }}
                                    >

                                    <label
                                        class="form-check-label"
                                        for="permission_{{ $group }}"
                                    >
                                        {{ $value }}
                                    </label>

                                </div>


                            {{-- مجموعة صلاحيات --}}
                            @else

                                {{-- اسم المجموعة --}}
                                <div class="mt-3 mb-2 fw-bold text-primary">

                                    {{ __('permissions.groups.' . $group) }}

                                </div>


                                {{-- صلاحيات المجموعة --}}
                                @foreach ($value as $permission => $label)

                                    <div class="form-check ms-3">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $permission }}"
                                            id="permission_{{ $permission }}"
                                            {{ in_array(
                                                $permission,
                                                old('permissions', $role->permissions ?? [])
                                            ) ? 'checked' : '' }}
                                        >

                                        <label
                                            class="form-check-label"
                                            for="permission_{{ $permission }}"
                                        >
                                            {{ $label }}
                                        </label>

                                    </div>

                                @endforeach

                            @endif

                        @endforeach


                        {{-- خطأ الصلاحيات --}}
                        @error('permissions')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- زر التحديث --}}
                    <div class="form-group text-center">

                        <button
                            type="submit"
                            class="btn btn-success px-4"
                        >
                            تحديث الدور
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>
@endsection
